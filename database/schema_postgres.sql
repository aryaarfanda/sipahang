-- Database Schema: SiPahang (PostgreSQL 15+ / Supabase Postgres 17)
-- Mengikuti Supabase Postgres Best Practices:
--   - BIGINT GENERATED ALWAYS AS IDENTITY sebagai primary key
--   - JSONB untuk parameter & diagnostics
--   - TIMESTAMPTZ untuk timestamp
--   - Index eksplisit pada seluruh kolom Foreign Key
--   - Row Level Security (RLS) diaktifkan di SEMUA tabel (locked down untuk anon/authenticated)
--   - Akses backend PHP menggunakan koneksi PostgreSQL (Supavisor Pooler IPv4 + SSL)

CREATE OR REPLACE FUNCTION public.set_updated_at()
RETURNS TRIGGER
LANGUAGE plpgsql
SET search_path = ''
AS $$
BEGIN
    NEW.updated_at := CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$;

-- 1. Akun Administrator
CREATE TABLE IF NOT EXISTS public.tb_users (
    id_user BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uk_users_username UNIQUE (username)
);

-- 2. Data Inflasi Provinsi Aceh (X1 - Month-to-Month)
CREATE TABLE IF NOT EXISTS public.tb_inflasi (
    id_inflasi BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    periode DATE NOT NULL,
    nilai_inflasi NUMERIC(10, 4) NOT NULL,
    sumber_data VARCHAR(150) DEFAULT 'BPS Provinsi Aceh',
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uk_inflasi_periode UNIQUE (periode),
    CONSTRAINT chk_inflasi_periode_awal_bulan CHECK (EXTRACT(DAY FROM periode) = 1)
);

-- 3. Data Harga BBM Jenis Solar (X2)
CREATE TABLE IF NOT EXISTS public.tb_solar (
    id_solar BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    periode DATE NOT NULL,
    jenis_bbm VARCHAR(50) NOT NULL DEFAULT 'Solar',
    harga NUMERIC(15, 2) NOT NULL,
    sumber_data VARCHAR(150) DEFAULT 'PT Pertamina (Persero)',
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uk_solar_periode_jenis UNIQUE (periode, jenis_bbm),
    CONSTRAINT chk_solar_harga_positif CHECK (harga > 0),
    CONSTRAINT chk_solar_periode_awal_bulan CHECK (EXTRACT(DAY FROM periode) = 1)
);

CREATE INDEX IF NOT EXISTS idx_solar_periode ON public.tb_solar (periode);

-- 4. Master Komoditas Penelitian (Y1 - Y5)
CREATE TABLE IF NOT EXISTS public.tb_komoditas (
    id_komoditas BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nama_komoditas VARCHAR(150) NOT NULL,
    satuan VARCHAR(30) NOT NULL,
    deskripsi TEXT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uk_komoditas_nama UNIQUE (nama_komoditas),
    CONSTRAINT chk_komoditas_status CHECK (status IN ('aktif', 'nonaktif'))
);

-- 5. Data Historis Harga Bahan Pokok
CREATE TABLE IF NOT EXISTS public.tb_harga_pokok (
    id_harga BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_komoditas BIGINT NOT NULL,
    periode DATE NOT NULL,
    harga NUMERIC(15, 2) NOT NULL,
    sumber_data VARCHAR(150) DEFAULT 'PIHPS Nasional',
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uk_komoditas_periode UNIQUE (id_komoditas, periode),
    CONSTRAINT fk_harga_komoditas
        FOREIGN KEY (id_komoditas) REFERENCES public.tb_komoditas (id_komoditas)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_harga_positif CHECK (harga > 0),
    CONSTRAINT chk_harga_periode_awal_bulan CHECK (EXTRACT(DAY FROM periode) = 1)
);

CREATE INDEX IF NOT EXISTS idx_harga_komoditas ON public.tb_harga_pokok (id_komoditas);
CREATE INDEX IF NOT EXISTS idx_harga_periode ON public.tb_harga_pokok (periode);

