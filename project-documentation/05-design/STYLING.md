# UI/UX DESIGN SYSTEM & STYLING
## Sistem Analisis dan Prediksi Harga Bahan Pokok Provinsi Aceh

**Versi:** 1.0  
**Status:** Draft  
**Design Direction:** Modern Dark Dashboard  
**Framework:** Bootstrap 5  
**Font:** Inter  
**Icon Library:** Lucide Icons  
**Chart Library:** Chart.js

---

# 1. Design Overview

## 1.1 Konsep Desain

Website menggunakan konsep Modern Dark Dashboard dengan tampilan profesional, bersih, dan mudah digunakan.

Desain mengutamakan keterbacaan informasi, kemudahan navigasi, dan visualisasi data statistik.

Karakteristik desain:

- Dark mode sebagai tampilan utama.
- Layout dashboard dengan sidebar dan topbar.
- Komponen menggunakan sudut membulat secara konsisten.
- Grafik memiliki warna yang mudah dibedakan.
- Ikon menggunakan gaya outline.
- Animasi ringan untuk interaksi pengguna.
- Responsif pada desktop, tablet, dan smartphone.

## 1.2 Design Principles

### A. Clarity

Informasi harus mudah dibaca dan tidak dipenuhi elemen dekoratif yang tidak diperlukan.

### B. Consistency

Setiap halaman menggunakan warna, tipografi, jarak, dan komponen yang sama.

### C. Data Focus

Grafik, tabel, dan hasil analisis menjadi elemen utama dalam halaman penelitian.

### D. Simplicity

Navigasi dan interaksi dibuat sederhana agar administrator dapat mengoperasikan sistem tanpa kesulitan.

### E. Responsiveness

Tampilan harus menyesuaikan ukuran layar perangkat.

---

# 2. Color System

## 2.1 Primary Colors

| Nama | Hex | Penggunaan |
|---|---|---|
| Background | #0B0F19 | Background utama |
| Surface | #111827 | Sidebar dan panel utama |
| Elevated | #1E293B | Card dan komponen elevated |
| Border | #263244 | Garis pembatas |
| Primary | #6366F1 | Tombol utama dan elemen aktif |
| Secondary | #8B5CF6 | Aksen sekunder |

## 2.2 Status Colors

| Nama | Hex | Penggunaan |
|---|---|---|
| Success | #10B981 | Status berhasil |
| Warning | #F59E0B | Peringatan |
| Danger | #EF4444 | Kesalahan dan penghapusan |
| Info | #38BDF8 | Informasi |

## 2.3 Text Colors

| Nama | Hex | Penggunaan |
|---|---|---|
| Primary Text | #F8FAFC | Judul dan teks utama |
| Secondary Text | #94A3B8 | Deskripsi dan teks sekunder |
| Muted Text | #64748B | Metadata dan placeholder |

## 2.4 Aturan Penggunaan Warna

1. Background utama menggunakan #0B0F19.
2. Sidebar dan panel menggunakan #111827.
3. Card menggunakan #1E293B.
4. Border menggunakan #263244.
5. Warna primary digunakan untuk tombol utama.
6. Warna success, warning, dan danger hanya digunakan untuk status yang relevan.
7. Warna teks harus memiliki kontras yang cukup terhadap background.
8. Hindari penggunaan terlalu banyak warna aksen dalam satu halaman.

---

# 3. Typography System

## 3.1 Font Family

Font utama menggunakan **Inter**.

Alasan penggunaan:

- Mudah dibaca.
- Cocok untuk dashboard.
- Memiliki variasi ketebalan.
- Tampak bersih pada ukuran kecil maupun besar.

## 3.2 Typography Scale

| Elemen | Ukuran | Weight |
|---|---:|---:|
| Page Title | 24px | 700 |
| Section Title | 18px | 600 |
| Card Title | 16px | 600 |
| Body Text | 14px | 400 |
| Secondary Text | 13px | 400 |
| Table Text | 13px | 400 |
| Caption | 12px | 400 |
| Button Text | 14px | 600 |

## 3.3 Aturan Tipografi

- Gunakan font Inter pada seluruh halaman.
- Hindari penggunaan terlalu banyak ukuran font.
- Judul halaman harus terlihat jelas.
- Angka statistik menggunakan weight 600 atau 700.
- Teks sekunder menggunakan warna secondary text.
- Gunakan line-height yang nyaman untuk paragraf dan deskripsi.

---

# 4. Spacing System

Gunakan sistem jarak berbasis kelipatan 4px.

