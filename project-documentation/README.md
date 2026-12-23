# Dokumentasi Pengembangan Website

## Analisis dan Prediksi Harga Bahan Pokok Ditinjau dari Inflasi Provinsi Aceh dan Harga BBM Menggunakan Metode Prophet dan Regresi Linier Berganda

---

## 1. Deskripsi Proyek

Repositori dokumentasi ini berisi rancangan teknis lengkap untuk pengembangan sistem informasi berbasis web guna mengelola data penelitian, menganalisis pengaruh inflasi Provinsi Aceh dan harga BBM jenis Solar terhadap lima komoditas kebutuhan pokok menggunakan **Regresi Linier Berganda**, serta memprediksi harga masing-masing komoditas menggunakan metode **Prophet**.

Aplikasi ini dibangun sebagai implementasi penelitian akademik (bukan platform perdagangan/marketplace) dengan satu aktor utama, yaitu **Administrator**.

### Objek & Variabel Penelitian

- **Variabel Independen:**
  - `X1`: Tingkat Inflasi Provinsi Aceh (bulanan, Month-to-Month — *perlu ditegaskan pada finalisasi data*)
  - `X2`: Harga BBM jenis Solar
- **Variabel Dependen (5 Komoditas):**
  1. `Y1`: Beras Super I
  2. `Y2`: Gula Pasir Lokal
  3. `Y3`: Minyak Goreng Kemasan Bermerk I
  4. `Y4`: Telur Ayam Ras Segar
  5. `Y5`: Bawang Merah Sedang
- **Sumber Data:** BPS (inflasi Provinsi Aceh), PT Pertamina (Persero) (harga Solar), dan PIHPS Nasional (harga bahan pokok).
- **Periode Data:** Mulai Januari 2020 hingga data terbaru yang tersedia sesuai batas penelitian.

---

## 2. Tujuan Sistem

1. Menyimpan dan mengelola data inflasi Provinsi Aceh, harga BBM Solar, dan harga lima komoditas kebutuhan pokok secara terstruktur.
2. Menjalankan analisis **Regresi Linier Berganda** per komoditas beserta pengujian statistik dan asumsi klasik.
3. Menjalankan prediksi harga **Prophet** per komoditas beserta evaluasi **MAE**, **RMSE**, dan **MAPE** pada data uji kronologis.
4. Menyimpan riwayat proses beserta *snapshot* dataset agar hasil penelitian dapat ditelusuri kembali.
5. Menyajikan informasi dan hasil pengolahan dalam dashboard modern berbasis tabel dan grafik interaktif.

---

## 3. Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Backend Web | PHP Native MVC |
| Database | MySQL (`db_prediksi_bahan_pokok`, 10 tabel) |
| Data Processing | Python Processing Service (HTTP API / JSON) |
| Forecasting | Prophet |
| Statistical Analysis | Regresi Linier Berganda (Python) |
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| UI Framework | Bootstrap 5 |
| Data Visualization | Chart.js |
| Icon Library | Lucide Icons |
| Notifikasi / Dialog | SweetAlert2 (tambahan untuk konfirmasi & toast) |
| Metode Pengembangan | Waterfall |
| Pengujian | Black-Box Testing |

---

## 4. Daftar Dokumentasi

| Urutan | Dokumen | Deskripsi | Status |
|---|---|---|---|
| 1 | [BRD.md](./01-business/BRD.md) | Business Requirements Document: latar belakang, tujuan bisnis, stakeholder, aturan bisnis, ruang lingkup, dan risiko. | Draft |
| 2 | [PRD.md](./02-product/PRD.md) | Product Requirements Document: kebutuhan fungsional (`FR-001`–`FR-059`), non-fungsional, alur pengguna, dan kebutuhan antarmuka. | Draft |
| 3 | [ARCHITECTURE.md](./03-technical/ARCHITECTURE.md) | Technical Architecture: pemisahan 4 layer, komunikasi PHP↔Python (HTTP API JSON), alur Prophet & Regresi, keamanan, dan deployment. | Draft |
| 4 | [DATABASE.md](./04-database/DATABASE.md) | Database Design: skema `db_prediksi_bahan_pokok` (10 tabel termasuk snapshot dataset), ERD, SQL DDL, dan aturan integritas. | Draft |
| 5 | [STYLING.md](./05-design/STYLING.md) | UI/UX Design System: Modern Dark Dashboard, palet warna, tipografi `Inter`, token CSS, komponen, dan responsivitas. | Draft |
| 6 | [IMPLEMENTATION_BLUEPRINT.md](./IMPLEMENTATION_BLUEPRINT.md) | Panduan implementasi 12 tahap, prioritas fitur (`P0`–`P2`), struktur direktori, dan keputusan yang harus diselesaikan sebelum implementasi. | Draft |

---

## 5. Panduan Membaca Dokumentasi

1. Mulai dari **`BRD.md`** untuk memahami alasan bisnis, ruang lingkup penelitian, dan aturan bisnis (`BR-01`–`BR-12`).
2. Lanjutkan ke **`PRD.md`** untuk memetakan daftar fitur (`FR-001`–`FR-059`), alur sistem, dan kriteria penerimaan.
3. Baca **`ARCHITECTURE.md`** untuk memahami batas tanggung jawab PHP Native MVC, Python Processing Service, dan aspek keamanan/deployment.
4. Gunakan **`DATABASE.md`** sebagai acuan pembuatan schema MySQL (`schema.sql`) dan strategi *snapshot* riwayat analisis.
5. Gunakan **`STYLING.md`** sebagai panduan tampilan (token warna, layout sidebar/topbar, komponen Bootstrap 5 dark mode, dan grafik Chart.js).
6. Ikuti **`IMPLEMENTATION_BLUEPRINT.md`** untuk urutan eksekusi kode bertahap (Tahap 1 s.d. Tahap 12) setelah seluruh keputusan terbuka dikonfirmasi.

