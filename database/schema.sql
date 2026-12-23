-- Database Schema: db_prediksi_bahan_pokok
-- Kompatibel dengan MySQL 8.0+ dan MariaDB 10.4+ (XAMPP)
-- Engine: InnoDB | Charset: utf8mb4 | Collation: utf8mb4_unicode_ci

CREATE DATABASE IF NOT EXISTS `db_prediksi_bahan_pokok`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `db_prediksi_bahan_pokok`;

-- 1. Akun Administrator
CREATE TABLE IF NOT EXISTS `tb_users` (
    `id_user` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_user`),
    UNIQUE KEY `uk_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Data Inflasi Provinsi Aceh (X1 - Month-to-Month)
CREATE TABLE IF NOT EXISTS `tb_inflasi` (
    `id_inflasi` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `periode` DATE NOT NULL,
    `nilai_inflasi` DECIMAL(10,4) NOT NULL,
    `sumber_data` VARCHAR(150) DEFAULT 'BPS Provinsi Aceh',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_inflasi`),
    UNIQUE KEY `uk_inflasi_periode` (`periode`),
    CONSTRAINT `chk_inflasi_periode_awal_bulan` CHECK (DAYOFMONTH(`periode`) = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Data Harga BBM Jenis Solar (X2)
CREATE TABLE IF NOT EXISTS `tb_solar` (
    `id_solar` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `periode` DATE NOT NULL,
    `jenis_bbm` VARCHAR(50) NOT NULL DEFAULT 'Solar',
    `harga` DECIMAL(15,2) NOT NULL,
    `sumber_data` VARCHAR(150) DEFAULT 'PT Pertamina (Persero)',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_solar`),
    UNIQUE KEY `uk_solar_periode_jenis` (`periode`, `jenis_bbm`),
    KEY `idx_solar_periode` (`periode`),
    CONSTRAINT `chk_solar_harga_positif` CHECK (`harga` > 0),
    CONSTRAINT `chk_solar_periode_awal_bulan` CHECK (DAYOFMONTH(`periode`) = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Master Komoditas Penelitian (Y1 - Y5)
CREATE TABLE IF NOT EXISTS `tb_komoditas` (
    `id_komoditas` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_komoditas` VARCHAR(150) NOT NULL,
    `satuan` VARCHAR(30) NOT NULL,
    `deskripsi` TEXT NULL,
    `status` ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_komoditas`),
    UNIQUE KEY `uk_komoditas_nama` (`nama_komoditas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Data Historis Harga Bahan Pokok
CREATE TABLE IF NOT EXISTS `tb_harga_pokok` (
    `id_harga` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_komoditas` BIGINT UNSIGNED NOT NULL,
    `periode` DATE NOT NULL,
    `harga` DECIMAL(15,2) NOT NULL,
    `sumber_data` VARCHAR(150) DEFAULT 'PIHPS Nasional',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_harga`),
    UNIQUE KEY `uk_komoditas_periode` (`id_komoditas`, `periode`),
    KEY `idx_harga_periode` (`periode`),
    CONSTRAINT `fk_harga_komoditas`
        FOREIGN KEY (`id_komoditas`) REFERENCES `tb_komoditas` (`id_komoditas`)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `chk_harga_positif` CHECK (`harga` > 0),
    CONSTRAINT `chk_harga_periode_awal_bulan` CHECK (DAYOFMONTH(`periode`) = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Riwayat Proses Analisis & Prediksi
CREATE TABLE IF NOT EXISTS `tb_analysis_runs` (
    `id_run` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_user` BIGINT UNSIGNED NOT NULL,
    `id_komoditas` BIGINT UNSIGNED NOT NULL,
    `jenis_analisis` ENUM('regresi', 'prophet') NOT NULL,
    `periode_mulai` DATE NOT NULL,
    `periode_akhir` DATE NOT NULL,
    `jumlah_observasi` INT UNSIGNED NOT NULL DEFAULT 0,
    `parameter` JSON NULL,
    `dataset_hash` VARCHAR(64) NULL,
    `status` ENUM('pending', 'processing', 'success', 'failed') NOT NULL DEFAULT 'pending',
    `pesan_error` TEXT NULL,
    `waktu_mulai` DATETIME NULL,
    `waktu_selesai` DATETIME NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_run`),
    KEY `idx_runs_lookup` (`id_komoditas`, `jenis_analisis`, `status`, `created_at`),
    KEY `idx_runs_created` (`created_at`),
    CONSTRAINT `fk_run_user`
        FOREIGN KEY (`id_user`) REFERENCES `tb_users` (`id_user`)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_run_komoditas`
        FOREIGN KEY (`id_komoditas`) REFERENCES `tb_komoditas` (`id_komoditas`)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `chk_run_periode_valid` CHECK (`periode_mulai` <= `periode_akhir`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Snapshot Dataset yang Digunakan per Proses
CREATE TABLE IF NOT EXISTS `tb_analysis_dataset` (
    `id_dataset` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_run` BIGINT UNSIGNED NOT NULL,
    `periode` DATE NOT NULL,
    `nilai_inflasi` DECIMAL(10,4) NULL,
    `harga_solar` DECIMAL(15,2) NULL,
    `harga_aktual` DECIMAL(15,2) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_dataset`),
    UNIQUE KEY `uk_run_periode` (`id_run`, `periode`),
    CONSTRAINT `fk_dataset_run`
        FOREIGN KEY (`id_run`) REFERENCES `tb_analysis_runs` (`id_run`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `chk_dataset_periode_awal_bulan` CHECK (DAYOFMONTH(`periode`) = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Hasil Analisis Regresi Linier Berganda
CREATE TABLE IF NOT EXISTS `tb_regresi_results` (
    `id_regresi` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_run` BIGINT UNSIGNED NOT NULL,
    `konstanta` DOUBLE NULL,
    `koefisien_inflasi` DOUBLE NULL,
    `koefisien_solar` DOUBLE NULL,
    `nilai_r2` DOUBLE NULL,
    `adjusted_r2` DOUBLE NULL,
    `nilai_f` DOUBLE NULL,
    `p_value_f` DOUBLE NULL,
    `nilai_t_inflasi` DOUBLE NULL,
    `p_value_inflasi` DOUBLE NULL,
    `nilai_t_solar` DOUBLE NULL,
    `p_value_solar` DOUBLE NULL,
    `diagnostics` JSON NULL,
    `interpretasi` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_regresi`),
    UNIQUE KEY `uk_regresi_run` (`id_run`),
    CONSTRAINT `fk_regresi_run`
        FOREIGN KEY (`id_run`) REFERENCES `tb_analysis_runs` (`id_run`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Ringkasan Hasil Prediksi Prophet
CREATE TABLE IF NOT EXISTS `tb_prophet_results` (
    `id_prophet` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_run` BIGINT UNSIGNED NOT NULL,
    `mae` DOUBLE NULL,
    `rmse` DOUBLE NULL,
    `mape` DOUBLE NULL,
    `kategori_akurasi` VARCHAR(50) NULL,
    `training_start` DATE NULL,
    `training_end` DATE NULL,
    `testing_start` DATE NULL,
    `testing_end` DATE NULL,
    `forecast_period` INT UNSIGNED NOT NULL,
    `interpretasi` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_prophet`),
    UNIQUE KEY `uk_prophet_run` (`id_run`),
    CONSTRAINT `fk_prophet_run`
        FOREIGN KEY (`id_run`) REFERENCES `tb_analysis_runs` (`id_run`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Detail Prediksi Prophet per Periode (Testing & Forecast)
CREATE TABLE IF NOT EXISTS `tb_prophet_forecasts` (
    `id_forecast` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_prophet` BIGINT UNSIGNED NOT NULL,
    `tipe` ENUM('testing', 'forecast') NOT NULL DEFAULT 'forecast',
    `periode` DATE NOT NULL,
    `harga_aktual` DECIMAL(15,2) NULL,
    `harga_prediksi` DECIMAL(15,2) NOT NULL,
    `batas_bawah` DECIMAL(15,2) NULL,
    `batas_atas` DECIMAL(15,2) NULL,
    `trend` DECIMAL(15,2) NULL,
    `musiman` DECIMAL(15,2) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_forecast`),
    UNIQUE KEY `uk_prophet_tipe_periode` (`id_prophet`, `tipe`, `periode`),
    CONSTRAINT `fk_forecast_prophet`
        FOREIGN KEY (`id_prophet`) REFERENCES `tb_prophet_results` (`id_prophet`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `chk_forecast_periode_awal_bulan` CHECK (DAYOFMONTH(`periode`) = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Penyimpanan Sesi PHP (Opsional untuk Deployment Stateless)
CREATE TABLE IF NOT EXISTS `tb_sessions` (
    `id` VARCHAR(128) NOT NULL,
    `payload` MEDIUMTEXT NOT NULL,
    `last_activity` BIGINT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_sessions_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