| Token | Ukuran | Penggunaan |
|---|---:|---|
| XS | 4px | Jarak ikon dan teks |
| SM | 8px | Jarak elemen kecil |
| MD | 12px | Jarak antar komponen |
| LG | 16px | Padding komponen |
| XL | 24px | Jarak antar section |
| 2XL | 32px | Jarak antar kelompok konten |
| 3XL | 48px | Jarak antar bagian utama |

Aturan:

- Padding card standar: 20px sampai 24px.
- Jarak antar card: 16px sampai 20px.
- Jarak antara judul halaman dan konten: 24px.
- Form menggunakan jarak vertikal yang konsisten.

---

# 5. Border Radius dan Shadow

## 5.1 Border Radius

| Komponen | Radius |
|---|---:|
| Small Button | 8px |
| Input | 8px |
| Card | 12px |
| Modal | 14px |
| Large Panel | 16px |
| Badge | 999px |

## 5.2 Shadow

Gunakan shadow secara halus.

Contoh:

```css
box-shadow: 0 4px 16px rgba(0, 0, 0, 0.18);
```

Jangan menggunakan shadow berlebihan pada setiap komponen.

---

# 6. Layout System

## 6.1 Struktur Dashboard

Layout utama menggunakan:

1. Sidebar.
2. Topbar.
3. Main Content.
4. Footer sederhana.

Struktur:

```text
+----------------------------------------------------+
| Sidebar      | Topbar                              |
|              +-------------------------------------+
| Dashboard    |                                     |
|              | Main Content                        |
| Data Inflasi |                                     |
|              | Cards                               |
| Data Solar   |                                     |
|              | Charts                              |
| Data Harga   |                                     |
|              | Tables                              |
| Analisis     |                                     |
|              |                                     |
| Prediksi     |                                     |
|              |                                     |
| Riwayat      |                                     |
+----------------------------------------------------+
```

## 6.2 Sidebar

Sidebar menggunakan background #111827.

Komponen:

- Logo atau nama aplikasi.
- Menu dashboard.
- Menu data inflasi.
- Menu data Solar.
- Menu data komoditas.
- Menu data harga.
- Menu analisis regresi.
- Menu prediksi Prophet.
- Menu riwayat.
- Informasi administrator.
- Tombol logout.

Ketentuan:

- Sidebar desktop memiliki lebar sekitar 250px.
- Menu aktif menggunakan background primary dengan tingkat transparansi yang sesuai.
- Ikon menggunakan Lucide Icons.
- Sidebar dapat diciutkan pada desktop.
- Sidebar berubah menjadi drawer pada perangkat mobile.

## 6.3 Topbar

Komponen:

- Judul halaman.
- Breadcrumb.
- Informasi administrator.
- Tombol menu mobile.

Topbar harus memiliki tinggi yang konsisten dan tidak mengambil terlalu banyak ruang.

## 6.4 Main Content

- Menggunakan padding 24px.
- Memiliki lebar fleksibel.
- Card dan tabel menyesuaikan ukuran layar.
- Konten utama tidak boleh terlalu rapat.

---

# 7. Component Design

## 7.1 Button

Jenis tombol:

| Jenis | Warna | Fungsi |
|---|---|---|
| Primary | #6366F1 | Aksi utama |
| Secondary | #1E293B | Aksi tambahan |
| Success | #10B981 | Aksi konfirmasi |
| Danger | #EF4444 | Hapus atau batalkan |
| Outline | Border | Aksi alternatif |

Contoh:

```html
<button class="btn btn-primary">
    Simpan Data
</button>
```

## 7.2 Input Field

Input menggunakan:

- Background #111827.
- Border #263244.
- Text #F8FAFC.
- Placeholder #64748B.
- Border radius 8px.

Ketika input aktif, border berubah menggunakan warna primary.

Contoh:

```css
.form-control {
    background-color: #111827;
    border: 1px solid #263244;
    color: #F8FAFC;
    border-radius: 8px;
    padding: 10px 14px;
}

.form-control:focus {
    background-color: #111827;
    color: #F8FAFC;
    border-color: #6366F1;
    box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.15);
}
```

## 7.3 Card

Card digunakan untuk menampilkan:

- Statistik.
- Grafik.
- Informasi data.
- Hasil analisis.
- Ringkasan prediksi.

Ketentuan:

- Background #1E293B.
- Border #263244.
- Radius 12px.
- Padding 20px.
- Judul dan isi harus memiliki hierarki visual yang jelas.

