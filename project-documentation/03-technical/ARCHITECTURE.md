# TECHNICAL ARCHITECTURE
## Sistem Analisis dan Prediksi Harga Bahan Pokok Provinsi Aceh

**Versi:** 1.0  
**Status:** Draft  
**Arsitektur:** Web Application dengan Python Processing Service  
**Backend Web:** PHP Native MVC  
**Database:** MySQL  
**Data Processing:** Python

---

# 1. Pendahuluan

## 1.1 Tujuan

Dokumen ini menjelaskan rancangan arsitektur teknis sistem analisis dan prediksi harga bahan pokok berdasarkan inflasi Provinsi Aceh dan harga BBM jenis Solar.

Arsitektur dirancang agar aplikasi web, database, dan proses pengolahan statistik memiliki tanggung jawab masing-masing sehingga sistem lebih mudah dikembangkan, diuji, dan dipelihara.

## 1.2 Ruang Lingkup Arsitektur

Arsitektur mencakup:

1. Arsitektur aplikasi web.
2. Arsitektur pengolahan data.
3. Komunikasi PHP dengan Python.
4. Alur analisis regresi linier berganda.
5. Alur prediksi Prophet.
6. Pengelolaan database.
7. Keamanan sistem.
8. Deployment aplikasi.

---

# 2. Gambaran Arsitektur Sistem

Sistem menggunakan pendekatan pemisahan komponen berdasarkan tanggung jawab.

Komponen utama:

| Komponen | Teknologi | Tanggung Jawab |
|---|---|---|
| Presentation Layer | HTML, CSS, JavaScript, Bootstrap 5 | Menampilkan antarmuka pengguna |
| Application Layer | PHP Native MVC | Mengelola autentikasi, permintaan, dan logika aplikasi |
| Data Layer | MySQL | Menyimpan data penelitian dan hasil pengolahan |
| Processing Layer | Python | Mengolah data dan menjalankan model statistik |
| Forecasting Engine | Prophet | Melakukan prediksi harga bahan pokok |
| Regression Engine | Python dan pustaka statistik | Melakukan regresi linier berganda |
| Visualization Layer | Chart.js | Menampilkan grafik analisis dan prediksi |

## 2.1 Diagram Arsitektur

```mermaid
flowchart TB
    USER["Administrator"]

    subgraph PRESENTATION["Presentation Layer"]
        UI["Web Interface<br/>HTML, CSS, JavaScript"]
        BS["Bootstrap 5"]
        CHART["Chart.js"]
    end

    subgraph APPLICATION["Application Layer"]
        PHP["PHP Native MVC"]
        AUTH["Authentication"]
        CTRL["Controllers"]
        SERVICE["Application Services"]
    end

    subgraph PROCESSING["Processing Layer"]
        PY["Python Processing Service"]
        PRE["Data Preprocessing"]
        PROPHET["Prophet Model"]
        REG["Multiple Linear Regression"]
        EVAL["Model Evaluation"]
    end

    subgraph DATA["Data Layer"]
        DB[("MySQL Database")]
    end

    USER --> UI
    UI --> PHP
    BS --> UI
    CHART --> UI

    PHP --> AUTH
    PHP --> CTRL
    CTRL --> SERVICE

    SERVICE --> DB
    SERVICE --> PY

    PY --> PRE
    PRE --> PROPHET
    PRE --> REG
    PROPHET --> EVAL
    REG --> EVAL

    EVAL --> PY
    PY --> SERVICE
    SERVICE --> DB
    DB --> SERVICE
    SERVICE --> UI
```

## 2.2 Penjelasan Arsitektur

### A. Presentation Layer

Lapisan ini bertanggung jawab terhadap tampilan dan interaksi pengguna.

Teknologi:

- HTML5.
- CSS3.
- Bootstrap 5.
- JavaScript.
- Chart.js.
- Lucide Icons.
- SweetAlert2.

Tanggung jawab:

- Menampilkan dashboard.
- Menampilkan tabel data.
- Menyediakan form pengelolaan data.
- Menampilkan grafik hasil prediksi.
- Menampilkan hasil analisis regresi.
- Menampilkan notifikasi sistem.

### B. Application Layer

Lapisan ini menggunakan PHP Native dengan pola Model-View-Controller (MVC).

Tanggung jawab:

- Mengelola autentikasi.
- Memproses permintaan pengguna.
- Melakukan validasi input.
- Mengelola komunikasi dengan database.
- Mengirim permintaan analisis ke Python.
- Mengambil hasil pengolahan.
- Mengatur penyimpanan hasil analisis.

### C. Processing Layer

