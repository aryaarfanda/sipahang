import pandas as pd
from app.utils.validators import validate_period, clean_float


def prepare_regression_df(dataset: list) -> pd.DataFrame:
    rows = []
    seen = set()
    for idx, item in enumerate(dataset):
        if not isinstance(item, dict):
            raise ValueError(f"Format baris dataset ke-{idx + 1} tidak valid.")
        periode = str(item.get("periode", "")).strip()
        if not validate_period(periode):
            raise ValueError(f"Format periode '{periode}' tidak valid (harus YYYY-MM-01).")
        if periode in seen:
            raise ValueError(f"Ditemukan periode duplikat pada dataset: {periode}.")
        seen.add(periode)

        x1 = clean_float(item.get("nilai_inflasi"))
        x2 = clean_float(item.get("harga_solar"))
        y = clean_float(item.get("harga_aktual"))

        if x1 is None or x2 is None or y is None:
            raise ValueError(f"Nilai kosong atau non-numerik terdeteksi pada periode {periode}.")
        if x2 <= 0 or y <= 0:
            raise ValueError(f"Harga Solar dan harga komoditas pada periode {periode} harus lebih dari nol.")

        rows.append({
            "periode": periode,
            "inflasi": x1,
            "solar": x2,
            "harga": y,
        })

    df = pd.DataFrame(rows).sort_values("periode").reset_index(drop=True)
    return df


def prepare_prophet_df(dataset: list) -> pd.DataFrame:
    rows = []
    seen = set()
    for idx, item in enumerate(dataset):
        if not isinstance(item, dict):
            raise ValueError(f"Format baris dataset ke-{idx + 1} tidak valid.")
        periode = str(item.get("periode", "")).strip()
        if not validate_period(periode):
            raise ValueError(f"Format periode '{periode}' tidak valid (harus YYYY-MM-01).")
        if periode in seen:
            raise ValueError(f"Ditemukan periode duplikat pada dataset: {periode}.")
        seen.add(periode)

        y = clean_float(item.get("harga_aktual"))
        if y is None:
            raise ValueError(f"Nilai harga kosong atau non-numerik pada periode {periode}.")
        if y < 0:
            raise ValueError(f"Nilai harga tidak boleh negatif pada periode {periode}.")

        rows.append({
            "ds": pd.to_datetime(periode),
            "y": y,
            "periode": periode,
        })

    df = pd.DataFrame(rows).sort_values("ds").reset_index(drop=True)
    return df