-- 6. Riwayat Proses Analisis & Prediksi
CREATE TABLE IF NOT EXISTS public.tb_analysis_runs (
    id_run BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_user BIGINT NOT NULL,
    id_komoditas BIGINT NOT NULL,
    jenis_analisis VARCHAR(20) NOT NULL,
    periode_mulai DATE NOT NULL,
    periode_akhir DATE NOT NULL,
    jumlah_observasi INT NOT NULL DEFAULT 0,
    parameter JSONB NULL,
    dataset_hash VARCHAR(64) NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    pesan_error TEXT NULL,
    waktu_mulai TIMESTAMPTZ NULL,
    waktu_selesai TIMESTAMPTZ NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_run_user
        FOREIGN KEY (id_user) REFERENCES public.tb_users (id_user)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_run_komoditas
        FOREIGN KEY (id_komoditas) REFERENCES public.tb_komoditas (id_komoditas)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_run_jenis CHECK (jenis_analisis IN ('regresi', 'prophet')),
    CONSTRAINT chk_run_status CHECK (status IN ('pending', 'processing', 'success', 'failed')),
    CONSTRAINT chk_run_obs_nonneg CHECK (jumlah_observasi >= 0),
    CONSTRAINT chk_run_periode_valid CHECK (periode_mulai <= periode_akhir)
);

CREATE INDEX IF NOT EXISTS idx_runs_user ON public.tb_analysis_runs (id_user);
CREATE INDEX IF NOT EXISTS idx_runs_lookup ON public.tb_analysis_runs (id_komoditas, jenis_analisis, status, created_at DESC);
CREATE INDEX IF NOT EXISTS idx_runs_created ON public.tb_analysis_runs (created_at DESC);

-- 7. Snapshot Dataset per Proses
CREATE TABLE IF NOT EXISTS public.tb_analysis_dataset (
    id_dataset BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_run BIGINT NOT NULL,
    periode DATE NOT NULL,
    nilai_inflasi NUMERIC(10, 4) NULL,
    harga_solar NUMERIC(15, 2) NULL,
    harga_aktual NUMERIC(15, 2) NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uk_run_periode UNIQUE (id_run, periode),
    CONSTRAINT fk_dataset_run
        FOREIGN KEY (id_run) REFERENCES public.tb_analysis_runs (id_run)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT chk_dataset_periode_awal_bulan CHECK (EXTRACT(DAY FROM periode) = 1)
);

CREATE INDEX IF NOT EXISTS idx_dataset_run ON public.tb_analysis_dataset (id_run);

-- 8. Hasil Analisis Regresi Linier Berganda
CREATE TABLE IF NOT EXISTS public.tb_regresi_results (
    id_regresi BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_run BIGINT NOT NULL,
    konstanta DOUBLE PRECISION NULL,
    koefisien_inflasi DOUBLE PRECISION NULL,
    koefisien_solar DOUBLE PRECISION NULL,
    nilai_r2 DOUBLE PRECISION NULL,
    adjusted_r2 DOUBLE PRECISION NULL,
    nilai_f DOUBLE PRECISION NULL,
    p_value_f DOUBLE PRECISION NULL,
    nilai_t_inflasi DOUBLE PRECISION NULL,
    p_value_inflasi DOUBLE PRECISION NULL,
    nilai_t_solar DOUBLE PRECISION NULL,
    p_value_solar DOUBLE PRECISION NULL,
    diagnostics JSONB NULL,
    interpretasi TEXT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uk_regresi_run UNIQUE (id_run),
    CONSTRAINT fk_regresi_run
        FOREIGN KEY (id_run) REFERENCES public.tb_analysis_runs (id_run)
        ON UPDATE CASCADE ON DELETE CASCADE
);

-- 9. Ringkasan Hasil Prediksi Prophet
CREATE TABLE IF NOT EXISTS public.tb_prophet_results (
    id_prophet BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_run BIGINT NOT NULL,
    mae DOUBLE PRECISION NULL,
    rmse DOUBLE PRECISION NULL,
    mape DOUBLE PRECISION NULL,
    kategori_akurasi VARCHAR(50) NULL,
    training_start DATE NULL,
    training_end DATE NULL,
    testing_start DATE NULL,
    testing_end DATE NULL,
    forecast_period INT NOT NULL,
    interpretasi TEXT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uk_prophet_run UNIQUE (id_run),
    CONSTRAINT fk_prophet_run
        FOREIGN KEY (id_run) REFERENCES public.tb_analysis_runs (id_run)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT chk_prophet_period_pos CHECK (forecast_period > 0)
);

