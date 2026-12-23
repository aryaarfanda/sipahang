# DATABASE DESIGN
## Sistem Analisis dan Prediksi Harga Bahan Pokok Provinsi Aceh

**Versi:** 1.0  
**Status:** Draft  
**DBMS:** MySQL 8.0+  
**Storage Engine:** InnoDB  
**Character Set:** utf8mb4  
**Collation:** utf8mb4_unicode_ci

---

# 1. Tujuan Perancangan Database

Database dirancang untuk menyimpan dan mengelola seluruh data yang digunakan dalam sistem analisis dan prediksi harga bahan pokok Provinsi Aceh.

Database mendukung kebutuhan berikut:

1. Menyimpan akun administrator.
2. Menyimpan data inflasi Provinsi Aceh.
3. Menyimpan data harga BBM jenis Solar.
4. Menyimpan daftar komoditas penelitian.
5. Menyimpan data historis harga bahan pokok.
6. Menyimpan riwayat proses analisis regresi.
7. Menyimpan hasil analisis regresi.
8. Menyimpan riwayat proses prediksi Prophet.
9. Menyimpan hasil prediksi.
10. Menyimpan data input yang digunakan dalam setiap proses agar hasil sebelumnya dapat ditelusuri.

# 2. Prinsip Perancangan

Database menggunakan model relasional dengan prinsip:

- Setiap tabel memiliki primary key.
- Relasi antartabel menggunakan foreign key.
- Data periode disimpan menggunakan tipe DATE.
- Data harga dan nilai statistik menggunakan tipe numerik.
- Periode data bulanan menggunakan tanggal pertama setiap bulan.
- Data historis tidak boleh memiliki duplikasi berdasarkan kombinasi variabel dan periode.
- Hasil pengolahan memiliki referensi terhadap proses yang menghasilkannya.
- Data input setiap proses disimpan sebagai snapshot agar hasil sebelumnya dapat ditelusuri.

## 2.1 Standar Periode

Seluruh data penelitian menggunakan format tanggal:

`YYYY-MM-01`

Contoh:

| Periode | Penyimpanan |
|---|---|
| Januari 2020 | 2020-01-01 |
| Februari 2020 | 2020-02-01 |
| Maret 2020 | 2020-03-01 |

Penggunaan format ini bertujuan menyamakan periode antara data inflasi, harga Solar, dan harga bahan pokok.

# 3. Daftar Tabel

Database menggunakan 10 tabel utama.

| No. | Nama Tabel | Fungsi |
|---|---|---|
| 1 | tb_users | Menyimpan akun administrator |
| 2 | tb_inflasi | Menyimpan data inflasi Aceh |
| 3 | tb_solar | Menyimpan data harga Solar |
| 4 | tb_komoditas | Menyimpan daftar bahan pokok |
| 5 | tb_harga_pokok | Menyimpan harga historis komoditas |
| 6 | tb_analysis_runs | Menyimpan informasi proses analisis dan prediksi |
| 7 | tb_analysis_dataset | Menyimpan snapshot dataset yang digunakan |
| 8 | tb_regresi_results | Menyimpan hasil analisis regresi |
| 9 | tb_prophet_results | Menyimpan hasil prediksi Prophet |
| 10 | tb_prophet_forecasts | Menyimpan detail prediksi setiap periode |

# 4. Struktur Tabel

## 4.1 Tabel tb_users

Digunakan untuk menyimpan akun administrator.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id_user | BIGINT UNSIGNED | Primary Key |
| username | VARCHAR(50) | Username administrator |
| password | VARCHAR(255) | Password hash |
| nama_lengkap | VARCHAR(100) | Nama administrator |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu perubahan |

Ketentuan:

- Username harus unik.
- Password disimpan menggunakan password hashing.
- Sistem hanya memiliki satu jenis role, yaitu administrator.

## 4.2 Tabel tb_inflasi

Digunakan untuk menyimpan data inflasi Provinsi Aceh.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id_inflasi | BIGINT UNSIGNED | Primary Key |
| periode | DATE | Periode inflasi |
| nilai_inflasi | DECIMAL(10,4) | Nilai inflasi |
| sumber_data | VARCHAR(150) | Sumber data |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu perubahan |

Ketentuan:

- Satu periode hanya boleh memiliki satu data inflasi.
- Nilai inflasi disimpan sesuai satuan dan definisi sumber data.
- Data tidak boleh otomatis diubah menjadi nol apabila sumber tidak menyediakan nilai.

