# IMPLEMENTATION BLUEPRINT
## Sistem Analisis dan Prediksi Harga Bahan Pokok Ditinjau dari Inflasi Provinsi Aceh dan Harga BBM Menggunakan Metode Prophet dan Regresi Linier Berganda

**Status:** Draft  
**Tahap:** Final Documentation Review & Implementation Blueprint  
**Versi:** 1.0

---

# 1. Tujuan Dokumen

Dokumen ini menjadi pedoman implementasi sistem berdasarkan dokumen BRD, PRD, Architecture, Database Design, dan UI/UX Styling yang telah disusun.

Tujuan utamanya:

1. Memastikan seluruh dokumen perencanaan memiliki arah implementasi yang konsisten.
2. Menentukan urutan pengembangan sistem.
3. Menjelaskan hubungan antarmodul.
4. Mengidentifikasi keputusan teknis dan metodologis yang belum final.
5. Menentukan kriteria penyelesaian setiap tahap pengembangan.

Dokumen ini bukan pengganti dokumen sebelumnya, melainkan panduan pelaksanaan pengembangan aplikasi.

# 2. Hasil Review Konsistensi Dokumen

## 2.1 Konsistensi Ruang Lingkup

Sistem memiliki dua fungsi analisis utama:

| Metode | Tujuan | Data Utama | Hasil |
|---|---|---|---|
| Prophet | Melakukan prediksi harga bahan pokok | Riwayat harga komoditas | Prediksi harga periode mendatang |
| Regresi Linier Berganda | Menganalisis hubungan inflasi dan harga Solar dengan harga komoditas | Inflasi, harga Solar, dan harga komoditas | Koefisien regresi dan hasil pengujian statistik |

Kedua metode memiliki tujuan berbeda. Hasil regresi tidak boleh ditampilkan seolah-olah merupakan hasil prediksi Prophet, begitu juga sebaliknya.

## 2.2 Konsistensi Variabel Penelitian

Variabel penelitian yang digunakan:

| Kode | Variabel | Keterangan |
|---|---|---|
| X1 | Inflasi Provinsi Aceh | Data inflasi bulanan |
| X2 | Harga BBM Solar | Data harga Solar sesuai periode penelitian |
| Y1 | Beras Super I | Harga komoditas beras |
| Y2 | Gula Pasir Lokal | Harga komoditas gula |
| Y3 | Minyak Goreng Kemasan Bermerk I | Harga komoditas minyak goreng |
| Y4 | Telur Ayam Ras Segar | Harga komoditas telur |
| Y5 | Bawang Merah Sedang | Harga komoditas bawang merah |

Setiap komoditas dianalisis secara terpisah sebagai variabel dependen pada model regresi dan sebagai seri waktu pada model Prophet.

## 2.3 Konsistensi Arsitektur

Arsitektur yang digunakan:

- **Frontend:** HTML, CSS, JavaScript, Bootstrap 5, Chart.js, Lucide Icons, dan SweetAlert2.
- **Backend aplikasi:** PHP Native dengan pola MVC.
- **Pengolahan data dan model:** Python.
- **Database:** MySQL.
- **Komunikasi:** HTTP API dengan format JSON antara PHP dan Python.

PHP bertanggung jawab mengelola aplikasi, autentikasi, data, dan tampilan. Python bertanggung jawab menjalankan proses analisis dan prediksi.

## 2.4 Konsistensi Database

Database menggunakan sepuluh tabel utama:

1. `tb_users`
2. `tb_inflasi`
3. `tb_solar`
4. `tb_komoditas`
5. `tb_harga_pokok`
6. `tb_analysis_runs`
7. `tb_analysis_dataset`
8. `tb_regresi_results`
9. `tb_prophet_results`
10. `tb_prophet_forecasts`

Tabel analisis digunakan untuk menyimpan riwayat proses, sedangkan tabel snapshot menyimpan data yang digunakan pada saat analisis dijalankan.

Dengan pendekatan ini, hasil analisis terdahulu tetap dapat ditelusuri meskipun data utama mengalami perubahan.

# 3. Keputusan yang Harus Diselesaikan Sebelum Implementasi

Beberapa hal belum dapat ditetapkan hanya berdasarkan rancangan sistem.

| No. | Keputusan | Hal yang Perlu Ditetapkan |
|---|---|---|
| 1 | Harga Solar bulanan | Metode penentuan nilai Solar ketika harga berubah dalam satu bulan |
| 2 | Satuan komoditas | Satuan asli dari masing-masing data PIHPS |
| 3 | Periode penelitian | Tanggal awal dan akhir berdasarkan kelengkapan data |
| 4 | Periode prediksi | Jumlah bulan yang akan diprediksi |
| 5 | Data kosong | Aturan penanganan data yang hilang |
| 6 | Deployment | Ketersediaan server untuk PHP, MySQL, dan Python |
| 7 | Pengujian regresi | Jenis uji asumsi klasik yang digunakan dalam penelitian |

