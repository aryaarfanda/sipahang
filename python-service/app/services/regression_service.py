import math
import numpy as np
import statsmodels.api as sm
from scipy import stats
from statsmodels.stats.diagnostic import het_breuschpagan
from statsmodels.stats.outliers_influence import variance_inflation_factor
from statsmodels.stats.stattools import durbin_watson, jarque_bera

from app.services.preprocessing import prepare_regression_df
from app.utils.validators import clean_float


def _safe_round(val, digits=6):
    f = clean_float(val)
    return round(f, digits) if f is not None else None


def _fmt_num(val, digits=2):
    f = clean_float(val)
    if f is None:
        return "-"
    return f"{f:,.{digits}f}".replace(",", "X").replace(".", ",").replace("X", ".")


def run_regression_analysis(dataset: list, alpha: float = 0.05, commodity_name: str = "Komoditas") -> dict:
    df = prepare_regression_df(dataset)

    if df["inflasi"].nunique() < 2:
        raise ValueError("Variabel X1 (Inflasi) bernilai konstan pada seluruh periode sehingga regresi tidak dapat diestimasi.")
    if df["solar"].nunique() < 2:
        raise ValueError("Variabel X2 (Harga Solar) bernilai konstan pada seluruh periode sehingga regresi tidak dapat diestimasi.")

    X = sm.add_constant(df[["inflasi", "solar"]], has_constant="add")
    y = df["harga"]

    model = sm.OLS(y, X).fit()
    residuals = model.resid
    fitted = model.fittedvalues

    konstanta = float(model.params["const"])
    b1 = float(model.params["inflasi"])
    b2 = float(model.params["solar"])

    t_b1 = float(model.tvalues["inflasi"])
    p_b1 = float(model.pvalues["inflasi"])
    t_b2 = float(model.tvalues["solar"])
    p_b2 = float(model.pvalues["solar"])

    se_const = float(model.bse["const"])
    se_b1 = float(model.bse["inflasi"])
    se_b2 = float(model.bse["solar"])

    r2 = float(model.rsquared)
    adj_r2 = float(model.rsquared_adj)
    f_stat = float(model.fvalue) if model.fvalue is not None else None
    p_f = float(model.f_pvalue) if model.f_pvalue is not None else None

    # 1. Uji Normalitas Residual (Shapiro-Wilk & Jarque-Bera)
    shapiro_stat, shapiro_p = stats.shapiro(residuals)
    jb_stat, jb_p, skew, kurt = jarque_bera(residuals)
    normal_pass = bool(shapiro_p >= alpha)

    # 2. Uji Multikolinearitas (VIF)
    X_vals = X.values
    vif_inflasi = float(variance_inflation_factor(X_vals, 1))
    vif_solar = float(variance_inflation_factor(X_vals, 2))
    tol_inflasi = (1.0 / vif_inflasi) if vif_inflasi > 0 else None
    tol_solar = (1.0 / vif_solar) if vif_solar > 0 else None
    multicol_pass = bool(vif_inflasi < 10.0 and vif_solar < 10.0)

    # 3. Uji Heteroskedastisitas (Breusch-Pagan)
    bp_lm, bp_lm_p, bp_f, bp_f_p = het_breuschpagan(residuals, X)
    hetero_pass = bool(bp_lm_p >= alpha)

    # 4. Uji Autokorelasi (Durbin-Watson)
    dw_stat = float(durbin_watson(residuals))
    if 1.5 <= dw_stat <= 2.5:
        dw_status = "Indikasi tidak ada autokorelasi kuat"
    elif dw_stat < 1.5:
        dw_status = "Indikasi autokorelasi positif"
    else:
        dw_status = "Indikasi autokorelasi negatif"

    # Interpretasi naratif (menjaga prinsip asosiasi, bukan sebab-akibat mutlak)
    sig_f = "signifikan" if (p_f is not None and p_f < alpha) else "tidak signifikan"
    sig_x1 = "signifikan" if p_b1 < alpha else "tidak signifikan"
    sig_x2 = "signifikan" if p_b2 < alpha else "tidak signifikan"
    arah_x1 = "positif" if b1 >= 0 else "negatif"
    arah_x2 = "positif" if b2 >= 0 else "negatif"

    pct_r2 = r2 * 100.0
    sisa = max(0.0, 100.0 - pct_r2)

    interpretasi = (
        f"Berdasarkan {len(df)} observasi bulanan ({df['periode'].iloc[0][:7]} s.d. {df['periode'].iloc[-1][:7]}) "
        f"untuk komoditas {commodity_name} pada taraf signifikansi α = {alpha:.2f}: "
        f"Secara simultan (Uji F), inflasi Provinsi Aceh (X1) dan harga Solar (X2) berhubungan secara {sig_f} "
        f"dengan harga {commodity_name} (p-value F = {_fmt_num(p_f, 4)}). "
        f"Nilai koefisien determinasi (R²) sebesar {_fmt_num(r2, 4)} menunjukkan bahwa model menjelaskan "
        f"{_fmt_num(pct_r2, 2)}% variasi harga, sedangkan {_fmt_num(sisa, 2)}% dipengaruhi faktor lain di luar model. "
        f"Secara parsial (Uji t): X1 (Inflasi) memiliki koefisien {arah_x1} ({_fmt_num(b1, 2)}, p = {_fmt_num(p_b1, 4)}, {sig_x1}); "
        f"X2 (Harga Solar) memiliki koefisien {arah_x2} ({_fmt_num(b2, 4)}, p = {_fmt_num(p_b2, 4)}, {sig_x2}). "
        f"Catatan metodologis: hasil regresi observasional ini menggambarkan asosiasi statistik, bukan pembuktian hubungan sebab-akibat mutlak."
    )

    diagnostics = {
        "alpha": alpha,
        "sample_size": int(len(df)),
        "standard_errors": {
            "const": _safe_round(se_const, 4),
            "inflasi": _safe_round(se_b1, 4),
            "solar": _safe_round(se_b2, 6),
        },
        "t_const": _safe_round(model.tvalues["const"], 4),
        "p_const": _safe_round(model.pvalues["const"], 6),
        "normalitas": {
            "metode": "Shapiro-Wilk & Jarque-Bera",
            "shapiro_stat": _safe_round(shapiro_stat, 4),
            "shapiro_p": _safe_round(shapiro_p, 6),
            "jb_stat": _safe_round(jb_stat, 4),
            "jb_p": _safe_round(jb_p, 6),
            "skewness": _safe_round(skew, 4),
            "kurtosis": _safe_round(kurt, 4),
            "lolos": normal_pass,
            "kesimpulan": "Residual berdistribusi normal" if normal_pass else "Residual tidak berdistribusi normal pada α yang ditetapkan",
        },
        "multikolinearitas": {
            "metode": "Variance Inflation Factor (VIF)",
            "vif_inflasi": _safe_round(vif_inflasi, 4),
            "tolerance_inflasi": _safe_round(tol_inflasi, 4),
            "vif_solar": _safe_round(vif_solar, 4),
            "tolerance_solar": _safe_round(tol_solar, 4),
            "lolos": multicol_pass,
            "kesimpulan": "Tidak terdapat indikasi multikolinearitas (VIF < 10)" if multicol_pass else "Terindikasi multikolinearitas tinggi (VIF ≥ 10)",
        },
        "heteroskedastisitas": {
            "metode": "Breusch-Pagan",
            "lm_stat": _safe_round(bp_lm, 4),
            "lm_p": _safe_round(bp_lm_p, 6),
            "f_stat": _safe_round(bp_f, 4),
            "f_p": _safe_round(bp_f_p, 6),
            "lolos": hetero_pass,
            "kesimpulan": "Varians residual homogen (homoskedastis)" if hetero_pass else "Terindikasi heteroskedastisitas pada α yang ditetapkan",
        },
        "autokorelasi": {
            "metode": "Durbin-Watson",
            "stat": _safe_round(dw_stat, 4),
            "status": dw_status,
            "catatan": "Interpretasi aturan praktis: rentang 1,50–2,50 menunjukkan indikasi autokorelasi rendah.",
        },
        "chart_series": [
            {
                "periode": str(row["periode"]),
                "aktual": round(float(row["harga"]), 2),
                "prediksi": round(float(fitted.iloc[idx]), 2),
                "residual": round(float(residuals.iloc[idx]), 2),
            }
            for idx, row in df.iterrows()
        ],
    }

    return {
        "konstanta": _safe_round(konstanta, 6),
        "koefisien_inflasi": _safe_round(b1, 6),
        "koefisien_solar": _safe_round(b2, 6),
        "nilai_r2": _safe_round(r2, 6),
        "adjusted_r2": _safe_round(adj_r2, 6),
        "nilai_f": _safe_round(f_stat, 6),
        "p_value_f": _safe_round(p_f, 8),
        "nilai_t_inflasi": _safe_round(t_b1, 6),
        "p_value_inflasi": _safe_round(p_b1, 8),
        "nilai_t_solar": _safe_round(t_b2, 6),
        "p_value_solar": _safe_round(p_b2, 8),
        "diagnostics": diagnostics,
        "interpretasi": interpretasi,
    }

