# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## Sistem Analisis dan Prediksi Harga Bahan Pokok Provinsi Aceh

**Nama Proyek:** Sistem Analisis dan Prediksi Harga Bahan Pokok  
**Jenis Produk:** Website berbasis web  
**Versi Dokumen:** 1.0  
**Status:** Draft  
**Metode Pengembangan:** Waterfall

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen Product Requirements Document (PRD) ini menjelaskan kebutuhan produk untuk pengembangan website analisis dan prediksi harga bahan pokok berdasarkan data inflasi Provinsi Aceh dan harga BBM jenis Solar.

Dokumen ini menjadi pedoman dalam proses perancangan antarmuka, pengembangan fitur, pengelolaan basis data, implementasi metode analisis, serta pengujian sistem.

## 1.2 Deskripsi Produk

Sistem merupakan aplikasi berbasis web yang digunakan untuk mengelola data harga bahan pokok, inflasi Provinsi Aceh, dan harga BBM jenis Solar.

Sistem menyediakan dua fungsi analisis utama:

1. **Prediksi menggunakan Prophet:** Menghasilkan perkiraan harga bahan pokok berdasarkan pola historis data harga.
2. **Analisis menggunakan Regresi Linier Berganda:** Menganalisis hubungan inflasi Provinsi Aceh dan harga BBM Solar terhadap harga masing-masing bahan pokok.

Hasil pengolahan ditampilkan melalui dashboard, tabel, grafik, serta riwayat analisis dan prediksi.

## 1.3 Tujuan Produk

- Mempermudah pengelolaan data historis harga bahan pokok.
- Menyediakan informasi inflasi dan harga Solar dalam satu sistem.
- Menghasilkan prediksi harga bahan pokok menggunakan Prophet.
- Menganalisis hubungan inflasi dan harga Solar terhadap harga bahan pokok menggunakan regresi linier berganda.
- Menampilkan hasil analisis dalam bentuk visualisasi yang mudah dipahami.
- Menyimpan hasil analisis dan prediksi sebagai dokumentasi penelitian.

## 1.4 Target Pengguna

Sistem memiliki satu jenis pengguna utama, yaitu **Administrator**.

Administrator merupakan pengguna yang memiliki akses untuk mengelola data, menjalankan proses analisis, menjalankan prediksi, dan melihat hasil pengolahan.

---

# 2. Ruang Lingkup Produk

## 2.1 Fitur yang Dikembangkan

| No. | Modul | Deskripsi |
|---|---|---|
| 1 | Autentikasi | Login dan logout administrator |
| 2 | Dashboard | Ringkasan data dan hasil pengolahan |
| 3 | Data Inflasi | Pengelolaan data inflasi Aceh |
| 4 | Data Solar | Pengelolaan data harga BBM Solar |
| 5 | Data Komoditas | Pengelolaan daftar bahan pokok |
| 6 | Data Harga | Pengelolaan harga historis bahan pokok |
| 7 | Analisis Regresi | Analisis hubungan variabel inflasi dan Solar terhadap harga komoditas |
| 8 | Prediksi Prophet | Prediksi harga bahan pokok berdasarkan data historis |
| 9 | Hasil Analisis | Menampilkan hasil regresi dan evaluasi model |
| 10 | Riwayat | Menyimpan dan menampilkan riwayat proses analisis dan prediksi |

## 2.2 Komoditas Penelitian

Sistem menyediakan lima komoditas utama:

1. Beras Super I.
2. Gula Pasir Lokal.
3. Minyak Goreng Kemasan Bermerk I.
4. Telur Ayam Ras Segar.
5. Bawang Merah Sedang.

Setiap komoditas dianalisis dan diprediksi secara terpisah.

## 2.3 Di Luar Ruang Lingkup

Fitur berikut tidak termasuk dalam pengembangan awal:

- Aplikasi Android atau iOS.
- Integrasi otomatis dengan API BPS, PIHPS, atau Pertamina.
- Prediksi menggunakan metode machine learning selain Prophet.
- Analisis menggunakan metode statistik selain regresi linier berganda.
- Sistem multi-role dengan hak akses bertingkat.
- Transaksi jual beli bahan pokok.

