-- =============================================
-- TOYLAND STORE — RESET PASSWORD SQL
-- =============================================
-- Jalankan di phpMyAdmin → pilih database toyland_db → tab SQL
-- Atau: mysql -u root -p toyland_db < reset_password.sql
-- =============================================

USE toyland_db;

-- Reset password admin (username: admin | password: admin123)
DELETE FROM admins WHERE username = 'admin';
INSERT INTO admins (username, password, nama, email, created_at)
VALUES ('admin', '$2y$10$miuch790nxiLsuBoG650b.BkhquwXzRS6Jjk0t8SmSReQh6akFzwm', 'Administrator', 'admin@toyland.com', NOW());

-- Reset pelanggan demo (password: pelanggan123)
DELETE FROM pelanggan WHERE username IN ('budi123', 'siti_rahayu');
INSERT INTO pelanggan (username, password, nama, email, telepon, alamat, created_at) VALUES
('budi123',     '$2y$10$kz8B6YbAlt4Ov8EM9riA6uDD9w3ncBQroa4dsvZEKwha6Cfxs4VMi', 'Budi Santoso', 'budi@email.com',  '081234567890', 'Jl. Merdeka No. 10, Jakarta Pusat', NOW()),
('siti_rahayu', '$2y$10$DPj4svkcUjBPf71ETEyYquZfuhEjMbip5Wm8NGGyPQNlB3XKwCQ02', 'Siti Rahayu',  'siti@email.com',  '082345678901', 'Jl. Sudirman No. 45, Bandung',     NOW());

-- Verifikasi hasil
SELECT 'ADMIN' AS tipe, username, nama, LEFT(password,20) AS hash_prefix
FROM admins WHERE username = 'admin'
UNION ALL
SELECT 'PELANGGAN', username, nama, LEFT(password,20)
FROM pelanggan WHERE username IN ('budi123','siti_rahayu');
