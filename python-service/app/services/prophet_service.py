import logging
import pandas as pd
from prophet import Prophet

from app.models.evaluation import compute_forecast_metrics
from app.services.preprocessing import prepare_prophet_df

# Reduce verbose cmdstanpy logging
logging.getLogger("cmdstanpy").setLevel(logging.ERROR)
logging.getLogger("prophet").setLevel(logging.ERROR)


def _fmt_rp(val: float) -> str:
    return "Rp " + f"{val:,.0f}".replace(",", ".")


def _build_prophet_model(n_obs: int) -> Prophet:
    use_yearly = n_obs >= 24
    return Prophet(
        yearly_seasonality=use_yearly,
        weekly_seasonality=False,
        daily_seasonality=False,
        seasonality_mode="additive",
        interval_width=0.95,
    )


def run_prophet_forecast(
    dataset: list,
    forecast_period: int = 6,
    train_ratio: float = 0.8,
    commodity_name: str = "Komoditas",
) -> dict:
    df = prepare_prophet_df(dataset)
    n = len(df)

    # Pembagian kronologis (tidak ada future leakage ke training)
    split_idx = int(round(n * train_ratio))
    split_idx = max(12, min(split_idx, n - 3))

    train_df = df.iloc[:split_idx][["ds", "y"]].copy().reset_index(drop=True)
    test_df = df.iloc[split_idx:][["ds", "y", "periode"]].copy().reset_index(drop=True)

    # 1. Evaluasi pada data testing
    eval_model = _build_prophet_model(len(train_df))
    eval_model.fit(train_df)

    eval_forecast = eval_model.predict(test_df[["ds"]])
    metrics = compute_forecast_metrics(test_df["y"].values, eval_forecast["yhat"].values)

    testing_rows = []
    for i in range(len(test_df)):
        row_fc = eval_forecast.iloc[i]
        musiman = float(row_fc["yearly"]) if "yearly" in eval_forecast.columns else 0.0
        testing_rows.append({
            "periode": str(test_df["periode"].iloc[i]),
            "harga_aktual": round(float(test_df["y"].iloc[i]), 2),
            "harga_prediksi": round(float(row_fc["yhat"]), 2),
            "batas_bawah": round(float(row_fc["yhat_lower"]), 2),
            "batas_atas": round(float(row_fc["yhat_upper"]), 2),
            "trend": round(float(row_fc["trend"]), 2),
            "musiman": round(musiman, 2),
        })

    # 2. Latih ulang dengan seluruh data historis untuk prediksi masa depan
    full_model = _build_prophet_model(n)
    full_model.fit(df[["ds", "y"]].copy())

    last_date = df["ds"].max()
    future_dates = pd.date_range(
        start=last_date + pd.offsets.MonthBegin(1),
        periods=forecast_period,
        freq="MS",
    )
    future_df = pd.DataFrame({"ds": future_dates})
    future_forecast = full_model.predict(future_df)

    forecast_rows = []
    for i in range(len(future_forecast)):
        row_fc = future_forecast.iloc[i]
        musiman = float(row_fc["yearly"]) if "yearly" in future_forecast.columns else 0.0
        forecast_rows.append({
            "periode": row_fc["ds"].strftime("%Y-%m-01"),
            "harga_aktual": None,
            "harga_prediksi": round(float(row_fc["yhat"]), 2),
            "batas_bawah": round(float(row_fc["yhat_lower"]), 2),
            "batas_atas": round(float(row_fc["yhat_upper"]), 2),
            "trend": round(float(row_fc["trend"]), 2),
            "musiman": round(musiman, 2),
        })

    first_fc = forecast_rows[0]["harga_prediksi"]
    last_fc = forecast_rows[-1]["harga_prediksi"]
    arah = "meningkat" if last_fc > first_fc else ("menurun" if last_fc < first_fc else "stabil")
    mape_text = f"{metrics['mape']:.2f}%" if metrics["mape"] is not None else "tidak dapat dihitung"

    interpretasi = (
        f"Model Prophet untuk {commodity_name} dilatih dengan {len(train_df)} bulan data training "
        f"({train_df['ds'].iloc[0].strftime('%Y-%m')} s.d. {train_df['ds'].iloc[-1].strftime('%Y-%m')}) "
        f"dan dievaluasi secara kronologis pada {len(test_df)} bulan data testing "
        f"({test_df['periode'].iloc[0][:7]} s.d. {test_df['periode'].iloc[-1][:7]}). "
        f"Hasil evaluasi memperoleh MAE {_fmt_rp(metrics['mae'])}, RMSE {_fmt_rp(metrics['rmse'])}, "
        f"dan MAPE {mape_text} (kategori: {metrics['kategori_akurasi']}). "
        f"Setelah pelatihan ulang pada seluruh {n} bulan historis, prediksi {forecast_period} bulan ke depan "
        f"cenderung {arah} dari {_fmt_rp(first_fc)} menuju {_fmt_rp(last_fc)}. "
        f"Hasil ini merupakan estimasi model berbasis pola historis, bukan kepastian harga aktual masa depan."
    )

    return {
        "mae": metrics["mae"],
        "rmse": metrics["rmse"],
        "mape": metrics["mape"],
        "mape_note": metrics["mape_note"],
        "kategori_akurasi": metrics["kategori_akurasi"],
        "training_start": train_df["ds"].iloc[0].strftime("%Y-%m-01"),
        "training_end": train_df["ds"].iloc[-1].strftime("%Y-%m-01"),
        "testing_start": str(test_df["periode"].iloc[0]),
        "testing_end": str(test_df["periode"].iloc[-1]),
        "forecast_period": forecast_period,
        "testing_rows": testing_rows,
        "forecast_rows": forecast_rows,
        "interpretasi": interpretasi,
    }

