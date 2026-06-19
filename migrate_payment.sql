-- =============================================
-- TOYLAND - MIGRASI TABEL PEMBAYARAN
-- =============================================
-- Jalankan file ini jika Anda sudah punya database
-- toyland_db dari versi sebelumnya dan menemukan error:
-- "Table 'toyland_db.pembayaran' doesn't exist"
--
-- Cara pakai:
--   mysql -u root -p toyland_db < migrate_payment.sql
-- Atau copy-paste ke phpMyAdmin → tab SQL
-- =============================================

USE toyland_db;

CREATE TABLE IF NOT EXISTS pembayaran (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id  INT NOT NULL,
    metode      VARCHAR(50) NOT NULL
                COMMENT 'transfer_bca|transfer_mandiri|transfer_bri|gopay|ovo|dana|cod',
    status      ENUM('menunggu','menunggu_konfirmasi','dikonfirmasi','gagal')
                DEFAULT 'menunggu',
    jumlah      DECIMAL(12,2) NOT NULL,
    kode_unik   INT DEFAULT 0
                COMMENT '3-digit suffix added to transfer amount for easy verification',
    catatan     TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Konfirmasi
SELECT 'Tabel pembayaran berhasil dibuat!' AS status;
