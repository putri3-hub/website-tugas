<?php
require_once '../includes/config.php';
$loggedIn = isset($_SESSION['pelanggan_id']);
$nama = $loggedIn ? $_SESSION['pelanggan_nama'] : 'Tamu';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko - ToyLand Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/shop.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="shop-nav">
    <a href="../index.php" class="nav-logo">🧸 <span>ToyLand</span></a>

    <div class="search-bar-wrap">
        <span class="search-icon">🔍</span>
        <input type="text" id="searchInput" placeholder="Cari mainan favorit..." class="search-bar">
        <button id="searchClear" class="search-clear" style="display:none">✕</button>
    </div>

    <div class="nav-actions">
        <?php if ($loggedIn): ?>
            <button class="nav-icon-btn cart-btn" onclick="openCart()" title="Keranjang">
                🛒 <span class="cart-badge" id="cartBadge">0</span>
            </button>
            <div class="user-menu">
                <button class="user-btn" onclick="toggleUserMenu()">
                    👤 <?= htmlspecialchars($nama) ?> ▾
                </button>
                <div class="user-dropdown" id="userDropdown">
                    <a href="orders.php">📦 Pesanan Saya</a>
                    <a href="profile.php">⚙️ Profil</a>
                    <a href="#" onclick="logout()">🚪 Keluar</a>
                </div>
            </div>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary btn-sm">Login / Daftar</a>
        <?php endif; ?>
    </div>
</nav>

<!-- HERO BANNER -->
<div class="shop-hero">
    <div class="hero-slides" id="heroSlides">
        <div class="hero-slide active" style="--bg:#FF6B35">
            <div class="slide-content">
                <h2>🔥 Flash Sale Hari Ini!</h2>
                <p>Diskon hingga 50% untuk mainan pilihan</p>
                <button class="slide-btn">Belanja Sekarang →</button>
            </div>
            <div class="slide-emoji">🦸</div>
        </div>
        <div class="hero-slide" style="--bg:#4ECDC4">
            <div class="slide-content">
                <h2>🎓 Mainan Edukatif</h2>
                <p>Belajar sambil bermain untuk si kecil</p>
                <button class="slide-btn">Lihat Koleksi →</button>
            </div>
            <div class="slide-emoji">🧩</div>
        </div>
        <div class="hero-slide" style="--bg:#A855F7">
            <div class="slide-content">
                <h2>🚀 Produk Baru!</h2>
                <p>Koleksi terbaru sudah hadir di ToyLand</p>
                <button class="slide-btn">Cek Sekarang →</button>
            </div>
            <div class="slide-emoji">🚀</div>
        </div>
    </div>
    <div class="slide-dots" id="slideDots"></div>
</div>

<!-- KATEGORI -->
<div class="container">
    <div class="section-head">
        <h2 class="section-title2">Kategori</h2>
    </div>
    <div class="kategori-strip" id="kategoriStrip">
        <button class="kat-btn active" data-id="0">🎁 Semua</button>
        <!-- JS load kategori -->
    </div>
</div>

<!-- SORT & FILTER BAR -->
<div class="container">
    <div class="filter-bar">
        <div class="result-info" id="resultInfo">Memuat produk...</div>
        <div class="sort-wrap">
            <label>Urutkan:</label>
            <select id="sortSelect" class="sort-select">
                <option value="terjual">Terlaris</option>
                <option value="rating">Rating Tertinggi</option>
                <option value="harga_asc">Harga: Rendah ke Tinggi</option>
                <option value="harga_desc">Harga: Tinggi ke Rendah</option>
                <option value="nama">Nama A-Z</option>
            </select>
        </div>
        <div class="view-toggle">
            <button class="view-btn active" id="gridViewBtn" onclick="setView('grid')" title="Grid">⊞</button>
            <button class="view-btn" id="listViewBtn" onclick="setView('list')" title="List">☰</button>
        </div>
    </div>
</div>

<!-- PRODUK GRID -->
<div class="container">
    <div class="product-grid" id="productGrid">
        <div class="loading-state">
            <div class="loading-spinner"></div>
            <p>Memuat produk...</p>
        </div>
    </div>
    <div class="pagination" id="pagination"></div>
</div>

<!-- CART DRAWER -->
<div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
<div class="cart-drawer" id="cartDrawer">
    <div class="cart-header">
        <h3>🛒 Keranjang Belanja</h3>
        <button class="cart-close" onclick="closeCart()">✕</button>
    </div>
    <div class="cart-body" id="cartBody">
        <div class="cart-loading">
            <div class="loading-spinner"></div>
        </div>
    </div>
    <div class="cart-footer" id="cartFooter" style="display:none">
        <div class="cart-total">
            <span>Total:</span>
            <span class="total-price" id="cartTotal">Rp 0</span>
        </div>
        <button class="btn btn-success btn-block btn-lg" onclick="openCheckout()">🛍️ Checkout Sekarang</button>
    </div>
</div>

<!-- PRODUCT MODAL -->
<div class="modal-overlay" id="productModal" onclick="closeModal(event)">
    <div class="modal-box" id="modalBox">
        <button class="modal-close" onclick="closeProductModal()">✕</button>
        <div id="modalContent"></div>
    </div>
</div>

<!-- CHECKOUT MODAL -->
<div class="modal-overlay" id="checkoutModal" onclick="closeCheckoutModal(event)">
    <div class="modal-box checkout-modal-box" id="checkoutBox">
        <button class="modal-close" onclick="closeCheckoutModal()">✕</button>
        <div class="checkout-header">
            <h2>🛍️ Checkout</h2>
            <p>Lengkapi informasi pengiriman</p>
        </div>
        <div id="checkoutContent"></div>
    </div>
</div>

<script src="<?= BASE_URL ?>assets/js/main.js"></script>
<script src="<?= BASE_URL ?>assets/js/shop.js"></script>
<script>
const IS_LOGGED_IN = <?= json_encode($loggedIn) ?>;
const BASE = '<?= BASE_URL ?>';
</script>
</body>
</html>
