<?php
require_once '../includes/config.php';
requireLogin('admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - ToyLand Admin</title>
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
        <a href="products.php" class="nav-link active">🏷️ Produk</a>
        <a href="orders.php" class="nav-link">📦 Pesanan</a>
        <a href="payments.php" class="nav-link">💳 Pembayaran</a>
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
        <h1 class="page-title">🏷️ Kelola Produk</h1>
        <div class="topbar-right">
            <button class="btn btn-primary btn-sm" onclick="openAddProduct()">➕ Tambah Produk</button>
        </div>
    </div>

    <div class="page-content">
        <div class="admin-filter-bar">
            <input type="text" class="admin-search" id="produkSearch" placeholder="🔍 Cari produk..." oninput="filterProducts()">
            <div style="font-size:0.85rem;color:var(--text-light);font-weight:600" id="produkCount"></div>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th><th>Produk</th><th>Harga</th><th>Stok</th><th>Rating</th><th>Terjual</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="produkTbody">
                    <tr><td colspan="7" style="text-align:center;padding:40px"><div class="loading-spinner" style="margin:0 auto"></div></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- PRODUCT MODAL -->
<div class="admin-modal-overlay" id="produkModal" style="display:none" onclick="if(event.target===this)closeProductModal()">
    <div class="admin-modal">
        <div class="admin-modal-head">
            <h2 id="modalTitle">Tambah Produk</h2>
            <button class="modal-x" onclick="closeProductModal()">✕</button>
        </div>
        <form id="produkForm">
            <div class="form-group">
                <label>Nama Produk *</label>
                <input type="text" class="form-control" name="nama" placeholder="Nama produk" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div class="form-group">
                    <label>Harga (Rp) *</label>
                    <input type="number" class="form-control" name="harga" placeholder="0" min="0" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" class="form-control" name="stok" placeholder="0" min="0" value="0">
                </div>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select class="form-control" name="kategori_id" id="formKategori">
                    <option value="">-- Pilih Kategori --</option>
                </select>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="3" placeholder="Deskripsi produk..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">💾 Simpan Produk</button>
        </form>
    </div>
</div>

<script src="<?= BASE_URL ?>assets/js/main.js"></script>
<script src="<?= BASE_URL ?>assets/js/admin.js"></script>
<script>
const BASE = '<?= BASE_URL ?>';
loadAdminProducts();
</script>
</body>
</html>