## 4.3 Tabel tb_solar

Digunakan untuk menyimpan data harga BBM jenis Solar.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id_solar | BIGINT UNSIGNED | Primary Key |
| periode | DATE | Periode harga |
| jenis_bbm | VARCHAR(50) | Jenis BBM |
| harga | DECIMAL(15,2) | Harga per liter |
| sumber_data | VARCHAR(150) | Sumber data |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu perubahan |

Ketentuan:

- Jenis BBM yang digunakan dalam penelitian adalah Solar sesuai definisi yang ditetapkan pada metodologi penelitian.
- Periode data harus jelas.
- Nilai harga harus lebih besar dari nol.
- Satu periode tidak boleh memiliki data Solar duplikat untuk jenis BBM yang sama.

## 4.4 Tabel tb_komoditas

Digunakan untuk menyimpan daftar komoditas penelitian.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id_komoditas | BIGINT UNSIGNED | Primary Key |
| nama_komoditas | VARCHAR(150) | Nama komoditas |
| satuan | VARCHAR(30) | Satuan harga |
| deskripsi | TEXT | Keterangan |
| status | ENUM | Aktif atau tidak aktif |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu perubahan |

Data awal:

1. Beras Super I.
2. Gula Pasir Lokal.
3. Minyak Goreng Kemasan Bermerk I.
4. Telur Ayam Ras Segar.
5. Bawang Merah Sedang.

## 4.5 Tabel tb_harga_pokok

Digunakan untuk menyimpan data historis harga setiap komoditas.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id_harga | BIGINT UNSIGNED | Primary Key |
| id_komoditas | BIGINT UNSIGNED | Foreign Key |
| periode | DATE | Periode harga |
| harga | DECIMAL(15,2) | Harga komoditas |
| sumber_data | VARCHAR(150) | Sumber data |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu perubahan |

Ketentuan:

- Setiap data harga harus memiliki komoditas.
- Setiap komoditas hanya memiliki satu nilai harga per periode.
- Data harga harus lebih besar dari nol.
- Penghapusan komoditas yang sudah memiliki data historis harus dicegah.

## 4.6 Tabel tb_analysis_runs

Digunakan untuk menyimpan informasi setiap proses analisis dan prediksi.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id_run | BIGINT UNSIGNED | Primary Key |
| id_user | BIGINT UNSIGNED | Administrator yang menjalankan proses |
| id_komoditas | BIGINT UNSIGNED | Komoditas yang dianalisis |
| jenis_analisis | ENUM | Regresi atau Prophet |
| periode_mulai | DATE | Periode awal dataset |
| periode_akhir | DATE | Periode akhir dataset |
| jumlah_observasi | INT UNSIGNED | Jumlah observasi |
| parameter | JSON | Parameter pengolahan |
| dataset_hash | VARCHAR(64) | Identitas snapshot dataset |
| status | ENUM | Pending, processing, success, failed |
| pesan_error | TEXT | Informasi kesalahan |
| waktu_mulai | DATETIME | Waktu proses dimulai |
| waktu_selesai | DATETIME | Waktu proses selesai |
| created_at | TIMESTAMP | Waktu pencatatan |

Ketentuan:

- Setiap proses memiliki identitas unik.
- Satu proses hanya menggunakan satu komoditas.
- Status proses digunakan untuk memantau keberhasilan pengolahan.
- Parameter model disimpan agar konfigurasi proses dapat diketahui kembali.

## 4.7 Tabel tb_analysis_dataset

Digunakan untuk menyimpan snapshot data yang benar-benar digunakan dalam proses analisis atau prediksi.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id_dataset | BIGINT UNSIGNED | Primary Key |
| id_run | BIGINT UNSIGNED | Foreign Key |
| periode | DATE | Periode observasi |
| nilai_inflasi | DECIMAL(10,4) | Nilai inflasi |
| harga_solar | DECIMAL(15,2) | Harga Solar |
| harga_aktual | DECIMAL(15,2) | Harga komoditas |
| created_at | TIMESTAMP | Waktu penyimpanan |

Ketentuan:

- Data snapshot tidak berubah ketika data utama diperbarui.
- Setiap baris berhubungan dengan satu proses pengolahan.
- Kolom yang tidak dibutuhkan oleh metode tertentu dapat bernilai NULL.
- Snapshot digunakan untuk menelusuri data yang menghasilkan suatu output.

