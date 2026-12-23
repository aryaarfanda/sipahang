import math
import re
from datetime import datetime

PERIOD_RE = re.compile(r"^\d{4}-\d{2}-01$")


def clean_float(val, default=None):
    try:
        f = float(val)
        if math.isnan(f) or math.isinf(f):
            return default
        return f
    except (TypeError, ValueError):
        return default


def validate_period(value: str) -> bool:
    if not isinstance(value, str) or not PERIOD_RE.match(value):
        return False
    try:
        datetime.strptime(value, "%Y-%m-%d")
        return True
    except ValueError:
        return False


def validate_regression_payload(payload: dict):
    dataset = payload.get("dataset")
    if not isinstance(dataset, list) or len(dataset) == 0:
        raise ValueError("Dataset regresi tidak boleh kosong.")

    alpha = clean_float(payload.get("alpha"), 0.05)
    if alpha is None or not (0.001 <= alpha <= 0.2):
        alpha = 0.05

    min_obs = int(payload.get("min_obs", 12))
    if len(dataset) < min_obs:
        raise ValueError(
            f"Data historis berpasangan tidak mencukupi ({len(dataset)} observasi, minimum {min_obs} observasi)."
        )

    return dataset, alpha, str(payload.get("commodity_name", "Komoditas"))


def validate_prophet_payload(payload: dict):
    dataset = payload.get("dataset")
    if not isinstance(dataset, list) or len(dataset) == 0:
        raise ValueError("Dataset harga historis tidak boleh kosong.")

    forecast_period = payload.get("forecast_period", 6)
    try:
        forecast_period = int(forecast_period)
    except (TypeError, ValueError):
        raise ValueError("Jumlah bulan prediksi harus berupa bilangan bulat.")

    if forecast_period < 1 or forecast_period > 36:
        raise ValueError("Jumlah bulan prediksi harus berada di antara 1 sampai 36 bulan.")

    train_ratio = clean_float(payload.get("train_ratio"), 0.8)
    if train_ratio is None or not (0.5 <= train_ratio <= 0.95):
        train_ratio = 0.8

    min_obs = int(payload.get("min_obs", 24))
    if len(dataset) < min_obs:
        raise ValueError(
            f"Data historis harga komoditas tidak mencukupi untuk Prophet ({len(dataset)} bulan, minimum {min_obs} bulan)."
        )

    return dataset, forecast_period, train_ratio, str(payload.get("commodity_name", "Komoditas"))

