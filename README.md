# SiPahang — Sistem Analisis dan Prediksi Harga Bahan Pokok Provinsi Aceh

Implementasi sistem berbasis web untuk penelitian **Analisis dan Prediksi Harga Bahan Pokok Ditinjau dari Inflasi Provinsi Aceh dan Harga BBM Menggunakan Metode Prophet dan Regresi Linier Berganda**.

---

## Fitur Utama

- **Autentikasi Administrator** (`password_hash` bcrypt, CSRF token, regenerasi session ID).
- **Dashboard Modern Dark** (4 kartu KPI, ringkasan 5 komoditas, grafik harga/inflasi/Solar, prediksi terakhir, aktivitas terbaru, status Python API).
- **Pengelolaan Data Penelitian** (CRUD, pencarian, filter periode, pencegahan duplikat, dan **impor CSV**):
  - Data Inflasi Provinsi Aceh (`X1`, Month-to-Month, BPS).
  - Data Harga BBM Solar (`X2`, PT Pertamina).
  - Data Komoditas (`Y1–Y5`, 5 komoditas penelitian).
  - Data Harga Bahan Pokok (PIHPS Nasional).
- **Analisis Regresi Linier Berganda** (`Y = a + b1·X1 + b2·X2 + e`):
  - R², Adjusted R², Uji F, Uji t, Std. Error, p-value.
  - Uji asumsi klasik: Normalitas (Shapiro-Wilk & Jarque-Bera), Multikolinearitas (VIF & Tolerance), Heteroskedastisitas (Breusch-Pagan), dan Autokorelasi (Durbin-Watson).
  - Interpretasi naratif statistik otomatis (menjaga prinsip asosiasi, bukan sebab-akibat mutlak).
- **Prediksi Harga Prophet**:
  - Pembagian kronologis *training/testing* (tanpa *future leakage*).
  - Evaluasi **MAE, RMSE, dan MAPE** pada data testing + klasifikasi Lewis (1982).
  - Prediksi horizon 1–36 bulan ke depan + batas ketidakpastian 95% + komponen tren & musiman.
- **Riwayat & Snapshot Dataset**:
  - Seluruh proses disimpan di `tb_analysis_runs` + `tb_analysis_dataset` (hash SHA-256) sehingga hasil lama tidak berubah walau data sumber diperbarui.

---

## Prasyarat

- PHP 8.1+ (dengan ekstensi `pdo_mysql`, `curl`, `mbstring`, `json`)
- MySQL 8.0+ atau MariaDB 10.4+ (XAMPP)
- Python 3.10+ dengan paket `prophet`, `pandas`, `numpy`, `statsmodels`, `scipy`

---

## Instalasi & Menjalankan Sistem

### 1. Konfigurasi Database & Akun Admin
Pastikan MySQL/MariaDB di XAMPP sudah berjalan, lalu jalankan di terminal dari folder proyek:

```powershell
C:\xampp\php\php.exe scripts\setup_db.php
C:\xampp\php\php.exe scripts\create_admin.php --username=admin --password="<PASSWORD_KUAT_MIN_8_KARAKTER>" --name="Administrator Penelitian"
```

> **Opsional (untuk pengujian sistem saja, BUKAN data penelitian aktual):**
> ```powershell
> C:\xampp\php\php.exe scripts\seed_simulation_data.php --confirm
> # Untuk menghapus kembali seluruh baris berlabel [SIMULASI]:
> C:\xampp\php\php.exe scripts\seed_simulation_data.php --clear-simulasi
> ```

### 2. Jalankan Python Processing Service
Python service bersifat *stateless* (HTTP API JSON di `127.0.0.1:5000`, tanpa akses langsung ke MySQL, diamankan `X-Internal-Token` dari `.env`):

```powershell
python python-service\main.py
```
Atau klik dua kali `start-python.bat`.

### 3. Akses Aplikasi Web
- Melalui **XAMPP Apache**: `http://localhost/sipahang/public` (atau `http://localhost/sipahang/`)
- Atau via **PHP built-in server**:
  ```powershell
  C:\xampp\php\php.exe -S 127.0.0.1:8080 -t public
  ```
  lalu buka `http://127.0.0.1:8080`.

---

## Dokumentasi Perencanaan

Seluruh dokumen BRD, PRD, Arsitektur, Database, Styling, dan Implementation Blueprint tersedia di folder [`project-documentation/`](./project-documentation/README.md).