## 7.4 Table

Tabel menggunakan desain dark.

Ketentuan:

- Header menggunakan warna surface.
- Baris menggunakan warna elevated.
- Border halus.
- Hover menggunakan perubahan warna ringan.
- Header tabel tetap jelas saat tabel memiliki banyak data.
- Tabel memiliki pagination.
- Tabel mendukung pencarian dan filter.

## 7.5 Badge

Badge digunakan untuk menunjukkan:

- Status proses.
- Status data.
- Jenis analisis.
- Informasi keberhasilan atau kegagalan.

Contoh status:

| Status | Warna |
|---|---|
| Berhasil | Success |
| Diproses | Info |
| Menunggu | Warning |
| Gagal | Danger |

---

# 8. Dashboard Design

## 8.1 Tujuan Dashboard

Dashboard memberikan ringkasan informasi penelitian kepada administrator.

## 8.2 Komponen Dashboard

### A. Statistik Utama

Empat kartu statistik:

1. Total Komoditas.
2. Total Data Harga.
3. Data Inflasi Tersedia.
4. Data Solar Tersedia.

### B. Grafik Harga Komoditas

Grafik menampilkan perkembangan harga komoditas berdasarkan periode.

Jenis grafik: Line Chart.

Fitur:

- Filter komoditas.
- Filter periode.
- Tooltip.
- Legend.
- Responsive.

### C. Informasi Inflasi dan Solar

Menampilkan:

- Nilai inflasi terbaru yang tersedia.
- Harga Solar terbaru yang tersedia.
- Periode masing-masing data.

### D. Riwayat Pengolahan

Menampilkan beberapa proses analisis dan prediksi terakhir.

Kolom:

- Komoditas.
- Metode.
- Waktu proses.
- Status.
- Aksi detail.

---

# 9. Data Visualization

## 9.1 Grafik Harga Historis

Jenis: Line Chart.

Menampilkan perkembangan harga aktual bahan pokok.

## 9.2 Grafik Prediksi Prophet

Jenis: Line Chart.

Menampilkan:

- Harga aktual.
- Hasil prediksi.
- Batas bawah prediksi.
- Batas atas prediksi.

Gunakan warna yang berbeda agar pengguna dapat membedakan data aktual dan prediksi.

## 9.3 Grafik Regresi

Hasil regresi lebih tepat ditampilkan menggunakan:

- Tabel koefisien.
- Informasi persamaan regresi.
- Statistik pengujian.
- Scatter plot aktual dan nilai prediksi regresi jika diperlukan.

Jangan menyimpulkan pengaruh variabel hanya berdasarkan grafik.

## 9.4 Aturan Grafik

- Setiap grafik harus memiliki judul.
- Sumbu grafik harus memiliki label.
- Format angka harus mudah dibaca.
- Tooltip menampilkan informasi periode dan nilai.
- Legend harus jelas.
- Grafik harus responsif.
- Hindari efek visual yang mengganggu pembacaan data.

---

# 10. Form Design

## 10.1 Form Data Inflasi

Field:

- Periode.
- Nilai inflasi.
- Sumber data.

## 10.2 Form Data Solar

Field:

- Periode.
- Jenis BBM.
- Harga.
- Sumber data.

## 10.3 Form Data Komoditas

Field:

- Nama komoditas.
- Satuan.
- Deskripsi.
- Status.

## 10.4 Form Harga Bahan Pokok

Field:

- Komoditas.
- Periode.
- Harga.
- Sumber data.

## 10.5 Form Analisis Regresi

Field:

- Komoditas.
- Periode awal.
- Periode akhir.

Tombol:

- Jalankan Analisis.

## 10.6 Form Prediksi Prophet

Field:

- Komoditas.
- Jumlah periode prediksi.

Tombol:

- Jalankan Prediksi.

Validasi harus memberikan informasi apabila terdapat input kosong atau tidak sesuai.

---

# 11. Modal dan Notifikasi

## 11.1 Modal

Modal digunakan untuk:

- Tambah data.
- Edit data.
- Konfirmasi tindakan tertentu.

## 11.2 SweetAlert2

Digunakan untuk:

- Konfirmasi penghapusan.
- Notifikasi berhasil.
- Notifikasi gagal.
- Konfirmasi proses penting.

Notifikasi tidak boleh menutupi informasi penting secara berlebihan.

---

# 12. Animation and Interaction

Animasi dibuat ringan dan tidak mengganggu.

Contoh:

