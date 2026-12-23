-- Seed Data Master: 5 Komoditas Penelitian Resmi
-- Satuan awal perlu diverifikasi kembali sesuai satuan resmi dataset PIHPS Nasional.

USE `db_prediksi_bahan_pokok`;

INSERT INTO `tb_komoditas` (`nama_komoditas`, `satuan`, `deskripsi`, `status`) VALUES
    ('Beras Super I', 'kg', 'Komoditas beras kualitas super I (Variabel Y1)', 'aktif'),
    ('Gula Pasir Lokal', 'kg', 'Komoditas gula pasir lokal (Variabel Y2)', 'aktif'),
    ('Minyak Goreng Kemasan Bermerk I', 'liter', 'Komoditas minyak goreng kemasan bermerk I (Variabel Y3)', 'aktif'),
    ('Telur Ayam Ras Segar', 'kg', 'Komoditas telur ayam ras segar (Variabel Y4)', 'aktif'),
    ('Bawang Merah Sedang', 'kg', 'Komoditas bawang merah ukuran sedang (Variabel Y5)', 'aktif')
ON DUPLICATE KEY UPDATE
    `deskripsi` = VALUES(`deskripsi`);

-- Catatan: Akun administrator awal dibuat secara aman melalui CLI:
--   php scripts/create_admin.php
-- agar password hash selalu dihasilkan oleh password_hash() PHP (bcrypt).