-- 10. Detail Prediksi Prophet per Periode (Testing & Forecast)
CREATE TABLE IF NOT EXISTS public.tb_prophet_forecasts (
    id_forecast BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    id_prophet BIGINT NOT NULL,
    tipe VARCHAR(20) NOT NULL DEFAULT 'forecast',
    periode DATE NOT NULL,
    harga_aktual NUMERIC(15, 2) NULL,
    harga_prediksi NUMERIC(15, 2) NOT NULL,
    batas_bawah NUMERIC(15, 2) NULL,
    batas_atas NUMERIC(15, 2) NULL,
    trend NUMERIC(15, 2) NULL,
    musiman NUMERIC(15, 2) NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uk_prophet_tipe_periode UNIQUE (id_prophet, tipe, periode),
    CONSTRAINT fk_forecast_prophet
        FOREIGN KEY (id_prophet) REFERENCES public.tb_prophet_results (id_prophet)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT chk_forecast_tipe CHECK (tipe IN ('testing', 'forecast')),
    CONSTRAINT chk_forecast_periode_awal_bulan CHECK (EXTRACT(DAY FROM periode) = 1)
);

CREATE INDEX IF NOT EXISTS idx_forecast_prophet ON public.tb_prophet_forecasts (id_prophet);

-- 11. Penyimpanan Sesi PHP Stateless (untuk deployment Vercel Container)
CREATE TABLE IF NOT EXISTS public.tb_sessions (
    id VARCHAR(128) PRIMARY KEY,
    payload TEXT NOT NULL,
    last_activity BIGINT NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_sessions_last_activity ON public.tb_sessions (last_activity);

-- Triggers updated_at
DROP TRIGGER IF EXISTS trg_users_updated_at ON public.tb_users;
CREATE TRIGGER trg_users_updated_at BEFORE UPDATE ON public.tb_users
    FOR EACH ROW EXECUTE FUNCTION public.set_updated_at();

DROP TRIGGER IF EXISTS trg_inflasi_updated_at ON public.tb_inflasi;
CREATE TRIGGER trg_inflasi_updated_at BEFORE UPDATE ON public.tb_inflasi
    FOR EACH ROW EXECUTE FUNCTION public.set_updated_at();

DROP TRIGGER IF EXISTS trg_solar_updated_at ON public.tb_solar;
CREATE TRIGGER trg_solar_updated_at BEFORE UPDATE ON public.tb_solar
    FOR EACH ROW EXECUTE FUNCTION public.set_updated_at();

DROP TRIGGER IF EXISTS trg_komoditas_updated_at ON public.tb_komoditas;
CREATE TRIGGER trg_komoditas_updated_at BEFORE UPDATE ON public.tb_komoditas
    FOR EACH ROW EXECUTE FUNCTION public.set_updated_at();

DROP TRIGGER IF EXISTS trg_harga_updated_at ON public.tb_harga_pokok;
CREATE TRIGGER trg_harga_updated_at BEFORE UPDATE ON public.tb_harga_pokok
    FOR EACH ROW EXECUTE FUNCTION public.set_updated_at();

-- Keamanan Supabase: aktifkan Row Level Security (RLS) di SEMUA tabel.
-- Tanpa policy untuk anon/authenticated, akses Data API publik otomatis ditolak;
-- backend PHP mengakses lewat koneksi PostgreSQL terenkripsi (server-side only).
ALTER TABLE public.tb_users ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tb_inflasi ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tb_solar ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tb_komoditas ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tb_harga_pokok ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tb_analysis_runs ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tb_analysis_dataset ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tb_regresi_results ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tb_prophet_results ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tb_prophet_forecasts ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tb_sessions ENABLE ROW LEVEL SECURITY;

REVOKE ALL ON ALL TABLES IN SCHEMA public FROM anon, authenticated;
REVOKE ALL ON ALL SEQUENCES IN SCHEMA public FROM anon, authenticated;
REVOKE EXECUTE ON FUNCTION public.set_updated_at() FROM PUBLIC, anon, authenticated;
