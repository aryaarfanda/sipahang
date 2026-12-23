# BUSINESS REQUIREMENTS DOCUMENT (BRD)

## Sistem Analisis dan Prediksi Harga Bahan Pokok Berbasis Web

**Nama Proyek:** Sistem Analisis dan Prediksi Harga Bahan Pokok

**Versi Dokumen:** 1.0

**Status:** Draft

**Jenis Proyek:** Pengembangan Sistem Informasi Berbasis Web

**Metode Pengembangan:** Waterfall

---

# 1. INTRODUCTION

## 1.1 Project Overview

Sistem Analisis dan Prediksi Harga Bahan Pokok merupakan aplikasi berbasis web yang dikembangkan untuk mendukung proses pengelolaan data, analisis hubungan inflasi dan harga BBM terhadap harga bahan pokok, serta prediksi harga bahan pokok berdasarkan data historis.

Sistem ini menggunakan dua metode utama, yaitu Regresi Linier Berganda dan Prophet.

Regresi Linier Berganda digunakan untuk menganalisis hubungan antara tingkat inflasi Provinsi Aceh dan harga BBM jenis Solar terhadap harga masing-masing komoditas kebutuhan pokok.

Sementara itu, metode Prophet digunakan untuk menghasilkan prediksi harga bahan pokok berdasarkan pola data historis bulanan.

Sistem menyediakan dashboard administrator sebagai pusat pengelolaan data, pelaksanaan analisis, pemrosesan prediksi, serta penyajian hasil dalam bentuk tabel dan grafik.

## 1.2 Background

Perubahan harga kebutuhan pokok merupakan salah satu aspek ekonomi yang perlu diperhatikan karena berkaitan dengan kondisi ekonomi masyarakat.

Inflasi dan perubahan harga bahan bakar minyak dapat menjadi variabel yang berkaitan dengan pergerakan harga komoditas kebutuhan pokok.

Namun, pengolahan data historis, analisis hubungan antarvariabel, dan proses prediksi membutuhkan tahapan pengolahan yang terstruktur.

Oleh karena itu, diperlukan sistem berbasis web yang mampu mengintegrasikan pengelolaan data, analisis statistik, dan prediksi harga dalam satu aplikasi.

Sistem ini dikembangkan sebagai implementasi penelitian untuk membantu proses pengolahan data dan penyajian informasi secara lebih terorganisasi.

## 1.3 Project Objectives

Tujuan pengembangan sistem adalah:

1. Menyediakan media pengelolaan data inflasi Provinsi Aceh.
2. Menyediakan media pengelolaan data harga BBM jenis Solar.
3. Menyediakan media pengelolaan data lima komoditas kebutuhan pokok.
4. Mengimplementasikan analisis Regresi Linier Berganda untuk mengetahui hubungan inflasi dan harga Solar terhadap harga komoditas.
5. Mengimplementasikan metode Prophet untuk memprediksi harga komoditas berdasarkan data historis.
6. Menyediakan informasi hasil pengujian statistik regresi.
7. Menyediakan informasi evaluasi hasil prediksi menggunakan MAE, RMSE, dan MAPE.
8. Menampilkan informasi hasil pengolahan data melalui dashboard interaktif.

## 1.4 Business Context

Sistem dikembangkan dalam konteks penelitian analisis dan prediksi harga kebutuhan pokok di Provinsi Aceh.

Terdapat tiga kelompok data utama:

- Data inflasi Provinsi Aceh.
- Data harga BBM jenis Solar.
- Data harga komoditas kebutuhan pokok.

Ketiga kelompok data tersebut dikelola melalui sistem berbasis web.

Data inflasi dan harga Solar digunakan sebagai variabel independen dalam analisis regresi, sedangkan harga masing-masing komoditas menjadi variabel dependen.

Data historis harga komoditas digunakan sebagai masukan model Prophet untuk menghasilkan prediksi harga.

## 1.5 Project Scope

Sistem mencakup pengelolaan dataset, analisis statistik, prediksi harga, evaluasi model, dan penyajian hasil penelitian.

Pengembangan difokuskan pada penggunaan internal oleh administrator.

---

# 2. PROBLEM STATEMENT

Permasalahan yang menjadi dasar pengembangan sistem meliputi:

1. Data inflasi, harga Solar, dan harga bahan pokok berasal dari sumber yang berbeda sehingga membutuhkan pengelolaan data yang terstruktur.
2. Pengolahan data historis memerlukan proses penyesuaian periode agar dapat digunakan dalam analisis.
3. Analisis hubungan antara inflasi, harga Solar, dan harga bahan pokok membutuhkan proses perhitungan statistik.
4. Prediksi harga berdasarkan data historis membutuhkan pemodelan dan evaluasi yang sistematis.
5. Hasil analisis dan prediksi perlu disajikan dalam bentuk yang mudah dibaca dan dipahami.
6. Hasil pengolahan perlu disimpan agar dapat diperiksa kembali.

Sistem dikembangkan untuk mengintegrasikan proses tersebut ke dalam satu aplikasi berbasis web.

---

# 3. BUSINESS OBJECTIVES

| ID | Tujuan Bisnis | Indikator Keberhasilan |
|---|---|---|
| BO-01 | Pengelolaan data terpusat | Data dapat dikelola melalui sistem |
| BO-02 | Analisis hubungan antarvariabel | Hasil regresi dapat dihasilkan dan ditampilkan |
| BO-03 | Prediksi harga komoditas | Sistem dapat menghasilkan prediksi menggunakan Prophet |
| BO-04 | Evaluasi hasil prediksi | MAE, RMSE, dan MAPE dapat dihitung |
| BO-05 | Penyajian informasi | Hasil dapat dilihat melalui grafik dan tabel |
| BO-06 | Penyimpanan hasil | Riwayat analisis dan prediksi dapat diakses kembali |

---

# 4. STAKEHOLDER IDENTIFICATION

## 4.1 Stakeholder

| Stakeholder | Peran | Tanggung Jawab |
|---|---|---|
| Peneliti | Pemilik kebutuhan penelitian | Menentukan kebutuhan penelitian dan mengevaluasi hasil sistem |
| Administrator | Pengguna utama sistem | Mengelola data, menjalankan analisis, dan melakukan prediksi |
| Pengembang | Pihak implementasi sistem | Membangun, menguji, dan memelihara aplikasi |
| Dosen Pembimbing | Pihak evaluasi akademik | Memberikan arahan dan evaluasi terhadap kesesuaian penelitian |

## 4.2 Primary User

**Administrator**

Administrator merupakan aktor utama yang memiliki hak akses terhadap seluruh fitur sistem.

Administrator bertanggung jawab atas:
- Autentikasi.
- Pengelolaan dataset.
- Pengelolaan komoditas.
- Pelaksanaan analisis regresi.
- Pelaksanaan prediksi Prophet.
- Melihat hasil analisis.
- Melihat hasil prediksi.
- Mengakses riwayat pengolahan data.

Sistem tidak memerlukan pembagian role pengguna tambahan berdasarkan ruang lingkup proposal.

---

# 5. BUSINESS REQUIREMENTS

## 5.1 Authentication Management

Sistem harus menyediakan mekanisme autentikasi untuk membatasi akses ke halaman administrator.

Kebutuhan:
- Administrator dapat login menggunakan akun terdaftar.
- Sistem melakukan validasi kredensial.
- Sistem menolak akses apabila kredensial tidak valid.
- Administrator dapat logout.
- Halaman internal hanya dapat diakses melalui sesi autentikasi yang valid.

## 5.2 Data Inflation Management

Sistem harus menyediakan pengelolaan data inflasi bulanan Provinsi Aceh.

Kebutuhan:
- Menambahkan data inflasi.
- Melihat data inflasi.
- Mengubah data inflasi.
- Menghapus data inflasi.
- Melakukan pencarian dan filter periode.
- Mencegah data ganda pada periode yang sama.

## 5.3 Solar Price Management

Sistem harus menyediakan pengelolaan data harga BBM jenis Solar.

Kebutuhan:
- Menambahkan data harga Solar.
- Melihat data harga Solar.
- Mengubah data harga Solar.
- Menghapus data harga Solar.
- Melakukan pencarian dan filter periode.
- Memvalidasi nilai harga.

## 5.4 Commodity Management

Sistem harus menyediakan pengelolaan informasi komoditas yang menjadi objek penelitian.

Lima komoditas yang digunakan:

1. Beras Super I.
2. Gula Pasir Lokal.
3. Minyak Goreng Kemasan Bermerk I.
4. Telur Ayam Ras Segar.
5. Bawang Merah Sedang.

Sistem harus mampu membedakan data harga berdasarkan masing-masing komoditas.

## 5.5 Commodity Price Management

Sistem harus menyediakan pengelolaan data harga historis setiap komoditas.

Kebutuhan:
- Menambahkan data harga.
- Melihat data harga.
- Mengubah data harga.
- Menghapus data harga.
- Melakukan filter berdasarkan komoditas.
- Melakukan filter berdasarkan periode.
- Mencegah data ganda untuk komoditas dan periode yang sama.