Contoh:

| id_run | periode | nilai_inflasi | harga_solar | harga_aktual |
|---|---|---:|---:|---:|
| 1 | 2020-01-01 | 0.2500 | 5500 | 12000 |
| 1 | 2020-02-01 | 0.3000 | 5500 | 12200 |

Angka di atas hanya ilustrasi struktur data.

## 4.8 Tabel tb_regresi_results

Digunakan untuk menyimpan hasil analisis regresi linier berganda.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id_regresi | BIGINT UNSIGNED | Primary Key |
| id_run | BIGINT UNSIGNED | Foreign Key |
| konstanta | DOUBLE | Nilai konstanta |
| koefisien_inflasi | DOUBLE | Koefisien X1 |
| koefisien_solar | DOUBLE | Koefisien X2 |
| nilai_r2 | DOUBLE | Koefisien determinasi |
| adjusted_r2 | DOUBLE | Adjusted R² |
| nilai_f | DOUBLE | Statistik F |
| p_value_f | DOUBLE | Signifikansi uji F |
| nilai_t_inflasi | DOUBLE | Statistik t X1 |
| p_value_inflasi | DOUBLE | Signifikansi X1 |
| nilai_t_solar | DOUBLE | Statistik t X2 |
| p_value_solar | DOUBLE | Signifikansi X2 |
| diagnostics | JSON | Hasil pengujian asumsi klasik |
| created_at | TIMESTAMP | Waktu penyimpanan |

Ketentuan:

- Satu proses regresi memiliki satu hasil utama.
- Hasil pengujian asumsi klasik disimpan dalam format JSON.
- Nilai statistik harus berasal dari proses pengolahan sebenarnya.
- Hasil analisis tidak boleh diisi dengan angka contoh pada database produksi.

## 4.9 Tabel tb_prophet_results

Digunakan untuk menyimpan ringkasan hasil prediksi Prophet.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id_prophet | BIGINT UNSIGNED | Primary Key |
| id_run | BIGINT UNSIGNED | Foreign Key |
| mae | DOUBLE | Mean Absolute Error |
| rmse | DOUBLE | Root Mean Squared Error |
| mape | DOUBLE | Mean Absolute Percentage Error |
| training_start | DATE | Awal data training |
| training_end | DATE | Akhir data training |
| testing_start | DATE | Awal data testing |
| testing_end | DATE | Akhir data testing |
| forecast_period | INT UNSIGNED | Jumlah periode prediksi |
| created_at | TIMESTAMP | Waktu penyimpanan |

Ketentuan:

- Satu proses Prophet memiliki satu ringkasan evaluasi.
- Metrik evaluasi dihitung berdasarkan data testing.
- MAPE dapat bernilai NULL apabila tidak dapat dihitung secara valid.
- Periode training dan testing harus dapat ditelusuri.

## 4.10 Tabel tb_prophet_forecasts

Digunakan untuk menyimpan hasil prediksi harga pada setiap periode.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id_forecast | BIGINT UNSIGNED | Primary Key |
| id_prophet | BIGINT UNSIGNED | Foreign Key |
| periode | DATE | Periode prediksi |
| harga_prediksi | DECIMAL(15,2) | Nilai prediksi |
| batas_bawah | DECIMAL(15,2) | Batas bawah prediksi |
| batas_atas | DECIMAL(15,2) | Batas atas prediksi |
| created_at | TIMESTAMP | Waktu penyimpanan |

Ketentuan:

- Setiap periode prediksi harus unik dalam satu proses.
- Nilai prediksi dapat disimpan bersama batas bawah dan batas atas.
- Hasil prediksi tidak menggantikan data harga aktual.

---

# 5. Relasi Antar Tabel

## 5.1 Diagram ERD