Lapisan ini menggunakan Python untuk menjalankan proses pengolahan data.

Tanggung jawab:

- Mengambil data yang diperlukan untuk pengolahan.
- Melakukan pemeriksaan dan praproses data.
- Menjalankan model Prophet.
- Menjalankan regresi linier berganda.
- Menghitung metrik evaluasi.
- Menghasilkan hasil pengolahan dalam format yang dapat diterima aplikasi web.

### D. Data Layer

MySQL digunakan sebagai media penyimpanan data.

Data yang disimpan mencakup:

- Data administrator.
- Data inflasi.
- Data harga Solar.
- Data komoditas.
- Data historis harga bahan pokok.
- Data proses analisis.
- Data hasil prediksi.
- Data hasil regresi.

---

# 3. Arsitektur Komunikasi PHP dan Python

## 3.1 Pendekatan Komunikasi

PHP bertugas menerima permintaan administrator, sedangkan Python menjalankan proses pengolahan data.

Kedua komponen berkomunikasi menggunakan mekanisme HTTP API dengan format pertukaran data JSON.

Pendekatan ini dipilih agar proses statistik tidak bercampur dengan logika aplikasi web.

## 3.2 Alur Komunikasi

```mermaid
sequenceDiagram
    actor Admin as Administrator
    participant UI as Web Interface
    participant PHP as PHP Application
    participant DB as MySQL
    participant PY as Python Service

    Admin->>UI: Memilih analisis atau prediksi
    UI->>PHP: Mengirim permintaan
    PHP->>PHP: Validasi permintaan
    PHP->>DB: Mengambil data penelitian
    DB-->>PHP: Mengembalikan data
    PHP->>PY: Mengirim data melalui API
    PY->>PY: Memvalidasi dan memproses data
    PY->>PY: Menjalankan model statistik
    PY-->>PHP: Mengirim hasil dalam JSON
    PHP->>DB: Menyimpan hasil pengolahan
    DB-->>PHP: Konfirmasi penyimpanan
    PHP-->>UI: Mengirim hasil
    UI-->>Admin: Menampilkan hasil analisis
```

## 3.3 Format Permintaan API

Contoh permintaan analisis regresi:

```json
{
  "method": "regression",
  "commodity_id": 1,
  "period_start": "2020-01",
  "period_end": "2026-12"
}
```

Contoh permintaan prediksi Prophet:

```json
{
  "method": "prophet",
  "commodity_id": 1,
  "forecast_period": 6
}
```

Contoh tersebut merupakan rancangan awal. Rentang periode dan parameter model harus disesuaikan dengan kebutuhan penelitian.

## 3.4 Format Respons API

Contoh respons berhasil:

```json
{
  "status": "success",
  "message": "Proses pengolahan berhasil",
  "data": {
    "commodity_id": 1,
    "method": "prophet",
    "result": []
  }
}
```

Contoh respons gagal:

```json
{
  "status": "error",
  "message": "Data historis tidak mencukupi",
  "data": null
}
```

## 3.5 Penanganan Kesalahan

Sistem harus menangani beberapa kondisi:

- Python service tidak dapat dihubungi.
- Data tidak lengkap.
- Format data tidak sesuai.
- Proses model gagal.
- Waktu pemrosesan melebihi batas.
- Hasil pengolahan gagal disimpan.

Pesan kesalahan yang ditampilkan kepada administrator harus mudah dipahami dan tidak membocorkan informasi sensitif seperti kredensial database atau detail internal server.

---

# 4. Arsitektur Pengolahan Data

## 4.1 Sumber Data

Data penelitian berasal dari sumber berikut:

| Data | Sumber |
|---|---|
| Inflasi Provinsi Aceh | BPS |
| Harga BBM Solar | Pertamina |
| Harga bahan pokok | PIHPS |

Data dimasukkan ke dalam sistem melalui pengelolaan manual atau mekanisme impor file yang disediakan aplikasi.

## 4.2 Variabel Penelitian

| Variabel | Keterangan |
|---|---|
| X1 | Inflasi Provinsi Aceh |
| X2 | Harga BBM jenis Solar |
| Y | Harga bahan pokok |

Komoditas yang dianalisis:

1. Beras Super I.
2. Gula Pasir Lokal.
3. Minyak Goreng Kemasan Bermerk I.
4. Telur Ayam Ras Segar.
5. Bawang Merah Sedang.

## 4.3 Tahapan Praproses

Praproses data dilakukan sebelum proses analisis dan prediksi.

Tahapan:

1. Membaca data dari database.
2. Memeriksa format periode.
3. Memeriksa nilai kosong.
4. Memeriksa data duplikat.
5. Memeriksa kesesuaian periode.
6. Memeriksa konsistensi satuan.
7. Menyiapkan dataset sesuai metode yang digunakan.

**Catatan:** Data yang hilang tidak boleh otomatis diisi dengan nol. Penanganannya harus mengikuti karakteristik data dan metodologi penelitian.

## 4.4 Diagram Praproses

```mermaid
flowchart TD
    A([Mulai]) --> B[Ambil Data dari Database]
    B --> C[Periksa Format Data]
    C --> D{Data Valid?}

    D -- Tidak --> E[Tampilkan Kesalahan]
    E --> Z([Selesai])

    D -- Ya --> F[Periksa Data Kosong]
    F --> G[Periksa Data Duplikat]
    G --> H[Periksa Kesesuaian Periode]
    H --> I[Periksa Konsistensi Satuan]
    I --> J[Dataset Siap Digunakan]
    J --> Z
```

---

# 5. Arsitektur Model Prophet

## 5.1 Tujuan

Prophet digunakan untuk melakukan prediksi harga masing-masing komoditas berdasarkan data historis harga.

Model dijalankan secara terpisah untuk setiap komoditas.

## 5.2 Input Model

Data minimal yang dibutuhkan:

| Kolom | Keterangan |
|---|---|
| ds | Tanggal atau periode observasi |
| y | Harga komoditas |

Format dataset:

```text
ds          y
2020-01-01  12000
2020-02-01  12200
2020-03-01  12100
```

Angka di atas hanya contoh format, bukan data penelitian sebenarnya.

## 5.3 Proses Model

1. Mengambil data historis harga.
2. Mengubah data ke format yang dibutuhkan Prophet.
3. Memeriksa kelengkapan observasi.
4. Membagi data menjadi data pelatihan dan pengujian sesuai rancangan evaluasi.
5. Melatih model Prophet menggunakan data pelatihan.
6. Menghasilkan prediksi pada periode pengujian.
7. Menghitung MAE, RMSE, dan MAPE.
8. Melatih ulang model menggunakan data historis yang ditentukan untuk menghasilkan prediksi periode mendatang.
9. Menyimpan hasil prediksi dan evaluasi.

Pembagian data harus mempertahankan urutan waktu. Data masa depan tidak boleh masuk ke data pelatihan ketika mengukur performa pada data pengujian.

## 5.4 Diagram Proses Prophet

```mermaid
flowchart TD
    A([Mulai]) --> B[Ambil Data Harga Komoditas]
    B --> C[Praproses Data]
    C --> D[Susun Format ds dan y]
    D --> E[Bagi Data Training dan Testing]
    E --> F[Latih Model Prophet]
    F --> G[Prediksi Data Testing]
    G --> H[Hitung MAE, RMSE, MAPE]
    H --> I[Latih Ulang Model untuk Prediksi Mendatang]
    I --> J[Prediksi Periode Mendatang]
    J --> K[Simpan Hasil]
    K --> L([Selesai])
```

## 5.5 Evaluasi Model

Metrik evaluasi:

- Mean Absolute Error (MAE).
- Root Mean Squared Error (RMSE).
- Mean Absolute Percentage Error (MAPE).

Metrik dihitung dengan membandingkan hasil prediksi pada data pengujian terhadap nilai aktual.

Jika nilai aktual nol, MAPE tidak dapat dihitung secara langsung pada observasi tersebut. Sistem harus menangani kondisi ini secara eksplisit.

---

# 6. Arsitektur Regresi Linier Berganda

## 6.1 Tujuan

Regresi linier berganda digunakan untuk menganalisis hubungan antara inflasi Provinsi Aceh dan harga Solar terhadap harga masing-masing komoditas.

Setiap komoditas dianalisis secara terpisah.

## 6.2 Model Matematis

Persamaan regresi:

Y = a + b1X1 + b2X2 + e

Keterangan:

- Y: Harga bahan pokok.
- a: Konstanta.
- b1: Koefisien inflasi.
- b2: Koefisien harga Solar.
- X1: Inflasi Provinsi Aceh.
- X2: Harga Solar.
- e: Error.

## 6.3 Input Model

Dataset harus memiliki pasangan periode yang sama.

Contoh format:

```text
periode     inflasi     harga_solar     harga_beras
2020-01     0.25        5500            12000
2020-02     0.30        5500            12200
2020-03     0.18        5500            12100
```

Nilai tersebut hanya ilustrasi struktur dataset.

## 6.4 Proses Analisis

