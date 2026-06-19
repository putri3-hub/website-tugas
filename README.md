# 🧸 ToyLand Store

Website toko mainan lengkap dengan PHP, MySQL, JavaScript, dan CSS.

---

## 📁 Struktur Project

```
toystore/
├── index.php               ← Landing page (pilihan login)
├── setup.php               ← Setup password demo (HAPUS setelah dipakai!)
├── database.sql            ← Schema + data awal MySQL
├── includes/
│   └── config.php          ← Konfigurasi & koneksi database
├── api/
│   ├── auth.php            ← Login, register, logout
│   ├── products.php        ← API produk publik
│   ├── cart.php            ← API keranjang belanja
│   ├── orders.php          ← API pesanan
│   ├── payment.php         ← API pembayaran (BARU)
│   ├── admin_products.php  ← CRUD produk (admin)
│   ├── customers.php       ← Data pelanggan (admin)
│   └── profile.php         ← Update profil pelanggan
├── customer/
│   ├── login.php           ← Login & registrasi pelanggan
│   ├── home.php            ← Halaman toko/belanja
│   ├── orders.php          ← Riwayat pesanan + status bayar
│   ├── payment.php         ← Halaman pembayaran (BARU)
│   └── profile.php         ← Profil pelanggan
├── admin/
│   ├── login.php           ← Login admin
│   ├── dashboard.php       ← Dashboard statistik
│   ├── products.php        ← Kelola produk
│   ├── orders.php          ← Kelola pesanan
│   ├── payments.php        ← Verifikasi pembayaran (BARU)
│   └── customers.php       ← Data pelanggan
└── assets/
    ├── css/
    │   ├── main.css        ← CSS global
    │   ├── index.css       ← CSS landing page
    │   ├── auth.css        ← CSS login/register
    │   ├── shop.css        ← CSS toko pelanggan
    │   └── admin.css       ← CSS panel admin
    └── js/
        ├── main.js         ← Toast, confirm dialog, utils
        ├── index.js        ← JS landing page
        ├── shop.js         ← JS toko (produk, keranjang, checkout)
        └── admin.js        ← JS admin (dashboard, CRUD)
```

---

## ⚙️ Instalasi

### 1. Persyaratan
- PHP 7.4+ (ekstensi MySQLi)
- MySQL 5.7+ atau MariaDB 10.3+
- Apache/XAMPP/WAMP/Laragon

### 2. Letakkan di Web Server
```
XAMPP  : C:/xampp/htdocs/toystore/
WAMP   : C:/wamp/www/toystore/
Laragon: C:/laragon/www/toystore/
```

### 3. Import Database
```sql
mysql -u root -p < database.sql
```
Atau buka phpMyAdmin → Import → pilih `database.sql`

### 4. Edit Konfigurasi
Buka `includes/config.php` dan sesuaikan:
```php
define('DB_USER', 'root');   // username MySQL Anda
define('DB_PASS', '');       // password MySQL Anda
define('BASE_URL', 'http://localhost/toystore/');
```

### 5. Setup Password Demo ⚠️ WAJIB!
Akses: **http://localhost/toystore/setup.php**

Script ini akan membuat hash bcrypt yang benar untuk akun demo.
**HAPUS `setup.php` setelah selesai!**

### 6. Akses Website
**http://localhost/toystore/**

---

## 🔑 Akun Demo (setelah setup.php)

| Role       | Username      | Password       | URL                              |
|------------|---------------|----------------|----------------------------------|
| Admin      | `admin`       | `admin123`     | `/admin/login.php`               |
| Pelanggan  | `budi123`     | `pelanggan123` | `/customer/login.php`            |
| Pelanggan  | `siti_rahayu` | `pelanggan123` | `/customer/login.php`            |

---

## ✨ Fitur

### Pelanggan
- Login & registrasi akun
- Browsing produk dengan filter kategori, pencarian, sortir
- Keranjang belanja (drawer slide)
- Checkout dengan alamat pengiriman
- **Halaman pembayaran** dengan 3 metode:
  - 🏦 Transfer Bank (BCA, Mandiri, BRI) + kode unik
  - 📱 E-Wallet (GoPay, OVO, DANA) + QR
  - 🏠 COD (bayar di tempat)
- Riwayat pesanan + status pembayaran real-time
- Edit profil & ganti password

### Admin
- Dashboard dengan statistik & grafik
- CRUD produk (tambah, edit, hapus)
- Kelola pesanan + update status
- **Verifikasi pembayaran** (konfirmasi/tolak transfer)
- Data pelanggan terdaftar

### Perbaikan Bug
- ✅ Tombol Keluar berfungsi (fixed role parameter)
- ✅ Password hash bcrypt kompatibel (via setup.php)
- ✅ Landing page tanpa produk terlaris (lebih ringan)
- ✅ Redirect ke pembayaran setelah checkout

---

## 🎨 Teknologi

| Layer      | Teknologi              |
|------------|------------------------|
| Frontend   | HTML5, CSS3, JavaScript (ES6+) |
| Backend    | PHP 7.4+               |
| Database   | MySQL / MariaDB        |
| Font       | Fredoka One, Nunito (Google Fonts) |
| Auth       | Session + bcrypt       |

---

© 2024 ToyLand Store