```mermaid
erDiagram
    tb_users ||--o{ tb_analysis_runs : menjalankan
    tb_komoditas ||--o{ tb_harga_pokok : memiliki
    tb_komoditas ||--o{ tb_analysis_runs : dianalisis

    tb_analysis_runs ||--o{ tb_analysis_dataset : menggunakan
    tb_analysis_runs ||--o| tb_regresi_results : menghasilkan
    tb_analysis_runs ||--o| tb_prophet_results : menghasilkan

    tb_prophet_results ||--o{ tb_prophet_forecasts : memiliki

    tb_users {
        bigint id_user PK
        varchar username UK
        varchar password
        varchar nama_lengkap
    }

    tb_inflasi {
        bigint id_inflasi PK
        date periode UK
        decimal nilai_inflasi
    }

    tb_solar {
        bigint id_solar PK
        date periode
        varchar jenis_bbm
        decimal harga
    }

    tb_komoditas {
        bigint id_komoditas PK
        varchar nama_komoditas
        varchar satuan
        enum status
    }

    tb_harga_pokok {
        bigint id_harga PK
        bigint id_komoditas FK
        date periode
        decimal harga
    }

    tb_analysis_runs {
        bigint id_run PK
        bigint id_user FK
        bigint id_komoditas FK
        enum jenis_analisis
        enum status
        varchar dataset_hash
    }

    tb_analysis_dataset {
        bigint id_dataset PK
        bigint id_run FK
        date periode
        decimal nilai_inflasi
        decimal harga_solar
        decimal harga_aktual
    }

    tb_regresi_results {
        bigint id_regresi PK
        bigint id_run FK
        double konstanta
        double koefisien_inflasi
        double koefisien_solar
        double nilai_r2
    }

    tb_prophet_results {
        bigint id_prophet PK
        bigint id_run FK
        double mae
        double rmse
        double mape
    }

    tb_prophet_forecasts {
        bigint id_forecast PK
        bigint id_prophet FK
        date periode
        decimal harga_prediksi
    }
```

## 5.2 Penjelasan Relasi

1. Satu administrator dapat menjalankan banyak proses analisis.
2. Satu komoditas dapat memiliki banyak data harga.
3. Satu komoditas dapat memiliki banyak riwayat proses analisis.
4. Satu proses dapat menggunakan banyak baris snapshot dataset.
5. Satu proses regresi menghasilkan satu ringkasan hasil regresi.
6. Satu proses Prophet menghasilkan satu ringkasan hasil prediksi.
7. Satu hasil Prophet memiliki banyak detail prediksi berdasarkan periode.

Data inflasi dan Solar disimpan sebagai tabel independen. Keduanya dihubungkan dengan data harga berdasarkan periode ketika dataset dibentuk.

---

# 6. SQL Database

## 6.1 Membuat Database

```sql
CREATE DATABASE db_prediksi_bahan_pokok
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE db_prediksi_bahan_pokok;
```

## 6.2 Tabel Administrator

```sql
CREATE TABLE tb_users (
    id_user BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
```

## 6.3 Tabel Inflasi

```sql
CREATE TABLE tb_inflasi (
    id_inflasi BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    periode DATE NOT NULL UNIQUE,
    nilai_inflasi DECIMAL(10,4) NOT NULL,
    sumber_data VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CHECK (DAYOFMONTH(periode) = 1)
) ENGINE=InnoDB;
```

## 6.4 Tabel Solar

```sql
CREATE TABLE tb_solar (
    id_solar BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    periode DATE NOT NULL,
    jenis_bbm VARCHAR(50) NOT NULL DEFAULT 'Solar',
    harga DECIMAL(15,2) NOT NULL,
    sumber_data VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uk_solar_periode_jenis (periode, jenis_bbm),
    CHECK (harga > 0),
    CHECK (DAYOFMONTH(periode) = 1)
) ENGINE=InnoDB;
```

## 6.5 Tabel Komoditas

```sql
CREATE TABLE tb_komoditas (
    id_komoditas BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_komoditas VARCHAR(150) NOT NULL UNIQUE,
    satuan VARCHAR(30) NOT NULL,
    deskripsi TEXT,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
```

## 6.6 Tabel Harga Bahan Pokok

```sql
CREATE TABLE tb_harga_pokok (
    id_harga BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_komoditas BIGINT UNSIGNED NOT NULL,
    periode DATE NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    sumber_data VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uk_komoditas_periode (id_komoditas, periode),

    CONSTRAINT fk_harga_komoditas
        FOREIGN KEY (id_komoditas)
        REFERENCES tb_komoditas(id_komoditas)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CHECK (harga > 0),
    CHECK (DAYOFMONTH(periode) = 1)
) ENGINE=InnoDB;
```

## 6.7 Tabel Proses Analisis