---

# 3. Kebutuhan Fungsional

Kebutuhan fungsional menjelaskan tindakan yang harus dapat dilakukan oleh sistem.

## 3.1 Modul Autentikasi

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-001 | Sistem menyediakan halaman login administrator. | Tinggi |
| FR-002 | Administrator dapat masuk menggunakan username dan password. | Tinggi |
| FR-003 | Sistem memvalidasi kredensial sebelum memberikan akses. | Tinggi |
| FR-004 | Sistem menolak login apabila kredensial tidak sesuai. | Tinggi |
| FR-005 | Administrator dapat melakukan logout. | Tinggi |
| FR-006 | Halaman internal hanya dapat diakses setelah login. | Tinggi |

**Kriteria penerimaan:**
- Login berhasil apabila username dan password valid.
- Login gagal apabila kredensial tidak sesuai.
- Pengguna yang belum login tidak dapat mengakses halaman internal.
- Logout mengakhiri sesi autentikasi.

## 3.2 Modul Dashboard

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-007 | Sistem menampilkan ringkasan jumlah komoditas. | Tinggi |
| FR-008 | Sistem menampilkan jumlah data historis yang tersimpan. | Tinggi |
| FR-009 | Sistem menampilkan informasi inflasi dan harga Solar terbaru yang tersedia. | Tinggi |
| FR-010 | Sistem menampilkan ringkasan hasil prediksi terakhir. | Tinggi |
| FR-011 | Sistem menampilkan grafik perkembangan harga bahan pokok. | Tinggi |
| FR-012 | Sistem menampilkan navigasi menuju modul utama. | Tinggi |

**Kriteria penerimaan:**
- Informasi dashboard berasal dari data yang tersimpan dalam database.
- Grafik dapat menampilkan perkembangan harga berdasarkan periode.
- Apabila belum terdapat data, sistem menampilkan kondisi data kosong, bukan angka yang dibuat-buat.

## 3.3 Modul Data Inflasi

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-013 | Administrator dapat melihat data inflasi Provinsi Aceh. | Tinggi |
| FR-014 | Administrator dapat menambahkan data inflasi. | Tinggi |
| FR-015 | Administrator dapat mengubah data inflasi. | Tinggi |
| FR-016 | Administrator dapat menghapus data inflasi. | Tinggi |
| FR-017 | Sistem memvalidasi periode dan nilai inflasi. | Tinggi |
| FR-018 | Sistem mencegah duplikasi periode data. | Tinggi |

Data minimal yang dikelola:

- Periode bulan dan tahun.
- Nilai inflasi.
- Satuan atau jenis pengukuran sesuai sumber data.

**Kriteria penerimaan:**
- Data dapat disimpan, diperbarui, ditampilkan, dan dihapus.
- Periode yang sama tidak boleh tercatat lebih dari sekali.
- Nilai yang tidak valid ditolak oleh sistem.

## 3.4 Modul Data Harga Solar

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-019 | Administrator dapat melihat data harga Solar. | Tinggi |
| FR-020 | Administrator dapat menambahkan data harga Solar. | Tinggi |
| FR-021 | Administrator dapat mengubah data harga Solar. | Tinggi |
| FR-022 | Administrator dapat menghapus data harga Solar. | Tinggi |
| FR-023 | Sistem memvalidasi periode dan nilai harga Solar. | Tinggi |
| FR-024 | Sistem mencegah duplikasi periode data. | Tinggi |

Data minimal yang dikelola:

- Periode bulan dan tahun.
- Jenis BBM.
- Harga Solar.
- Satuan harga.

**Kriteria penerimaan:**
- Data harga Solar dapat dikelola melalui halaman administrasi.
- Nilai harga harus berupa angka yang valid.
- Data harus memiliki periode yang jelas.