## 5.6 Multiple Linear Regression Analysis

Sistem harus menyediakan proses analisis Regresi Linier Berganda.

Variabel penelitian:

- X1: Inflasi Provinsi Aceh.
- X2: Harga BBM jenis Solar.
- Y: Harga komoditas kebutuhan pokok.

Setiap komoditas dianalisis menggunakan model regresi secara terpisah.

Sistem harus menghasilkan:

- Konstanta regresi.
- Koefisien X1.
- Koefisien X2.
- Persamaan regresi.
- Pengujian asumsi klasik.
- Uji t.
- Uji F.
- Koefisien determinasi (R²).
- Interpretasi hasil analisis.

Hasil analisis harus disimpan agar dapat diperiksa kembali.

## 5.7 Prophet Forecasting

Sistem harus menyediakan proses prediksi harga menggunakan metode Prophet.

Kebutuhan:

- Administrator memilih komoditas.
- Administrator menentukan jumlah bulan prediksi.
- Sistem mengambil data historis.
- Sistem menjalankan model Prophet.
- Sistem menghasilkan nilai prediksi.
- Sistem menampilkan grafik aktual dan prediksi.
- Sistem menampilkan tabel hasil prediksi.
- Sistem menghitung evaluasi model.
- Sistem menyimpan hasil prediksi.

Metrik evaluasi:

- Mean Absolute Error (MAE).
- Root Mean Square Error (RMSE).
- Mean Absolute Percentage Error (MAPE).

## 5.8 Dashboard Information

Sistem harus menyediakan dashboard sebagai halaman utama administrator.

Informasi yang ditampilkan:

- Jumlah komoditas penelitian.
- Jumlah data historis.
- Informasi inflasi terbaru.
- Informasi harga Solar terbaru.
- Ringkasan harga komoditas.
- Grafik perkembangan harga.
- Ringkasan prediksi terakhir.
- Ringkasan aktivitas analisis.

Seluruh informasi harus diambil dari data aktual yang tersimpan di database.

## 5.9 Analysis and Prediction History

Sistem harus menyediakan penyimpanan hasil pengolahan.

Administrator dapat:
- Melihat riwayat analisis regresi.
- Melihat riwayat prediksi Prophet.
- Memilih hasil berdasarkan komoditas.
- Melihat detail hasil pengolahan.
- Melihat waktu pelaksanaan proses.

---

# 6. BUSINESS PROCESS

## 6.1 General Business Process

Proses bisnis sistem dimulai ketika administrator melakukan login.

Setelah berhasil masuk, administrator dapat mengakses dashboard dan mengelola dataset penelitian.

Data yang telah tersedia digunakan sebagai masukan untuk proses analisis regresi dan prediksi Prophet.

Hasil pengolahan disimpan dan dapat diakses kembali melalui halaman riwayat.

## 6.2 Business Process Flow

```mermaid
flowchart TD
    A([Mulai]) --> B[Administrator Login]
    B --> C{Login Valid?}

    C -->|Tidak| D[Tampilkan Pesan Kesalahan]
    D --> B

    C -->|Ya| E[Dashboard]

    E --> F[Kelola Data Penelitian]

    F --> G[Data Inflasi]
    F --> H[Data Harga Solar]
    F --> I[Data Harga Komoditas]

    G --> J[Validasi dan Penyimpanan Data]
    H --> J
    I --> J

    J --> K{Pilih Proses}

    K -->|Analisis| L[Regresi Linier Berganda]
    K -->|Prediksi| M[Model Prophet]

    L --> N[Hasil Analisis Statistik]
    M --> O[Hasil Prediksi dan Evaluasi]

    N --> P[Simpan Hasil]
    O --> P

    P --> Q[Tampilkan Hasil dan Riwayat]
    Q --> R{Selesai?}

    R -->|Tidak| E
    R -->|Ya| S[Logout]
    S --> T([Selesai])
```

## 6.3 Regression Business Process

1. Administrator membuka halaman analisis regresi.
2. Administrator memilih komoditas.
3. Sistem mengambil data inflasi, harga Solar, dan harga komoditas berdasarkan periode yang sesuai.
4. Sistem memeriksa kelengkapan data.
5. Sistem menjalankan Regresi Linier Berganda.
6. Sistem melakukan pengujian statistik.
7. Sistem menampilkan persamaan dan hasil pengujian.
8. Hasil analisis disimpan ke database.

