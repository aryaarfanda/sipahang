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

## Deploy ke Vercel + Supabase (PostgreSQL)

Repositori ini sudah dilengkapi **Vercel Services** (`vercel.json` + 2 `Dockerfile.vercel` untuk PHP 8.2 dan Python 3.12) serta dukungan **dual-driver** (`mysql` untuk XAMPP lokal, `pgsql` untuk Supabase PostgreSQL).

1. **Siapkan database Supabase** (project baru `sipahang`, region `ap-southeast-1`):
   - Jalankan [`database/schema_postgres.sql`](./database/schema_postgres.sql) (11 tabel + index FK + trigger `updated_at` + **RLS aktif di semua tabel**).
   - Jalankan [`database/seed_postgres.sql`](./database/seed_postgres.sql) (5 komoditas penelitian).
   - Impor [`database/raw/inflasi_aceh_bps_2014_2025.csv`](./database/raw/inflasi_aceh_bps_2014_2025.csv) & [`database/raw/harga_biosolar_pertamina_2020_2026.csv`](./database/raw/harga_biosolar_pertamina_2020_2026.csv).
   - Buat akun admin dengan `scripts/create_admin.php --username=admin --password="<PASSWORD_KUAT>"` (setelah mengisi `.env` Supabase).
2. **Import repo ke Vercel** (`vercel.com/new` → pilih `aryaarfanda/sipahang`).
3. **Set Environment Variables** di Vercel Dashboard *(jangan isi `PYTHON_API_URL` manual — otomatis disuntikkan oleh service binding)*:
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<domain>.vercel.app`
   - `PYTHON_API_TOKEN=<string-acak-panjang>`
   - `DB_DRIVER=pgsql`, `DB_HOST=<supavisor-pooler-host>`, `DB_PORT=6543` *(Transaction Pooler IPv4; `PDO::ATTR_EMULATE_PREPARES` aktif otomatis)*, `DB_NAME=postgres`, `DB_USER=postgres.<project-ref>`, `DB_PASS=<db-password>`, `DB_SSLMODE=require`, `SESSION_DRIVER=database`
4. Pilih **Function Region: Singapore (`sin1`)** agar sejajar dengan Supabase `ap-southeast-1`.

---

## Dokumentasi Perencanaan

Seluruh dokumen BRD, PRD, Arsitektur, Database, Styling, dan Implementation Blueprint tersedia di folder [`project-documentation/`](./project-documentation/README.md).

