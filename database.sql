-- =============================================
-- TOYLAND DATABASE SCHEMA
-- =============================================
-- ⚠️  PENTING: Setelah import schema ini, akses:
--     http://localhost/toystore/setup.php
-- untuk mengatur password demo yang benar!
-- =============================================

CREATE DATABASE IF NOT EXISTS toyland_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE toyland_db;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pelanggan
CREATE TABLE IF NOT EXISTS pelanggan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    telepon VARCHAR(20),
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Kategori
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    icon VARCHAR(50) DEFAULT '🧸'
);

-- Tabel Produk
CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(12,2) NOT NULL,
    stok INT DEFAULT 0,
    kategori_id INT,
    gambar VARCHAR(255) DEFAULT 'default.jpg',
    rating DECIMAL(3,1) DEFAULT 0,
    terjual INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

-- Tabel Keranjang
CREATE TABLE IF NOT EXISTS keranjang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pelanggan_id INT NOT NULL,
    produk_id INT NOT NULL,
    jumlah INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);

-- Tabel Pesanan
CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pelanggan_id INT NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    status ENUM('menunggu','diproses','dikirim','selesai','dibatalkan') DEFAULT 'menunggu',
    alamat_pengiriman TEXT NOT NULL,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id)
);

-- Tabel Detail Pesanan
CREATE TABLE IF NOT EXISTS detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    produk_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id)
);

-- =============================================
-- TABEL PEMBAYARAN (BARU)
-- =============================================
CREATE TABLE IF NOT EXISTS pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    metode VARCHAR(50) NOT NULL,
    -- transfer_bca | transfer_mandiri | transfer_bri | gopay | ovo | dana | cod
    status ENUM('menunggu','menunggu_konfirmasi','dikonfirmasi','gagal') DEFAULT 'menunggu',
    jumlah DECIMAL(12,2) NOT NULL,
    kode_unik INT DEFAULT 0,
    -- 3-digit unique code added to transfer amount for easy verification
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- DATA AWAL
-- =============================================

-- ⚠️  Password placeholder - JALANKAN setup.php untuk password yang benar!
-- Admin: admin / admin123
-- Pelanggan: budi123 / pelanggan123
INSERT INTO admins (username, password, nama, email) VALUES
('admin', '$2y$10$Q4qRcybo82iGs0JspNCgbOaabvcbSo.cTA6zEeiRsGJNgi4QMfdVq', 'Administrator', 'admin@toyland.com')
ON DUPLICATE KEY UPDATE password = VALUES(password), nama = VALUES(nama);

-- Kategori
INSERT IGNORE INTO kategori (nama, deskripsi, icon) VALUES
('Action Figure', 'Mainan karakter aksi dari film dan kartun', '🦸'),
('Board Game', 'Permainan papan keluarga yang seru', '♟️'),
('Edukatif', 'Mainan yang mendidik dan merangsang kreativitas', '🎓'),
('RC & Remote', 'Mainan remote control dan kendaraan', '🚗'),
('Boneka', 'Boneka berbagai karakter dan ukuran', '🧸'),
('Puzzle', 'Puzzle dan teka-teki untuk semua umur', '🧩');

-- Produk contoh
INSERT IGNORE INTO produk (id, nama, deskripsi, harga, stok, kategori_id, rating, terjual) VALUES
(1, 'Iron Man Action Figure 30cm', 'Action figure Iron Man dengan detail tinggi, bisa dipose, dilengkapi aksesori tangan laser', 285000, 50, 1, 4.8, 234),
(2, 'Spider-Man Deluxe Figure', 'Figure Spider-Man dengan web shooter, tinggi 25cm, material premium', 195000, 30, 1, 4.6, 189),
(3, 'Uno Card Game', 'Permainan kartu Uno original, 108 kartu, cocok untuk 2-10 pemain', 85000, 100, 2, 4.9, 512),
(4, 'Monopoly Indonesia Edition', 'Monopoly edisi Indonesia dengan kota-kota besar Indonesia', 325000, 25, 2, 4.7, 98),
(5, 'Lego City Police Station', 'Set Lego City kantor polisi, 894 pcs, cocok usia 7+', 750000, 15, 3, 4.9, 67),
(6, 'Puzzle 1000pcs Dunia Hewan', 'Puzzle bergambar dunia hewan, 1000 potongan, ukuran 70x50cm', 145000, 40, 6, 4.5, 156),
(7, 'RC Mobil Off-Road 4WD', 'Mobil remote control 4WD, bisa di berbagai medan, baterai isi ulang', 580000, 20, 4, 4.7, 43),
(8, 'Barbie Fashion Doll', 'Boneka Barbie dengan set pakaian fashion lengkap, aksesori tas dan sepatu', 220000, 60, 5, 4.6, 298),
(9, 'Baby Einstein Gym Mainan Bayi', 'Gym mainan bayi dengan berbagai aktivitas sensorik, aman untuk 0-12 bulan', 395000, 35, 3, 4.8, 87),
(10, 'Rubik Cube 3x3 Original', 'Rubik cube 3x3 original dengan putaran halus dan warna cerah', 65000, 80, 3, 4.4, 445),
(11, 'Hot Wheels Track Builder', 'Set track Hot Wheels dengan loop dan aksesori, 15 potongan track', 485000, 18, 4, 4.6, 62),
(12, 'Snakes and Ladders Board Game', 'Ular tangga klasik ukuran besar, bisa dilipat, untuk keluarga', 55000, 120, 2, 4.5, 334);

-- Pelanggan placeholder - JALANKAN setup.php untuk password yang benar!
INSERT INTO pelanggan (username, password, nama, email, telepon, alamat) VALUES
('budi123', '$2y$10$u8uxIZ7LiXGypVUJpZSJ2.eUkTeZbrGeIFsZCptzUeP4kwDD5QeUC', 'Budi Santoso', 'budi@email.com', '081234567890', 'Jl. Merdeka No. 10, Jakarta Pusat'),
('siti_rahayu', '$2y$10$3GvELfgjRxw1JsJDtblSc.chzjcRVulrV1kMTKXAvBkkqH9Tzdneq', 'Siti Rahayu', 'siti@email.com', '082345678901', 'Jl. Sudirman No. 45, Bandung')
ON DUPLICATE KEY UPDATE password = VALUES(password), nama = VALUES(nama);

-- =============================================
-- ✅ LANGKAH SELANJUTNYA:
-- 1. Import file ini ke MySQL
-- 2. Akses http://localhost/toystore/setup.php
-- 3. Klik "Buka ToyLand Store"
-- 4. HAPUS setup.php setelah selesai!
-- =============================================
