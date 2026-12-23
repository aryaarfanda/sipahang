import numpy as np


def compute_forecast_metrics(actual, predicted) -> dict:
    y_true = np.asarray(actual, dtype=float)
    y_pred = np.asarray(predicted, dtype=float)

    if len(y_true) == 0 or len(y_true) != len(y_pred):
        raise ValueError("Data aktual dan prediksi untuk evaluasi tidak sesuai.")

    errors = y_true - y_pred
    mae = float(np.mean(np.abs(errors)))
    rmse = float(np.sqrt(np.mean(errors ** 2)))

    zero_mask = y_true == 0
    if np.any(zero_mask):
        non_zero = ~zero_mask
        if not np.any(non_zero):
            mape = None
            mape_note = "Seluruh nilai aktual pada data uji bernilai nol sehingga MAPE tidak dapat dihitung."
        else:
            mape = float(np.mean(np.abs(errors[non_zero] / y_true[non_zero])) * 100.0)
            mape_note = f"MAPE dihitung tanpa {int(np.sum(zero_mask))} observasi bernilai aktual nol."
    else:
        mape = float(np.mean(np.abs(errors / y_true)) * 100.0)
        mape_note = None

    kategori = classify_mape(mape)

    return {
        "mae": round(mae, 4),
        "rmse": round(rmse, 4),
        "mape": round(mape, 4) if mape is not None else None,
        "mape_note": mape_note,
        "kategori_akurasi": kategori,
    }


def classify_mape(mape):
    """Klasifikasi akurasi MAPE berdasarkan kriteria Lewis (1982)."""
    if mape is None:
        return "Tidak Dapat Dihitung"
    if mape < 10:
        return "Sangat Akurat"
    if mape < 20:
        return "Baik"
    if mape < 50:
        return "Layak / Wajar"
    return "Kurang Akurat"