## 6.4 Prophet Business Process

1. Administrator membuka halaman prediksi.
2. Administrator memilih komoditas.
3. Administrator menentukan jumlah periode prediksi.
4. Sistem mengambil data historis harga komoditas.
5. Sistem melakukan preprocessing data.
6. Sistem menjalankan model Prophet.
7. Sistem menghasilkan nilai prediksi.
8. Sistem menghitung evaluasi model berdasarkan data pengujian.
9. Sistem menampilkan hasil prediksi dalam bentuk tabel dan grafik.
10. Hasil prediksi disimpan ke database.

---

# 7. BUSINESS RULES

Aturan bisnis yang harus diterapkan:

| ID | Business Rule | Keterangan |
|---|---|---|
| BR-01 | Authentication Required | Administrator harus login sebelum mengakses fitur internal |
| BR-02 | Unique Inflation Period | Satu periode hanya memiliki satu data inflasi |
| BR-03 | Unique Solar Period | Satu periode hanya memiliki satu data harga Solar |
| BR-04 | Unique Commodity Period | Satu komoditas hanya memiliki satu data harga pada periode yang sama |
| BR-05 | Valid Numeric Data | Data numerik harus memenuhi validasi |
| BR-06 | Valid Period | Data harus memiliki periode yang valid |
| BR-07 | Regression Data Requirement | Analisis regresi hanya dilakukan jika data yang diperlukan tersedia dan memenuhi persyaratan |
| BR-08 | Prophet Data Requirement | Prediksi hanya dilakukan jika data historis mencukupi |
| BR-09 | Analysis Result Storage | Hasil analisis harus disimpan |
| BR-10 | Prediction Result Storage | Hasil prediksi harus disimpan |
| BR-11 | Historical Data Integrity | Perubahan dataset harus memperhatikan konsistensi data penelitian |
| BR-12 | Research Method Consistency | Sistem harus menjalankan metode sesuai rancangan penelitian |

---

# 8. PROJECT SCOPE

## 8.1 In Scope

Fitur yang termasuk dalam ruang lingkup proyek:

1. Autentikasi administrator.
2. Dashboard.
3. Pengelolaan data inflasi.
4. Pengelolaan data harga Solar.
5. Pengelolaan data komoditas.
6. Pengelolaan data harga bahan pokok.
7. Analisis Regresi Linier Berganda.
8. Pengujian statistik regresi.
9. Prediksi menggunakan Prophet.
10. Evaluasi hasil prediksi.
11. Visualisasi grafik.
12. Penyimpanan riwayat analisis.
13. Penyimpanan riwayat prediksi.
14. Logout.

## 8.2 Out of Scope

Fitur berikut tidak termasuk dalam pengembangan awal:

1. Aplikasi Android atau iOS.
2. Marketplace bahan pokok.
3. Transaksi jual beli.
4. Integrasi pembayaran.
5. Prediksi harga secara real-time.
6. Integrasi otomatis dengan API eksternal yang belum ditentukan.
7. Sistem multi-role dengan hak akses kompleks.
8. Sistem notifikasi harga melalui WhatsApp atau SMS.
9. Prediksi harga berdasarkan variabel tambahan di luar rancangan penelitian.
10. Sistem rekomendasi pembelian bahan pokok.

---

# 9. DATA REQUIREMENTS

## 9.1 Data Sources

| Data | Sumber | Keterangan |
|---|---|---|
| Inflasi | BPS | Inflasi bulanan Provinsi Aceh |
| Harga Solar | Pertamina | Harga BBM jenis Solar |
| Harga Komoditas | PIHPS Nasional | Harga lima komoditas penelitian |

## 9.2 Research Commodities

| No | Nama Komoditas |
|---|---|
| 1 | Beras Super I |
| 2 | Gula Pasir Lokal |
| 3 | Minyak Goreng Kemasan Bermerk I |
| 4 | Telur Ayam Ras Segar |
| 5 | Bawang Merah Sedang |

## 9.3 Data Period

Data penelitian menggunakan periode bulanan mulai Januari 2020 hingga periode terbaru yang tersedia sesuai batas waktu penelitian.

Seluruh dataset harus memiliki format periode yang konsisten agar dapat digunakan dalam proses analisis.

## 9.4 Data Processing Requirements

Sebelum digunakan dalam pemodelan, data harus melalui proses:

- Pemeriksaan kelengkapan data.
- Pemeriksaan data duplikat.
- Penyesuaian format tanggal.
- Penyesuaian periode data.
- Pemeriksaan nilai kosong.
- Pemeriksaan kesesuaian satuan.
- Penyiapan dataset untuk masing-masing metode.