## 3.5 Modul Data Komoditas

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-025 | Administrator dapat melihat daftar komoditas. | Tinggi |
| FR-026 | Administrator dapat menambahkan komoditas. | Sedang |
| FR-027 | Administrator dapat mengubah informasi komoditas. | Sedang |
| FR-028 | Administrator dapat menghapus komoditas apabila tidak digunakan dalam data terkait. | Sedang |

Informasi komoditas meliputi:

- Nama komoditas.
- Satuan pengukuran.
- Keterangan komoditas.

Data awal sistem berisi lima komoditas penelitian yang telah ditentukan.

## 3.6 Modul Data Harga Bahan Pokok

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-029 | Administrator dapat melihat data historis harga komoditas. | Tinggi |
| FR-030 | Administrator dapat menambahkan data harga. | Tinggi |
| FR-031 | Administrator dapat mengubah data harga. | Tinggi |
| FR-032 | Administrator dapat menghapus data harga. | Tinggi |
| FR-033 | Administrator dapat memfilter data berdasarkan komoditas dan periode. | Tinggi |
| FR-034 | Sistem memvalidasi nilai harga dan periode data. | Tinggi |
| FR-035 | Sistem mencegah duplikasi data pada komoditas dan periode yang sama. | Tinggi |

**Kriteria penerimaan:**
- Data harga dapat dikelola berdasarkan masing-masing komoditas.
- Data harus memiliki periode dan nilai harga.
- Sistem tidak menerima nilai harga yang tidak valid.
- Administrator dapat melihat data berdasarkan rentang waktu tertentu.

## 3.7 Modul Analisis Regresi Linier Berganda

Modul ini digunakan untuk menganalisis hubungan antara inflasi Provinsi Aceh dan harga Solar terhadap harga masing-masing komoditas.

Variabel penelitian:

| Variabel | Keterangan |
|---|---|
| X1 | Inflasi Provinsi Aceh |
| X2 | Harga BBM jenis Solar |
| Y | Harga bahan pokok |

Model regresi:

\[
Y = a + b_1X_1 + b_2X_2 + e
\]

Keterangan:

- Y = Harga bahan pokok.
- a = Konstanta.
- b1 = Koefisien regresi inflasi.
- b2 = Koefisien regresi harga Solar.
- X1 = Inflasi Provinsi Aceh.
- X2 = Harga Solar.
- e = Error.

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-036 | Administrator dapat memilih komoditas yang akan dianalisis. | Tinggi |
| FR-037 | Sistem mengambil data inflasi, Solar, dan harga komoditas berdasarkan periode yang sesuai. | Tinggi |
| FR-038 | Sistem memeriksa kelengkapan data sebelum analisis. | Tinggi |
| FR-039 | Sistem menjalankan regresi linier berganda. | Tinggi |
| FR-040 | Sistem menampilkan persamaan regresi. | Tinggi |
| FR-041 | Sistem menampilkan nilai koefisien regresi. | Tinggi |
| FR-042 | Sistem menampilkan hasil uji t dan uji F. | Tinggi |
| FR-043 | Sistem menampilkan nilai koefisien determinasi (R²). | Tinggi |
| FR-044 | Sistem menampilkan hasil pengujian asumsi klasik yang diterapkan dalam penelitian. | Tinggi |
| FR-045 | Sistem menyimpan hasil analisis. | Tinggi |

**Kriteria penerimaan:**
- Analisis hanya dapat dijalankan apabila data yang dibutuhkan tersedia dan memenuhi ketentuan pengolahan.
- Data X1, X2, dan Y harus dipasangkan berdasarkan periode yang sama.
- Hasil analisis menampilkan koefisien, persamaan regresi, dan hasil pengujian statistik.
- Sistem menampilkan pesan apabila data tidak mencukupi.

## 3.8 Modul Prediksi Prophet

