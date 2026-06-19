<?php
require_once 'includes/config.php';

// Jika sudah login, redirect
if (isset($_SESSION['admin_id'])) {
    redirect('admin/dashboard.php');
}
if (isset($_SESSION['pelanggan_id'])) {
    redirect('customer/home.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToyLand Store - Surga Mainan Anak</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/index.css">
</head>
<body>
    <!-- Floating particles background -->
    <div class="particles" id="particles"></div>

    <!-- Floating toy icons -->
    <div class="floating-toys" id="floatingToys"></div>

    <div class="landing-wrapper">
        <!-- Header -->
        <header class="landing-header">
            <div class="logo-wrap">
                <div class="logo-icon">🧸</div>
                <div class="logo-text">
                    <span class="logo-main">ToyLand</span>
                    <span class="logo-sub">STORE</span>
                </div>
            </div>
            <nav class="header-nav">
                <a href="#tentang">Tentang</a>
                <a href="#kategori">Kategori</a>
                <a href="#kontak">Kontak</a>
            </nav>
        </header>

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <div class="hero-badge">✨ Toko Mainan Terpercaya #1</div>
                <h1 class="hero-title">
                    Temukan <span class="text-highlight">Keajaiban</span><br>
                    di Setiap Mainan!
                </h1>
                <p class="hero-desc">
                    Ribuan mainan berkualitas untuk anak-anak dari berbagai usia.
                    Temukan hadiah sempurna yang bikin si kecil senyum sepanjang hari! 🎉
                </p>

                <!-- Login Choice Cards -->
                <div class="login-choice-section">
                    <p class="choice-label">Masuk sebagai:</p>
                    <div class="choice-cards">
                        <a href="customer/login.php" class="choice-card customer-card" id="customerCard">
                            <div class="card-glow"></div>
                            <div class="card-icon">👨‍👩‍👧‍👦</div>
                            <h3>Pelanggan</h3>
                            <p>Belanja mainan favoritmu dengan mudah dan aman</p>
                            <div class="card-features">
                                <span>🛒 Keranjang Belanja</span>
                                <span>📦 Lacak Pesanan</span>
                                <span>💳 Bayar Online</span>
                            </div>
                            <div class="card-btn">Masuk / Daftar →</div>
                        </a>

                        <div class="card-divider">
                            <span>atau</span>
                        </div>

                        <a href="admin/login.php" class="choice-card admin-card" id="adminCard">
                            <div class="card-glow"></div>
                            <div class="card-icon">⚙️</div>
                            <h3>Administrator</h3>
                            <p>Kelola toko, produk, dan pesanan dari satu dashboard</p>
                            <div class="card-features">
                                <span>📊 Dashboard Analitik</span>
                                <span>🏷️ Kelola Produk</span>
                                <span>💳 Verifikasi Pembayaran</span>
                            </div>
                            <div class="card-btn">Panel Admin →</div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Hero Visual -->
            <div class="hero-visual">
                <div class="toy-showcase" id="toyShowcase">
                    <div class="showcase-ring ring-1"></div>
                    <div class="showcase-ring ring-2"></div>
                    <div class="showcase-ring ring-3"></div>
                    <div class="center-toy" id="centerToy">🧸</div>
                    <div class="orbit-toy" style="--delay:0s;--radius:120px;--angle:0deg">🚀</div>
                    <div class="orbit-toy" style="--delay:-2s;--radius:120px;--angle:90deg">🎮</div>
                    <div class="orbit-toy" style="--delay:-4s;--radius:120px;--angle:180deg">🏎️</div>
                    <div class="orbit-toy" style="--delay:-6s;--radius:120px;--angle:270deg">🎯</div>
                </div>
            </div>
        </section>

        <!-- Stats Banner -->
        <div class="stats-banner">
            <div class="stat-item" data-target="1500">
                <span class="stat-num" id="stat1">0</span>+
                <span class="stat-label">Produk</span>
            </div>
            <div class="stat-item" data-target="25000">
                <span class="stat-num" id="stat2">0</span>+
                <span class="stat-label">Pelanggan</span>
            </div>
            <div class="stat-item" data-target="98">
                <span class="stat-num" id="stat3">0</span>%
                <span class="stat-label">Kepuasan</span>
            </div>
            <div class="stat-item" data-target="5">
                <span class="stat-num" id="stat4">0</span>+
                <span class="stat-label">Tahun Berpengalaman</span>
            </div>
        </div>

        <!-- Features Section (menggantikan produk terlaris) -->
        <section class="features-section" id="tentang">
            <h2 class="section-title">Kenapa <span>ToyLand?</span> 🏆</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🚚</div>
                    <h3>Pengiriman Cepat</h3>
                    <p>Pesanan diproses dalam 1×24 jam dan dikirim ke seluruh Indonesia</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🛡️</div>
                    <h3>Produk Terjamin</h3>
                    <p>Semua mainan telah melewati seleksi kualitas dan keamanan SNI</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💳</div>
                    <h3>Bayar Mudah</h3>
                    <p>Transfer bank, e-wallet (GoPay, OVO, DANA), hingga COD tersedia</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔄</div>
                    <h3>Garansi Pengembalian</h3>
                    <p>Tidak puas? Kembalikan produk dalam 7 hari tanpa pertanyaan</p>
                </div>
            </div>
        </section>

        <!-- Category Section -->
        <section class="category-section" id="kategori">
            <h2 class="section-title">Kategori <span>Populer</span></h2>
            <div class="category-grid">
                <a href="customer/login.php" class="cat-card" style="--cat-color:#FF6B6B">
                    <span class="cat-icon">🦸</span>
                    <span>Action Figure</span>
                </a>
                <a href="customer/login.php" class="cat-card" style="--cat-color:#4ECDC4">
                    <span class="cat-icon">♟️</span>
                    <span>Board Game</span>
                </a>
                <a href="customer/login.php" class="cat-card" style="--cat-color:#45B7D1">
                    <span class="cat-icon">🎓</span>
                    <span>Edukatif</span>
                </a>
                <a href="customer/login.php" class="cat-card" style="--cat-color:#FFA07A">
                    <span class="cat-icon">🚗</span>
                    <span>RC & Remote</span>
                </a>
                <a href="customer/login.php" class="cat-card" style="--cat-color:#DDA0DD">
                    <span class="cat-icon">🧸</span>
                    <span>Boneka</span>
                </a>
                <a href="customer/login.php" class="cat-card" style="--cat-color:#98D8C8">
                    <span class="cat-icon">🧩</span>
                    <span>Puzzle</span>
                </a>
            </div>
            <div style="text-align:center;margin-top:32px">
                <a href="customer/login.php" class="see-all-btn">🛒 Mulai Belanja Sekarang →</a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="landing-footer" id="kontak">
            <div class="footer-content">
                <div class="footer-brand">
                    <div class="footer-logo">🧸 ToyLand Store</div>
                    <p>Memberikan kebahagiaan melalui mainan berkualitas sejak 2019</p>
                    <div class="social-links">
                        <a href="#">📘 Facebook</a>
                        <a href="#">📸 Instagram</a>
                        <a href="#">🐦 Twitter</a>
                    </div>
                </div>
                <div class="footer-links">
                    <h4>Informasi</h4>
                    <a href="#">Tentang Kami</a>
                    <a href="#">Kebijakan Privasi</a>
                    <a href="#">Syarat & Ketentuan</a>
                    <a href="#">Cara Berbelanja</a>
                </div>
                <div class="footer-links">
                    <h4>Kontak</h4>
                    <span>📍 Jl. Mainan Indah No. 1, Jakarta</span>
                    <span>📞 (021) 1234-5678</span>
                    <span>✉️ hello@toyland.com</span>
                    <span>🕐 Senin - Sabtu, 09.00 - 17.00</span>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2024 ToyLand Store. Made with ❤️ for Happy Kids!</p>
            </div>
        </footer>
    </div>

    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
    <script src="<?= BASE_URL ?>assets/js/index.js"></script>
</body>
</html>