```sql
CREATE TABLE tb_analysis_runs (
    id_run BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_user BIGINT UNSIGNED NOT NULL,
    id_komoditas BIGINT UNSIGNED NOT NULL,

    jenis_analisis ENUM('regresi', 'prophet') NOT NULL,

    periode_mulai DATE NOT NULL,
    periode_akhir DATE NOT NULL,

    jumlah_observasi INT UNSIGNED DEFAULT 0,
    parameter JSON,
    dataset_hash VARCHAR(64),

    status ENUM(
        'pending',
        'processing',
        'success',
        'failed'
    ) DEFAULT 'pending',

    pesan_error TEXT,
    waktu_mulai DATETIME,
    waktu_selesai DATETIME,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_run_user
        FOREIGN KEY (id_user)
        REFERENCES tb_users(id_user)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_run_komoditas
        FOREIGN KEY (id_komoditas)
        REFERENCES tb_komoditas(id_komoditas)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CHECK (periode_mulai <= periode_akhir)
) ENGINE=InnoDB;
```

## 6.8 Tabel Snapshot Dataset

```sql
CREATE TABLE tb_analysis_dataset (
    id_dataset BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_run BIGINT UNSIGNED NOT NULL,
    periode DATE NOT NULL,

    nilai_inflasi DECIMAL(10,4) NULL,
    harga_solar DECIMAL(15,2) NULL,
    harga_aktual DECIMAL(15,2) NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uk_run_periode (id_run, periode),

    CONSTRAINT fk_dataset_run
        FOREIGN KEY (id_run)
        REFERENCES tb_analysis_runs(id_run)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CHECK (DAYOFMONTH(periode) = 1)
) ENGINE=InnoDB;
```

## 6.9 Tabel Hasil Regresi

```sql
CREATE TABLE tb_regresi_results (
    id_regresi BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_run BIGINT UNSIGNED NOT NULL UNIQUE,

    konstanta DOUBLE,
    koefisien_inflasi DOUBLE,
    koefisien_solar DOUBLE,

    nilai_r2 DOUBLE,
    adjusted_r2 DOUBLE,

    nilai_f DOUBLE,
    p_value_f DOUBLE,

    nilai_t_inflasi DOUBLE,
    p_value_inflasi DOUBLE,

    nilai_t_solar DOUBLE,
    p_value_solar DOUBLE,

    diagnostics JSON,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_regresi_run
        FOREIGN KEY (id_run)
        REFERENCES tb_analysis_runs(id_run)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;
```

## 6.10 Tabel Hasil Prophet

```sql
CREATE TABLE tb_prophet_results (
    id_prophet BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_run BIGINT UNSIGNED NOT NULL UNIQUE,

    mae DOUBLE,
    rmse DOUBLE,
    mape DOUBLE,

    training_start DATE,
    training_end DATE,

    testing_start DATE,
    testing_end DATE,

    forecast_period INT UNSIGNED NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_prophet_run
        FOREIGN KEY (id_run)
        REFERENCES tb_analysis_runs(id_run)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;
```

## 6.11 Tabel Detail Prediksi

```sql
CREATE TABLE tb_prophet_forecasts (
    id_forecast BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_prophet BIGINT UNSIGNED NOT NULL,

    periode DATE NOT NULL,
    harga_prediksi DECIMAL(15,2) NOT NULL,

    batas_bawah DECIMAL(15,2),
    batas_atas DECIMAL(15,2),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uk_prophet_periode (id_prophet, periode),

    CONSTRAINT fk_forecast_prophet
        FOREIGN KEY (id_prophet)
        REFERENCES tb_prophet_results(id_prophet)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;
```

---

# 7. Data Awal Komoditas

Data awal dimasukkan menggunakan perintah berikut:

```sql
INSERT INTO tb_komoditas
(nama_komoditas, satuan, deskripsi)
VALUES
('Beras Super I', 'kg', 'Komoditas beras'),
('Gula Pasir Lokal', 'kg', 'Komoditas gula pasir'),
('Minyak Goreng Kemasan Bermerk I', 'liter', 'Komoditas minyak goreng'),
('Telur Ayam Ras Segar', 'kg', 'Komoditas telur ayam ras'),
('Bawang Merah Sedang', 'kg', 'Komoditas bawang merah');
```

Satuan di atas merupakan nilai awal yang harus disesuaikan dengan satuan resmi pada dataset PIHPS yang digunakan. Jangan mengasumsikan satuan hanya berdasarkan nama komoditas.

---

# 8. Contoh Query Database

## 8.1 Mengambil Data Harga Komoditas

```sql
SELECT
    k.nama_komoditas,
    k.satuan,
    h.periode,
    h.harga
FROM tb_harga_pokok h
JOIN tb_komoditas k
    ON h.id_komoditas = k.id_komoditas
WHERE h.id_komoditas = 1
ORDER BY h.periode ASC;
```