Modul ini digunakan untuk memperkirakan harga bahan pokok berdasarkan data historis masing-masing komoditas.

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-046 | Administrator dapat memilih komoditas yang akan diprediksi. | Tinggi |
| FR-047 | Administrator dapat menentukan rentang periode prediksi. | Tinggi |
| FR-048 | Sistem memeriksa kelengkapan data historis. | Tinggi |
| FR-049 | Sistem menjalankan proses prediksi menggunakan Prophet. | Tinggi |
| FR-050 | Sistem menampilkan hasil prediksi dalam bentuk tabel. | Tinggi |
| FR-051 | Sistem menampilkan grafik data aktual dan hasil prediksi. | Tinggi |
| FR-052 | Sistem menampilkan komponen tren dan musiman apabila tersedia dari hasil model. | Sedang |
| FR-053 | Sistem menghitung nilai MAE, RMSE, dan MAPE berdasarkan skema evaluasi yang ditetapkan. | Tinggi |
| FR-054 | Sistem menyimpan hasil prediksi dan evaluasi model. | Tinggi |

**Kriteria penerimaan:**
- Prediksi dilakukan berdasarkan data historis harga komoditas yang dipilih.
- Hasil prediksi menampilkan periode dan estimasi harga.
- Grafik membedakan data aktual dan data prediksi.
- Nilai evaluasi ditampilkan berdasarkan data pengujian, bukan data pelatihan.
- Sistem memberikan informasi apabila data historis tidak mencukupi.

## 3.9 Modul Riwayat Analisis dan Prediksi

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-055 | Sistem menyimpan riwayat analisis regresi. | Tinggi |
| FR-056 | Sistem menyimpan riwayat prediksi Prophet. | Tinggi |
| FR-057 | Administrator dapat melihat detail hasil sebelumnya. | Tinggi |
| FR-058 | Administrator dapat memfilter riwayat berdasarkan komoditas dan periode proses. | Sedang |
| FR-059 | Sistem mencatat waktu pelaksanaan analisis dan prediksi. | Tinggi |

Riwayat harus menyimpan informasi yang cukup untuk mengidentifikasi hasil pengolahan, termasuk komoditas, waktu proses, metode, dan referensi data yang digunakan.

---

# 4. Kebutuhan Non-Fungsional

## 4.1 Keamanan

- Password disimpan menggunakan algoritma hashing yang aman.
- Sistem menerapkan autentikasi pada halaman internal.
- Validasi dilakukan pada sisi server.
- Query database menggunakan prepared statement.
- Sistem melindungi proses input dari SQL Injection dan Cross-Site Scripting.
- Session administrator dikelola dengan aman.

## 4.2 Performa

- Halaman utama harus dapat dimuat secara wajar pada koneksi internet normal.
- Sistem menampilkan indikator proses ketika analisis atau prediksi sedang berjalan.
- Proses pengolahan data tidak boleh menyebabkan hasil yang tidak konsisten.
- Proses model yang memerlukan waktu lama harus ditangani secara terpisah dari permintaan halaman biasa apabila diperlukan.

## 4.3 Usability

- Antarmuka mudah dipahami oleh administrator.
- Navigasi memiliki struktur yang konsisten.
- Form input memiliki label dan validasi yang jelas.
- Informasi kesalahan disampaikan dengan bahasa yang mudah dipahami.
- Grafik dan tabel dapat dibaca tanpa pengetahuan teknis pemrograman.

## 4.4 Kompatibilitas

Website harus dapat digunakan melalui browser modern seperti:

- Google Chrome.
- Mozilla Firefox.
- Microsoft Edge.

Tampilan harus responsif pada desktop, tablet, dan perangkat seluler.

## 4.5 Maintainability

- Struktur kode dipisahkan berdasarkan tanggung jawabnya.
- Proses pengolahan data dan model statistik dipisahkan dari tampilan antarmuka.
- Konfigurasi database tidak ditulis langsung pada file yang dapat diakses publik.
- Dokumentasi teknis disediakan untuk mempermudah pemeliharaan.

---

# 5. Alur Penggunaan Sistem

## 5.1 Alur Umum