| Interaksi | Animasi |
|---|---|
| Hover Card | Perubahan border atau shadow |
| Hover Button | Perubahan opacity |
| Sidebar | Smooth transition |
| Modal | Fade in |
| Dropdown | Fade in ringan |
| Loading | Spinner |
| Page Transition | Fade ringan jika diperlukan |

Durasi animasi:

- 150ms sampai 250ms.

Gunakan animasi secara terbatas. Hindari animasi berlebihan pada grafik, tabel, dan elemen yang berisi data.

---

# 13. Responsive Design

## 13.1 Desktop

- Sidebar tampil penuh.
- Konten menggunakan grid.
- Statistik tampil dalam beberapa kolom.
- Grafik dapat ditampilkan berdampingan jika ruang mencukupi.

## 13.2 Tablet

- Sidebar dapat diciutkan.
- Statistik menyesuaikan menjadi dua kolom.
- Grafik dapat ditampilkan satu kolom.

## 13.3 Mobile

- Sidebar menjadi drawer.
- Statistik menjadi satu kolom atau dua kolom sesuai lebar layar.
- Tabel menggunakan horizontal scrolling atau tampilan alternatif.
- Form menggunakan lebar penuh.
- Grafik tetap responsif.

---

# 14. Accessibility

Ketentuan aksesibilitas:

1. Kontras teks harus memadai.
2. Input harus memiliki label.
3. Tombol harus memiliki nama yang jelas.
4. Ikon dekoratif tidak boleh menjadi satu-satunya petunjuk fungsi.
5. Status tidak boleh hanya dibedakan menggunakan warna.
6. Navigasi dapat digunakan dengan keyboard.
7. Ukuran teks harus nyaman dibaca.

---

# 15. Design Tokens

Gunakan CSS variables untuk menjaga konsistensi.

```css
:root {
    /* Background */
    --bg-primary: #0B0F19;
    --bg-surface: #111827;
    --bg-elevated: #1E293B;

    /* Border */
    --border-color: #263244;

    /* Brand */
    --primary: #6366F1;
    --secondary: #8B5CF6;

    /* Status */
    --success: #10B981;
    --warning: #F59E0B;
    --danger: #EF4444;
    --info: #38BDF8;

    /* Text */
    --text-primary: #F8FAFC;
    --text-secondary: #94A3B8;
    --text-muted: #64748B;

    /* Radius */
    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-lg: 16px;

    /* Spacing */
    --space-xs: 4px;
    --space-sm: 8px;
    --space-md: 12px;
    --space-lg: 16px;
    --space-xl: 24px;
    --space-2xl: 32px;
}
```

---

# 16. Folder Styling

```text
public/
└── assets/
    ├── css/
    │   ├── main.css
    │   ├── variables.css
    │   ├── layout.css
    │   ├── components.css
    │   ├── dashboard.css
    │   ├── tables.css
    │   ├── forms.css
    │   └── responsive.css
    │
    ├── js/
    │   ├── main.js
    │   ├── sidebar.js
    │   ├── charts.js
    │   ├── tables.js
    │   └── notifications.js
    │
    └── images/
        └── logo/
```

---

# 17. Design Quality Checklist

Sebelum implementasi dinyatakan selesai, pastikan:

- [ ] Seluruh halaman menggunakan warna yang konsisten.
- [ ] Font Inter digunakan secara konsisten.
- [ ] Sidebar memiliki navigasi yang jelas.
- [ ] Topbar memiliki struktur konsisten.
- [ ] Dashboard menampilkan informasi yang relevan.
- [ ] Tabel mudah dibaca.
- [ ] Form memiliki label dan validasi.
- [ ] Grafik memiliki judul dan keterangan.
- [ ] Notifikasi mudah dipahami.
- [ ] Layout responsif.
- [ ] Tidak terdapat elemen dekoratif berlebihan.
- [ ] Tidak terdapat halaman kosong tanpa informasi.
- [ ] Tampilan loading, error, dan empty state tersedia.

---

# 18. Kesimpulan

Design system menggunakan konsep Modern Dark Dashboard dengan warna utama Obsidian Navy, Midnight Slate, dan aksen Indigo.

Antarmuka dirancang untuk memprioritaskan keterbacaan data, navigasi yang sederhana, serta visualisasi hasil analisis dan prediksi.

Seluruh komponen menggunakan aturan desain yang konsisten agar aplikasi terlihat profesional dan mudah digunakan.

**Status:** Draft untuk ditinjau sebelum implementasi antarmuka.