## 8.2 Menggabungkan Data Inflasi, Solar, dan Harga Komoditas

```sql
SELECT
    h.periode,
    i.nilai_inflasi,
    s.harga AS harga_solar,
    h.harga AS harga_komoditas
FROM tb_harga_pokok h

INNER JOIN tb_inflasi i
    ON h.periode = i.periode

INNER JOIN tb_solar s
    ON h.periode = s.periode

WHERE h.id_komoditas = 1
ORDER BY h.periode ASC;
```

Query menggunakan INNER JOIN agar hanya periode yang memiliki ketiga data yang diproses. Jumlah data yang terbuang akibat periode tidak cocok harus diperiksa dan dilaporkan, bukan diabaikan.

## 8.3 Mengambil Riwayat Proses

```sql
SELECT
    r.id_run,
    k.nama_komoditas,
    r.jenis_analisis,
    r.periode_mulai,
    r.periode_akhir,
    r.status,
    r.created_at
FROM tb_analysis_runs r

JOIN tb_komoditas k
    ON r.id_komoditas = k.id_komoditas

ORDER BY r.created_at DESC;
```

## 8.4 Mengambil Hasil Prediksi

```sql
SELECT
    f.periode,
    f.harga_prediksi,
    f.batas_bawah,
    f.batas_atas
FROM tb_prophet_forecasts f

JOIN tb_prophet_results p
    ON f.id_prophet = p.id_prophet

WHERE p.id_run = 1
ORDER BY f.periode ASC;
```

---

# 9. Aturan Integritas Data

1. Username administrator tidak boleh duplikat.
2. Periode inflasi tidak boleh duplikat.
3. Kombinasi periode dan jenis BBM tidak boleh duplikat.
4. Kombinasi komoditas dan periode harga tidak boleh duplikat.
5. Data harga harus memiliki referensi komoditas.
6. Hasil analisis harus memiliki referensi proses.
7. Detail prediksi harus memiliki referensi hasil Prophet.
8. Data historis yang digunakan dalam pengolahan harus disimpan sebagai snapshot.
9. Data yang telah digunakan dalam analisis tidak boleh diubah pada snapshot.
10. Penghapusan data master yang masih memiliki relasi harus dicegah.

---

# 10. Strategi Backup dan Pemeliharaan

## 10.1 Backup

Database perlu memiliki mekanisme backup berkala untuk mengurangi risiko kehilangan data.

Data yang perlu dicadangkan:

- Akun administrator.
- Data inflasi.
- Data Solar.
- Data komoditas.
- Data harga bahan pokok.
- Riwayat analisis.
- Snapshot dataset.
- Hasil prediksi dan regresi.

## 10.2 Pemeliharaan

Pemeliharaan mencakup:

- Pemeriksaan integritas database.
- Pemeriksaan data duplikat.
- Pemeriksaan relasi foreign key.
- Pemeriksaan performa query.
- Pemeriksaan hasil pengolahan.
- Backup sebelum perubahan struktur database.

---

# 11. Catatan Implementasi

1. SQL pada dokumen ini merupakan rancangan awal dan perlu diuji pada versi MySQL yang digunakan.
2. Validasi periode, satuan, dan nilai statistik tetap harus dilakukan pada aplikasi, bukan hanya mengandalkan constraint database.
3. Nilai hasil regresi dan Prophet harus berasal dari Python Processing Service.
4. Dataset snapshot harus disimpan dalam transaksi database yang konsisten.
5. Proses yang gagal tidak boleh meninggalkan hasil analisis setengah jadi.
6. Data sumber dan hasil pengolahan harus dapat dibedakan.
7. Penghapusan riwayat proses harus dibatasi agar dokumentasi penelitian tidak hilang.

---

# 12. Kesimpulan

Database dirancang menggunakan 10 tabel utama untuk mendukung pengelolaan data penelitian, pemrosesan statistik, serta penyimpanan hasil analisis dan prediksi.

Struktur database memisahkan data sumber, proses pengolahan, snapshot dataset, dan hasil model. Pemisahan tersebut membantu menjaga konsistensi data serta memungkinkan hasil penelitian ditelusuri kembali berdasarkan data yang digunakan saat proses dijalankan.

**Status:** Draft untuk ditinjau sebelum implementasi database.