Penanganan data yang hilang harus didokumentasikan dan tidak boleh dilakukan dengan mengubah nilai secara sembarangan.

---

# 10. SUCCESS CRITERIA

Sistem dinyatakan memenuhi kebutuhan bisnis apabila:

| ID | Kriteria | Target |
|---|---|---|
| SC-01 | Autentikasi | Administrator dapat login dan logout |
| SC-02 | Pengelolaan data | Seluruh dataset dapat dikelola |
| SC-03 | Validasi data | Data tidak valid dan duplikat dapat ditolak |
| SC-04 | Analisis regresi | Sistem dapat menghasilkan hasil analisis regresi |
| SC-05 | Pengujian statistik | Sistem dapat menampilkan hasil pengujian statistik |
| SC-06 | Prediksi Prophet | Sistem dapat menghasilkan prediksi harga |
| SC-07 | Evaluasi prediksi | Sistem dapat menghitung MAE, RMSE, dan MAPE |
| SC-08 | Visualisasi | Hasil dapat ditampilkan melalui grafik dan tabel |
| SC-09 | Riwayat | Hasil analisis dan prediksi dapat diakses kembali |
| SC-10 | Pengujian sistem | Fitur utama lulus pengujian Black-Box sesuai skenario yang ditetapkan |

---

# 11. CONSTRAINTS AND ASSUMPTIONS

## 11.1 Constraints

1. Sistem dikembangkan sebagai aplikasi berbasis web.
2. Pengguna utama sistem adalah administrator.
3. Metode analisis yang digunakan adalah Regresi Linier Berganda.
4. Metode prediksi yang digunakan adalah Prophet.
5. Data penelitian menggunakan periode bulanan.
6. Sistem bergantung pada ketersediaan data historis.
7. Pemrosesan model dilakukan menggunakan Python.
8. Database menggunakan MySQL.
9. Pengembangan sistem mengikuti metode Waterfall.
10. Pengujian fungsional menggunakan Black-Box Testing.

## 11.2 Assumptions

1. Data yang diperoleh dari sumber penelitian telah diperiksa sebelum dimasukkan ke sistem.
2. Administrator memiliki pemahaman dasar dalam mengoperasikan aplikasi.
3. Administrator memiliki akun yang telah terdaftar.
4. Server mendukung PHP dan MySQL.
5. Lingkungan eksekusi Python tersedia untuk menjalankan model.
6. Data inflasi, Solar, dan harga komoditas memiliki periode yang dapat disesuaikan.
7. Hasil analisis bergantung pada kualitas dan kelengkapan data masukan.

---

# 12. PROJECT RISKS

| ID | Risiko | Dampak | Mitigasi |
|---|---|---|---|
| R-01 | Data historis tidak lengkap | Hasil analisis terganggu | Pemeriksaan dan dokumentasi data |
| R-02 | Periode dataset tidak sesuai | Kesalahan penggabungan data | Validasi periode |
| R-03 | Data duplikat | Perhitungan tidak akurat | Unique constraint |
| R-04 | Proses Python gagal | Analisis dan prediksi tidak berjalan | Error handling dan logging |
| R-05 | Data tidak mencukupi | Model tidak dapat dijalankan | Validasi minimum data |
| R-06 | Perbedaan lingkungan hosting | Sistem tidak dapat menjalankan Python | Pengujian lingkungan deployment sejak awal |
| R-07 | Interpretasi statistik keliru | Kesimpulan penelitian tidak tepat | Validasi hasil dan interpretasi statistik |

---

# 13. PROJECT DELIVERABLES

Hasil pengembangan proyek meliputi:

1. Aplikasi website analisis dan prediksi harga bahan pokok.
2. Database MySQL.
3. Modul pengelolaan dataset.
4. Modul analisis Regresi Linier Berganda.
5. Modul prediksi Prophet.
6. Modul evaluasi model.
7. Dashboard visualisasi.
8. Dokumentasi teknis.
9. Dokumentasi pengujian sistem.

---

# 14. BRD APPROVAL

Dokumen ini menjadi dasar penyusunan Product Requirements Document (PRD).

Sebelum memasuki tahap berikutnya, seluruh kebutuhan bisnis harus diperiksa dan disetujui.

| Pihak | Status |
|---|---|
| Peneliti | Menunggu persetujuan |
| Pengembang | Menunggu persetujuan |
| Dosen Pembimbing | Menunggu evaluasi |

**End of Business Requirements Document.**