**Catatan:** Data yang tidak tersedia tidak boleh langsung diisi dengan angka nol karena dapat mengubah hasil analisis. Penanganannya harus ditentukan berdasarkan karakteristik data dan dijelaskan dalam metodologi penelitian.

# 4. Urutan Implementasi Sistem

Pengembangan dilakukan secara bertahap agar kesalahan pada satu modul tidak merambat ke modul lainnya.

## Tahap 1: Persiapan Project

Aktivitas:

- Membuat direktori utama project.
- Menyiapkan PHP Native MVC.
- Menyiapkan koneksi database MySQL.
- Menyiapkan konfigurasi environment.
- Memasang Bootstrap 5 dan library frontend.
- Menyiapkan struktur direktori Python.

Output:

- Struktur project tersedia.
- Aplikasi PHP dapat dijalankan.
- Koneksi database berhasil.

Kriteria selesai:

- Halaman awal dapat dibuka.
- PHP dapat berkomunikasi dengan MySQL.
- Konfigurasi sensitif tidak disimpan langsung di source code.

## Tahap 2: Implementasi Database

Aktivitas:

- Membuat database.
- Membuat sepuluh tabel utama.
- Menentukan primary key dan foreign key.
- Membuat indeks untuk pencarian berdasarkan periode.
- Menambahkan akun administrator awal melalui proses yang aman.
- Menambahkan data master komoditas.

Output:

- Database siap digunakan.
- Relasi antartabel berjalan.
- Data master komoditas tersedia.

Kriteria selesai:

- Seluruh tabel berhasil dibuat.
- Relasi database dapat diuji.
- Data dapat disimpan dan dibaca dengan benar.

## Tahap 3: Autentikasi dan Layout Aplikasi

Aktivitas:

- Membuat halaman login.
- Membuat proses autentikasi.
- Menggunakan password hashing.
- Membuat session pengguna.
- Membuat sidebar dan topbar.
- Membuat layout responsif.

Output:

- Halaman login.
- Dashboard dasar.
- Layout utama aplikasi.

Kriteria selesai:

- Administrator dapat login dan logout.
- Halaman internal tidak dapat diakses tanpa autentikasi.
- Layout dapat digunakan pada desktop dan perangkat mobile.

## Tahap 4: Modul Pengelolaan Data

Modul yang dikembangkan:

1. Data inflasi.
2. Data harga Solar.
3. Data komoditas.
4. Data harga bahan pokok.

Fitur:

- Menampilkan data.
- Menambahkan data.
- Mengubah data.
- Menghapus data dengan validasi.
- Mengimpor data melalui Excel atau CSV jika fitur impor ditetapkan.
- Melakukan validasi periode dan satuan.

Output:

- Modul CRUD data.
- Data penelitian tersimpan di database.

Kriteria selesai:

- Data dapat dikelola administrator.
- Data duplikat dapat dicegah.
- Format periode konsisten.
- Validasi input berjalan.

## Tahap 5: Validasi dan Penyusunan Dataset Analisis

Aktivitas:

- Mengambil data berdasarkan periode penelitian.
- Menyesuaikan periode inflasi, Solar, dan harga komoditas.
- Memeriksa data kosong.
- Memeriksa data duplikat.
- Memeriksa konsistensi satuan.
- Menyusun dataset berdasarkan komoditas.
- Menyimpan snapshot dataset sebelum analisis.

Output:

- Dataset analisis yang telah divalidasi.
- Snapshot data pada setiap proses analisis.

Kriteria selesai:

- Data memiliki periode yang sesuai.
- Data yang tidak lengkap teridentifikasi.
- Dataset yang digunakan dapat ditelusuri kembali.

## Tahap 6: Implementasi Python API

Aktivitas:

- Menyiapkan lingkungan Python.
- Memasang library yang diperlukan.
- Membuat endpoint analisis.
- Membuat validasi request.
- Membuat format respons JSON.
- Menghubungkan PHP dengan Python melalui HTTP API.

Endpoint awal yang disarankan:

| Endpoint | Fungsi |
|---|---|
| `/health` | Memeriksa status layanan Python |
| `/prophet/forecast` | Menjalankan prediksi Prophet |
| `/regression/analyze` | Menjalankan regresi linier berganda |

Output:

- Layanan Python dapat dijalankan.
- PHP dapat mengirim data dan menerima hasil analisis.