```mermaid
flowchart TD
    A([Mulai]) --> B[Halaman Login]
    B --> C{Login Valid?}
    C -- Tidak --> B
    C -- Ya --> D[Dashboard]
    D --> E{Pilih Menu}
    
    E --> F[Kelola Data]
    E --> G[Analisis Regresi]
    E --> H[Prediksi Prophet]
    E --> I[Riwayat Hasil]

    F --> J[Validasi dan Simpan Data]
    J --> D

    G --> K[Proses Regresi]
    K --> L[Tampilkan Hasil Analisis]
    L --> M[Simpan Riwayat]
    M --> D

    H --> N[Proses Prophet]
    N --> O[Tampilkan Hasil Prediksi]
    O --> P[Simpan Riwayat]
    P --> D

    I --> D
    D --> Q[Logout]
    Q --> R([Selesai])
```

## 5.2 Alur Analisis Regresi

1. Administrator membuka menu analisis regresi.
2. Administrator memilih komoditas.
3. Sistem mengambil data inflasi, Solar, dan harga komoditas.
4. Sistem melakukan pemeriksaan kelengkapan data.
5. Sistem menjalankan proses regresi linier berganda.
6. Sistem menghitung hasil pengujian statistik.
7. Sistem menampilkan hasil analisis.
8. Hasil disimpan ke dalam riwayat.

## 5.3 Alur Prediksi Prophet

1. Administrator membuka menu prediksi.
2. Administrator memilih komoditas.
3. Administrator menentukan periode prediksi.
4. Sistem mengambil data historis harga.
5. Sistem melakukan pemeriksaan data.
6. Sistem menjalankan model Prophet.
7. Sistem menghasilkan prediksi harga.
8. Sistem menghitung evaluasi model.
9. Sistem menampilkan grafik dan tabel hasil prediksi.
10. Hasil disimpan ke dalam riwayat.

---

# 6. Kebutuhan Antarmuka

## 6.1 Halaman Login

Komponen:

- Logo atau identitas sistem.
- Input username.
- Input password.
- Tombol login.
- Informasi kesalahan autentikasi.

## 6.2 Halaman Dashboard

Komponen:

- Sidebar navigasi.
- Topbar.
- Ringkasan jumlah komoditas.
- Ringkasan jumlah data.
- Informasi inflasi dan Solar terbaru.
- Grafik perkembangan harga bahan pokok.
- Ringkasan hasil prediksi terakhir.

## 6.3 Halaman Data

Komponen:

- Judul halaman.
- Tombol tambah data.
- Kolom pencarian.
- Filter periode.
- Tabel data.
- Tombol edit dan hapus.
- Form tambah dan edit data.

## 6.4 Halaman Analisis Regresi

Komponen:

- Pemilihan komoditas.
- Informasi jumlah data yang digunakan.
- Tombol proses analisis.
- Persamaan regresi.
- Tabel koefisien regresi.
- Hasil uji t dan uji F.
- Nilai R².
- Hasil pengujian asumsi klasik.
- Informasi waktu pelaksanaan analisis.

## 6.5 Halaman Prediksi Prophet

Komponen:

- Pemilihan komoditas.
- Pengaturan periode prediksi.
- Tombol proses prediksi.
- Grafik aktual dan prediksi.
- Tabel hasil prediksi.
- Nilai MAE.
- Nilai RMSE.
- Nilai MAPE.
- Informasi waktu pelaksanaan prediksi.

## 6.6 Halaman Riwayat

Komponen:

- Daftar riwayat analisis dan prediksi.
- Filter metode.
- Filter komoditas.
- Informasi waktu proses.
- Tombol melihat detail hasil.

---

# 7. Aturan dan Validasi Sistem

1. Setiap data harus memiliki periode yang jelas.
2. Data dalam satu variabel tidak boleh memiliki periode duplikat.
3. Data yang digunakan dalam analisis harus memiliki pasangan periode yang sesuai.
4. Data kosong tidak boleh otomatis dianggap sebagai nilai nol.
5. Sistem harus memberikan informasi apabila terdapat periode yang tidak memiliki data.
6. Prediksi hanya dapat dilakukan apabila data historis memenuhi persyaratan model dan skema evaluasi.
7. Hasil prediksi harus dibedakan dari data aktual.
8. Hasil analisis dan prediksi harus memiliki informasi waktu proses.
9. Hasil pengolahan sebelumnya tidak boleh berubah hanya karena data sumber diperbarui.
10. Perubahan data harus dapat ditelusuri melalui referensi dataset atau versi data yang digunakan.