1. Mengambil data inflasi.
2. Mengambil data harga Solar.
3. Mengambil data harga komoditas.
4. Menggabungkan data berdasarkan periode.
5. Memeriksa data kosong dan duplikasi.
6. Menjalankan regresi linier berganda.
7. Menghasilkan koefisien regresi.
8. Melakukan pengujian statistik sesuai metodologi penelitian.
9. Menyimpan hasil analisis.

## 6.5 Pengujian Statistik

Hasil analisis dapat mencakup:

- Persamaan regresi.
- Koefisien regresi.
- Uji t.
- Uji F.
- Koefisien determinasi (R²).
- Pengujian asumsi klasik yang ditetapkan dalam penelitian.

Jenis pengujian asumsi klasik harus mengikuti metodologi penelitian dan karakteristik dataset. Sistem tidak boleh menampilkan pengujian yang tidak benar-benar dijalankan.

## 6.6 Diagram Proses Regresi

```mermaid
flowchart TD
    A([Mulai]) --> B[Ambil Data Inflasi]
    A --> C[Ambil Data Solar]
    A --> D[Ambil Data Harga Komoditas]

    B --> E[Gabungkan Berdasarkan Periode]
    C --> E
    D --> E

    E --> F[Validasi Dataset]
    F --> G{Data Memenuhi Syarat?}

    G -- Tidak --> H[Tampilkan Pesan Kesalahan]
    H --> Z([Selesai])

    G -- Ya --> I[Jalankan Regresi Linier Berganda]
    I --> J[Hitung Koefisien Regresi]
    J --> K[Lakukan Pengujian Statistik]
    K --> L[Simpan Hasil Analisis]
    L --> Z
```

---

# 7. Struktur Direktori Aplikasi

Struktur direktori berikut digunakan sebagai rancangan awal.

```text
project/
│
├── app/
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── InflationController.php
│   │   ├── SolarController.php
│   │   ├── CommodityController.php
│   │   ├── PriceController.php
│   │   ├── RegressionController.php
│   │   ├── ForecastController.php
│   │   └── HistoryController.php
│   │
│   ├── models/
│   │   ├── User.php
│   │   ├── Inflation.php
│   │   ├── Solar.php
│   │   ├── Commodity.php
│   │   ├── CommodityPrice.php
│   │   └── Analysis.php
│   │
│   ├── services/
│   │   ├── PythonService.php
│   │   ├── RegressionService.php
│   │   └── ForecastService.php
│   │
│   ├── views/
│   │   ├── layouts/
│   │   ├── auth/
│   │   ├── dashboard/
│   │   ├── inflation/
│   │   ├── solar/
│   │   ├── commodities/
│   │   ├── prices/
│   │   ├── regression/
│   │   ├── forecast/
│   │   └── history/
│   │
│   └── core/
│       ├── Controller.php
│       ├── Model.php
│       ├── Database.php
│       └── Router.php
│
├── config/
│   ├── app.php
│   └── database.php
│
├── public/
│   ├── index.php
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── images/
│   └── uploads/
│
├── python/
│   ├── app.py
│   ├── requirements.txt
│   ├── services/
│   │   ├── preprocessing.py
│   │   ├── prophet_service.py
│   │   └── regression_service.py
│   ├── models/
│   │   └── evaluation.py
│   └── utils/
│       └── validators.py
│
├── storage/
│   ├── logs/
│   └── temporary/
│
├── database/
│   └── schema.sql
│
├── .env.example
└── README.md
```

## 7.1 Penjelasan Direktori

| Direktori | Fungsi |
|---|---|
| app/controllers | Mengatur permintaan dari pengguna |
| app/models | Mengelola interaksi dengan database |
| app/services | Menangani proses bisnis dan komunikasi layanan |
| app/views | Menyimpan tampilan halaman |
| app/core | Komponen inti MVC |
| config | Konfigurasi aplikasi |
| public | Direktori yang dapat diakses browser |
| python | Layanan pengolahan data |
| storage | Log dan file sementara |
| database | File struktur database |

File sensitif seperti `.env` tidak boleh diletakkan pada direktori publik.

---

# 8. Keamanan Sistem

Keamanan diterapkan pada setiap lapisan aplikasi.

## 8.1 Autentikasi

- Menggunakan password hashing.
- Menggunakan session untuk autentikasi.
- Melakukan regenerasi session ID setelah login.
- Mengakhiri session ketika logout.

## 8.2 Database

- Menggunakan prepared statement.
- Membatasi hak akses akun database.
- Menyimpan kredensial pada konfigurasi yang tidak dapat diakses publik.
- Melakukan validasi sebelum menyimpan data.

## 8.3 API Python

