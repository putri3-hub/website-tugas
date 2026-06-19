<?php
require_once '../includes/config.php';
requireLogin('admin');
$adminNama = $_SESSION['admin_nama'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - ToyLand Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>
<body class="admin-body">

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <span class="sidebar-icon">🧸</span>
        <div>
            <div class="sidebar-name">ToyLand</div>
            <div class="sidebar-sub">Admin Panel</div>
        </div>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-link active">📊 Dashboard</a>
        <a href="products.php"  class="nav-link">🏷️ Produk</a>
        <a href="orders.php"    class="nav-link">📦 Pesanan</a>
        <a href="payments.php"  class="nav-link">💳 Pembayaran</a>
        <a href="customers.php" class="nav-link">👥 Pelanggan</a>
    </nav>
    <div class="sidebar-footer">
        <div class="admin-info">
            <span>⚙️</span>
            <div>
                <div style="font-weight:800;font-size:0.85rem"><?= htmlspecialchars($adminNama) ?></div>
                <div style="font-size:0.75rem;opacity:0.6">Administrator</div>
            </div>
        </div>
        <a href="#" onclick="adminLogout()" class="logout-link">🚪 Keluar</a>
    </div>
</aside>

<!-- MAIN -->
<main class="admin-main">
    <!-- TOPBAR -->
    <div class="admin-topbar">
        <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
        <h1 class="page-title">Dashboard</h1>
        <div class="topbar-right">
            <span class="topbar-date" id="topbarDate"></span>
            <a href="<?= BASE_URL ?>customer/home.php" target="_blank" class="btn btn-secondary btn-sm">🏪 Lihat Toko</a>
        </div>
    </div>

    <!-- STATS CARDS -->
    <div class="stats-grid" id="statsGrid">
        <div class="stat-card" style="--accent-color:#FF6B35">
            <div class="stat-icon">📦</div>
            <div class="stat-info">
                <div class="stat-value" id="totalPesanan">-</div>
                <div class="stat-label">Total Pesanan</div>
            </div>
            <div class="stat-badge" id="pesananBaru">0 Baru</div>
        </div>
        <div class="stat-card" style="--accent-color:#10B981">
            <div class="stat-icon">💰</div>
            <div class="stat-info">
                <div class="stat-value" id="totalPendapatan">-</div>
                <div class="stat-label">Total Pendapatan</div>
            </div>
        </div>
        <div class="stat-card" style="--accent-color:#3B82F6">
            <div class="stat-icon">👥</div>
            <div class="stat-info">
                <div class="stat-value" id="totalPelanggan">-</div>
                <div class="stat-label">Pelanggan Terdaftar</div>
            </div>
        </div>
        <div class="stat-card" style="--accent-color:#A855F7">
            <div class="stat-icon">🏷️</div>
            <div class="stat-info">
                <div class="stat-value" id="totalProduk">-</div>
                <div class="stat-label">Total Produk</div>
            </div>
        </div>
    </div>

    <!-- DASHBOARD GRID -->
    <div class="dashboard-grid">
        <div class="dash-card">
            <div class="dash-card-head">
                <h3>📦 Pesanan Terbaru</h3>
                <a href="orders.php" class="view-all-link">Lihat Semua →</a>
            </div>
            <div id="recentOrders">
                <div class="loading-state"><div class="loading-spinner"></div></div>
            </div>
        </div>

        <div class="dash-card">
            <div class="dash-card-head">
                <h3>⚡ Aksi Cepat</h3>
            </div>
            <div class="quick-actions">
                <a href="products.php?action=add" class="quick-btn" style="--qc:#FF6B35">
                    <span>➕</span>
                    <div>Tambah Produk</div>
                </a>
                <a href="orders.php?status=menunggu" class="quick-btn" style="--qc:#F59E0B">
                    <span>⏳</span>
                    <div>Proses Pesanan</div>
                </a>
                <a href="payments.php?status=menunggu_konfirmasi" class="quick-btn" style="--qc:#3B82F6">
                    <span>💳</span>
                    <div>Verifikasi Bayar</div>
                </a>
                <a href="customers.php" class="quick-btn" style="--qc:#10B981">
                    <span>👥</span>
                    <div>Data Pelanggan</div>
                </a>
            </div>

            <div class="dash-card-head" style="margin-top:20px">
                <h3>📊 Status Pesanan</h3>
            </div>
            <div id="statusChart" class="status-bars"></div>
        </div>
    </div>
</main>

<script src="<?= BASE_URL ?>assets/js/main.js"></script>
<script src="<?= BASE_URL ?>assets/js/admin.js"></script>
<script>
const BASE = '<?= BASE_URL ?>';
document.getElementById('topbarDate').textContent = new Date().toLocaleDateString('id-ID', {
    weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
});
loadDashboardStats();
</script>
</body>
</html>
