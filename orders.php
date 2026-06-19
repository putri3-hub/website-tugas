<?php
require_once '../includes/config.php';
requireLogin('admin');
$filterStatus = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - ToyLand Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
</head>
<body class="admin-body">

<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <span class="sidebar-icon">🧸</span>
        <div><div class="sidebar-name">ToyLand</div><div class="sidebar-sub">Admin Panel</div></div>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-link">📊 Dashboard</a>
        <a href="products.php" class="nav-link">🏷️ Produk</a>
        <a href="orders.php" class="nav-link active">📦 Pesanan</a>
        <a href="customers.php" class="nav-link">👥 Pelanggan</a>
    </nav>
    <div class="sidebar-footer">
        <div class="admin-info"><span>⚙️</span><div><div style="font-weight:800;font-size:0.85rem"><?= htmlspecialchars($_SESSION['admin_nama']) ?></div><div style="font-size:0.75rem;opacity:0.6">Administrator</div></div></div>
        <a href="#" onclick="adminLogout()" class="logout-link">🚪 Keluar</a>
    </div>
</aside>

<main class="admin-main">
    <div class="admin-topbar">
        <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
        <h1 class="page-title">📦 Kelola Pesanan</h1>
    </div>

    <div class="page-content">
        <div class="admin-filter-bar">
            <label style="font-weight:700;font-size:0.9rem">Filter Status:</label>
            <select class="status-filter" id="statusFilter" onchange="loadAdminOrders(this.value)">
                <option value="">Semua Pesanan</option>
                <option value="menunggu" <?= $filterStatus==='menunggu'?'selected':'' ?>>⏳ Menunggu</option>
                <option value="diproses" <?= $filterStatus==='diproses'?'selected':'' ?>>⚙️ Diproses</option>
                <option value="dikirim" <?= $filterStatus==='dikirim'?'selected':'' ?>>🚚 Dikirim</option>
                <option value="selesai" <?= $filterStatus==='selesai'?'selected':'' ?>>✅ Selesai</option>
                <option value="dibatalkan" <?= $filterStatus==='dibatalkan'?'selected':'' ?>>❌ Dibatalkan</option>
            </select>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>#ID</th><th>Pelanggan</th><th>Total</th><th>Tanggal</th><th>Status</th><th>Alamat</th><th>Ubah Status</th></tr>
                </thead>
                <tbody id="ordersTbody">
                    <tr><td colspan="7" style="text-align:center;padding:40px"><div class="loading-spinner" style="margin:0 auto"></div></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="<?= BASE_URL ?>assets/js/main.js"></script>
<script src="<?= BASE_URL ?>assets/js/admin.js"></script>
<script>
const BASE = '<?= BASE_URL ?>';
loadAdminOrders('<?= $filterStatus ?>');
</script>
</body>
</html>