- API hanya menerima permintaan yang telah diotorisasi.
- Menggunakan token internal atau mekanisme autentikasi layanan.
- Membatasi ukuran permintaan.
- Melakukan validasi parameter.
- Tidak mengekspos service Python secara langsung ke internet apabila tidak diperlukan.

## 8.4 File dan Log

- Membatasi jenis file impor.
- Memeriksa ukuran file.
- Menyimpan file sementara di luar direktori publik.
- Tidak menyimpan password atau token rahasia dalam log.

---

# 9. Deployment Architecture

## 9.1 Lingkungan Pengembangan

Komponen:

- Web server lokal.
- PHP.
- MySQL.
- Python.
- Browser modern.

PHP dan Python dijalankan dalam lingkungan pengembangan yang sama atau melalui service terpisah.

## 9.2 Lingkungan Produksi

Deployment harus mendukung:

1. Web server untuk PHP.
2. Database MySQL.
3. Python runtime.
4. Dependensi Prophet dan pustaka statistik.
5. Komunikasi internal PHP dengan Python.

Contoh rancangan:

```mermaid
flowchart TB
    USER["Administrator"]
    WEB["Web Server<br/>PHP Application"]
    PY["Python Processing Service"]
    DB[("MySQL Database")]

    USER --> WEB
    WEB <--> PY
    WEB <--> DB
    PY --> DB
```

## 9.3 Catatan Hosting

Tidak semua layanan shared hosting mendukung eksekusi Python atau instalasi dependensi Prophet.

Karena itu, pilihan deployment perlu mempertimbangkan:

- Dukungan Python.
- Kemampuan menjalankan service secara berkelanjutan.
- Ketersediaan resource CPU dan RAM.
- Batas waktu eksekusi.
- Koneksi internal antarservice.

Pilihan yang lebih sesuai adalah VPS atau layanan hosting yang mendukung PHP dan Python secara bersamaan.

---

# 10. Logging dan Penanganan Error

Sistem mencatat kejadian penting seperti:

- Login administrator.
- Kegagalan autentikasi.
- Kegagalan penyimpanan data.
- Kegagalan komunikasi PHP dan Python.
- Kegagalan proses regresi.
- Kegagalan proses prediksi.
- Keberhasilan proses analisis dan prediksi.

Log digunakan untuk membantu proses pemeriksaan dan pemeliharaan sistem.

Informasi sensitif tidak boleh ditampilkan kepada pengguna.

---

# 11. Keputusan Arsitektur

| No. | Keputusan | Alasan |
|---|---|---|
| 1 | PHP Native MVC | Memisahkan logika aplikasi dan tampilan |
| 2 | MySQL | Menyimpan data penelitian secara terstruktur |
| 3 | Python Processing Service | Mendukung pengolahan data dan model statistik |
| 4 | HTTP API dan JSON | Memisahkan komunikasi PHP dan Python |
| 5 | Prophet | Digunakan untuk prediksi harga |
| 6 | Regresi Linier Berganda | Digunakan untuk menganalisis hubungan variabel |
| 7 | Chart.js | Menampilkan grafik interaktif |
| 8 | VPS atau hosting pendukung Python | Menjamin ketersediaan lingkungan pemrosesan |

---

# 12. Risiko Teknis

| Risiko | Dampak | Penanganan |
|---|---|---|
| Python tidak tersedia pada hosting | Model tidak dapat dijalankan | Memilih hosting yang mendukung Python |
| Data tidak lengkap | Analisis gagal atau tidak valid | Validasi dataset |
| Proses prediksi terlalu lama | Respons aplikasi lambat | Menggunakan proses asynchronous jika diperlukan |
| API tidak dapat dihubungi | Proses pengolahan gagal | Timeout dan penanganan error |
| Perubahan data historis | Hasil lama sulit direproduksi | Menyimpan referensi dataset |
| Ketidaksesuaian periode | Hasil regresi tidak valid | Validasi penggabungan data |

---

# 13. Kesimpulan

Arsitektur sistem menggunakan PHP Native MVC sebagai aplikasi web, MySQL sebagai penyimpanan data, dan Python sebagai layanan pengolahan data.

Prophet digunakan untuk memprediksi harga bahan pokok berdasarkan data historis, sedangkan regresi linier berganda digunakan untuk menganalisis hubungan inflasi Provinsi Aceh dan harga Solar terhadap harga komoditas.

Pemisahan komponen tersebut diharapkan membuat sistem lebih terstruktur, mudah diuji, dan dapat dikembangkan sesuai kebutuhan penelitian.

**Status Dokumen:** Draft untuk ditinjau dan disetujui sebelum penyusunan Database Design.