Kriteria selesai:

- API menerima data dengan format yang benar.
- API mengembalikan hasil dalam format JSON.
- Error dapat ditangani tanpa merusak aplikasi utama.

## Tahap 7: Implementasi Metode Prophet

Aktivitas:

1. Mengambil riwayat harga satu komoditas.
2. Mengubah format data menjadi kolom `ds` dan `y`.
3. Memeriksa kelengkapan data.
4. Membagi data secara kronologis menjadi data pelatihan dan pengujian.
5. Melatih model Prophet.
6. Menghasilkan prediksi pada periode pengujian.
7. Menghitung MAE, RMSE, dan MAPE.
8. Melatih ulang model menggunakan data historis yang ditetapkan.
9. Menghasilkan prediksi periode mendatang.
10. Menyimpan hasil analisis.

Output:

- Hasil evaluasi model.
- Prediksi harga komoditas.
- Batas bawah dan batas atas prediksi jika tersedia dari model.
- Grafik aktual dan prediksi.

Kriteria selesai:

- Model dapat dijalankan untuk setiap komoditas.
- Evaluasi dilakukan menggunakan data pengujian.
- Hasil prediksi dapat disimpan dan ditampilkan.
- Data pengujian tidak tercampur dengan data pelatihan.

## Tahap 8: Implementasi Regresi Linier Berganda

Aktivitas:

1. Mengambil data inflasi.
2. Mengambil data harga Solar.
3. Mengambil data harga komoditas.
4. Menggabungkan data berdasarkan periode.
5. Memeriksa kelengkapan observasi.
6. Membentuk variabel X1, X2, dan Y.
7. Menjalankan regresi linier berganda.
8. Menghitung koefisien regresi.
9. Melakukan pengujian statistik sesuai metodologi penelitian.
10. Menyimpan hasil analisis.

Output:

- Persamaan regresi.
- Nilai koefisien.
- Nilai R² dan adjusted R².
- Hasil uji t dan uji F.
- Hasil pengujian asumsi klasik sesuai rancangan penelitian.

Kriteria selesai:

- Analisis dapat dilakukan untuk lima komoditas.
- Hasil regresi dapat disimpan.
- Hasil pengujian statistik dapat ditampilkan.
- Interpretasi tidak menyatakan hubungan statistik sebagai bukti sebab-akibat.

## Tahap 9: Modul Hasil dan Riwayat Analisis

Aktivitas:

- Menampilkan hasil Prophet.
- Menampilkan hasil regresi.
- Menampilkan grafik.
- Menampilkan informasi periode analisis.
- Menampilkan tanggal proses analisis.
- Menampilkan riwayat analisis.
- Menampilkan detail dataset yang digunakan.

Output:

- Halaman hasil analisis.
- Halaman riwayat analisis.
- Detail hasil setiap proses.

Kriteria selesai:

- Administrator dapat membuka hasil analisis sebelumnya.
- Hasil analisis dapat dibedakan berdasarkan metode dan komoditas.
- Data yang ditampilkan sesuai dengan hasil yang tersimpan.

## Tahap 10: Dashboard dan Penyempurnaan UI

Aktivitas:

- Menampilkan ringkasan jumlah data.
- Menampilkan informasi inflasi.
- Menampilkan ringkasan harga komoditas.
- Menampilkan hasil analisis terbaru.
- Menampilkan grafik tren.
- Menyesuaikan tampilan responsif.
- Memeriksa konsistensi komponen UI.

Output:

- Dashboard final.
- Tampilan aplikasi yang konsisten.

Kriteria selesai:

- Informasi dashboard berasal dari database.
- Grafik memiliki label, satuan, dan periode yang jelas.
- Tampilan dapat digunakan pada berbagai ukuran layar.

## Tahap 11: Pengujian Sistem

Pengujian dilakukan menggunakan metode Black-Box Testing.

Area pengujian:

| No. | Modul | Pengujian |
|---|---|---|
| 1 | Login | Login valid dan tidak valid |
| 2 | Data inflasi | Tambah, ubah, hapus, dan validasi |
| 3 | Data Solar | Tambah, ubah, hapus, dan validasi |
| 4 | Data komoditas | Pengelolaan data master |
| 5 | Harga bahan pokok | Validasi dan pengelolaan data |
| 6 | Dataset analisis | Pemeriksaan periode dan data kosong |
| 7 | Prophet | Proses prediksi dan penyimpanan hasil |
| 8 | Regresi | Proses analisis dan penyimpanan hasil |
| 9 | Riwayat | Menampilkan hasil analisis terdahulu |
| 10 | Dashboard | Menampilkan data dan grafik |