---

# 8. Kebutuhan Teknologi

| Komponen | Teknologi |
|---|---|
| Backend Web | PHP Native dengan pola MVC |
| Database | MySQL |
| Pengolahan Data | Python |
| Prediksi | Prophet |
| Analisis Regresi | Python dan pustaka statistik |
| Frontend | HTML5, CSS3, JavaScript |
| CSS Framework | Bootstrap 5 |
| Grafik | Chart.js |
| Ikon | Lucide Icons |
| Visualisasi Notifikasi | SweetAlert2 |

**Catatan arsitektur:** PHP bertanggung jawab atas antarmuka, autentikasi, pengelolaan data, dan komunikasi dengan proses pengolahan. Python menjalankan proses Prophet dan regresi. Keduanya harus berkomunikasi melalui mekanisme yang dirancang dalam dokumen arsitektur teknis.

Lingkungan deployment wajib mendukung eksekusi Python dan dependensi model. Dukungan ini harus dipastikan sebelum menentukan layanan hosting.

---

# 9. Kriteria Keberhasilan Produk

Produk dinyatakan memenuhi kebutuhan awal apabila:

1. Administrator dapat login dan logout.
2. Administrator dapat mengelola data inflasi.
3. Administrator dapat mengelola data harga Solar.
4. Administrator dapat mengelola data harga lima komoditas.
5. Sistem dapat menjalankan analisis regresi linier berganda.
6. Sistem dapat menampilkan hasil pengujian statistik regresi.
7. Sistem dapat menjalankan prediksi Prophet.
8. Sistem dapat menampilkan hasil prediksi dan evaluasi model.
9. Sistem dapat menyimpan dan menampilkan riwayat pengolahan.
10. Sistem dapat digunakan melalui browser modern dan memiliki tampilan responsif.

---

# 10. Asumsi dan Batasan

1. Data penelitian diperoleh dari sumber yang telah ditentukan dalam penelitian.
2. Penginputan dan pembaruan data dilakukan oleh administrator.
3. Sistem tidak menjamin kebenaran data sumber apabila data yang dimasukkan tidak sesuai dengan sumber aslinya.
4. Setiap komoditas diproses secara terpisah.
5. Prophet digunakan untuk memprediksi harga berdasarkan data historis.
6. Regresi linier berganda digunakan untuk menganalisis hubungan inflasi dan harga Solar terhadap harga komoditas.
7. Hasil analisis regresi tidak secara otomatis membuktikan hubungan sebab-akibat.
8. Hasil prediksi merupakan estimasi model, bukan kepastian harga aktual pada masa mendatang.

---

# 11. Hal yang Perlu Dikonfirmasi

Sebelum PRD ditetapkan sebagai dokumen final, beberapa keputusan berikut harus dikonfirmasi:

| No. | Hal yang Dikonfirmasi | Rekomendasi |
|---|---|---|
| 1 | Input data | Mendukung input manual dan impor Excel/CSV |
| 2 | Periode prediksi | Dapat ditentukan administrator |
| 3 | Penyimpanan hasil | Menyimpan hasil dan referensi dataset yang digunakan |
| 4 | Pengujian regresi | Menyesuaikan jenis uji asumsi klasik dengan metodologi penelitian |
| 5 | Deployment | Menggunakan server yang mendukung PHP, MySQL, dan Python |

---

# 12. Persetujuan Dokumen

| Peran | Nama | Status |
|---|---|---|
| Penyusun | Peneliti | Menunggu persetujuan |
| Pembimbing | Dosen Pembimbing | Menunggu persetujuan |

**Status akhir:** Draft PRD. Dokumen ini perlu ditinjau sebelum digunakan sebagai dasar penyusunan arsitektur teknis dan desain database.