Output:

- Dokumen hasil pengujian.
- Daftar kesalahan yang ditemukan.
- Perbaikan sistem.

## Tahap 12: Deployment

Aktivitas:

- Menyiapkan server.
- Mengatur konfigurasi database.
- Mengatur layanan Python.
- Mengatur koneksi PHP ke Python.
- Mengatur HTTPS.
- Mengatur backup database.
- Melakukan pengujian setelah deployment.

Output:

- Sistem dapat diakses melalui lingkungan deployment.
- Seluruh modul utama dapat digunakan.

# 5. Struktur Direktori Project

Struktur direktori yang disarankan:

```text
project/
│
├── app/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   ├── core/
│   └── helpers/
│
├── config/
│   ├── database.php
│   └── app.php
│
├── public/
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   ├── images/
│   │   └── vendor/
│   └── index.php
│
├── python-service/
│   ├── app/
│   │   ├── routes/
│   │   ├── services/
│   │   ├── models/
│   │   └── utils/
│   ├── requirements.txt
│   └── main.py
│
├── storage/
│   ├── logs/
│   └── exports/
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── .env
├── .gitignore
└── README.md
```

# 6. Urutan Prioritas Fitur

Prioritas pengembangan:

| Prioritas | Fitur | Keterangan |
|---|---|---|
| P0 | Database dan autentikasi | Fondasi sistem |
| P0 | Pengelolaan data penelitian | Sumber seluruh analisis |
| P0 | Validasi dan penyusunan dataset | Menjamin data analisis konsisten |
| P0 | Prophet | Fungsi utama prediksi |
| P0 | Regresi linier berganda | Fungsi utama analisis hubungan |
| P0 | Penyimpanan hasil analisis | Menjaga riwayat |
| P1 | Dashboard | Ringkasan informasi |
| P1 | Grafik interaktif | Visualisasi hasil |
| P1 | Riwayat analisis | Penelusuran hasil |
| P2 | Ekspor laporan | Fitur tambahan jika waktu memungkinkan |

Fitur prioritas P0 harus diselesaikan sebelum fitur tambahan dikembangkan.

# 7. Kriteria Penyelesaian Sistem

Sistem dapat dinyatakan selesai apabila:

1. Administrator dapat login dan mengelola data penelitian.
2. Data inflasi, Solar, dan harga komoditas dapat disimpan.
3. Sistem dapat memvalidasi dan menyusun dataset berdasarkan periode.
4. Sistem dapat menjalankan Prophet untuk lima komoditas.
5. Sistem dapat mengevaluasi model Prophet menggunakan MAE, RMSE, dan MAPE.
6. Sistem dapat menjalankan regresi linier berganda untuk lima komoditas.
7. Sistem dapat menyimpan hasil analisis dan dataset yang digunakan.
8. Sistem dapat menampilkan grafik dan hasil analisis.
9. Sistem dapat menampilkan riwayat analisis.
10. Seluruh fungsi utama telah melalui pengujian.

# 8. Catatan Risiko Implementasi

| Risiko | Dampak | Penanganan |
|---|---|---|
| Data tidak lengkap | Hasil analisis tidak valid | Validasi sebelum analisis |
| Periode data tidak cocok | Dataset tidak konsisten | Penyelarasan berdasarkan bulan |
| Perubahan harga Solar dalam satu bulan | Nilai bulanan ambigu | Tetapkan metode agregasi |
| Server tidak mendukung Python | Model tidak dapat dijalankan | Gunakan VPS atau hosting yang mendukung Python |
| Proses analisis gagal | Hasil tidak tersimpan | Logging dan status proses |
| Data sumber berubah | Hasil lama sulit direproduksi | Gunakan snapshot dataset |
| Data terlalu sedikit | Evaluasi model kurang kuat | Periksa kecukupan observasi sebelum pemodelan |

# 9. Kesimpulan

Pengembangan sistem dilakukan dengan memisahkan pengelolaan aplikasi dan proses komputasi analisis. PHP Native MVC digunakan untuk mengelola antarmuka dan data, sedangkan Python digunakan untuk menjalankan Prophet dan regresi linier berganda.

Implementasi harus dimulai dari database, autentikasi, dan pengelolaan data. Setelah data dapat divalidasi dan disusun dengan benar, proses pengembangan dilanjutkan ke layanan Python, implementasi model, penyimpanan hasil, visualisasi, pengujian, dan deployment.

Dokumen ini menjadi acuan implementasi, tetapi keputusan terkait satuan data, pengolahan harga Solar bulanan, periode prediksi, serta lingkungan deployment harus diselesaikan sebelum modul analisis difinalisasi.

