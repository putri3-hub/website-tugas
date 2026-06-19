<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$db     = getDB();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ---- ADMIN: UPDATE STATUS PESANAN ----
if ($action === 'update_status') {
    if (!isset($_SESSION['admin_id'])) { echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit; }
    $id     = (int)($_POST['id']     ?? 0);
    $status = sanitize($_POST['status'] ?? '');
    $valid  = ['menunggu','diproses','dikirim','selesai','dibatalkan'];
    if (!in_array($status, $valid)) { echo json_encode(['success'=>false,'message'=>'Status tidak valid']); exit; }
    $db->query("UPDATE pesanan SET status='$status' WHERE id=$id");
    echo json_encode(['success'=>true,'message'=>'Status pesanan diperbarui']);
    exit;
}

// ---- ADMIN: LIST SEMUA PESANAN ----
if ($action === 'admin_list') {
    if (!isset($_SESSION['admin_id'])) { echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit; }
    $status = sanitize($_GET['status'] ?? '');
    $where  = $status ? "WHERE o.status='$status'" : '';
    $result = $db->query("
        SELECT o.*, p.nama as pelanggan_nama, p.telepon
        FROM pesanan o
        JOIN pelanggan p ON o.pelanggan_id = p.id
        $where
        ORDER BY o.created_at DESC
        LIMIT 100
    ");
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));
    exit;
}

// ---- ADMIN: STATISTIK DASHBOARD ----
if ($action === 'stats') {
    if (!isset($_SESSION['admin_id'])) { echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit; }
    $totalPesanan   = $db->query("SELECT COUNT(*) FROM pesanan")->fetch_row()[0];
    $totalPendapatan = $db->query("SELECT COALESCE(SUM(total),0) FROM pesanan WHERE status='selesai'")->fetch_row()[0];
    $totalPelanggan = $db->query("SELECT COUNT(*) FROM pelanggan")->fetch_row()[0];
    $totalProduk    = $db->query("SELECT COUNT(*) FROM produk")->fetch_row()[0];
    $pesananBaru    = $db->query("SELECT COUNT(*) FROM pesanan WHERE status='menunggu'")->fetch_row()[0];
    $recentOrders   = $db->query("
        SELECT o.id, o.total, o.status, o.created_at, p.nama as pelanggan_nama
        FROM pesanan o JOIN pelanggan p ON o.pelanggan_id=p.id
        ORDER BY o.created_at DESC LIMIT 5
    ")->fetch_all(MYSQLI_ASSOC);
    echo json_encode([
        'total_pesanan'    => (int)$totalPesanan,
        'total_pendapatan' => (float)$totalPendapatan,
        'total_pelanggan'  => (int)$totalPelanggan,
        'total_produk'     => (int)$totalProduk,
        'pesanan_baru'     => (int)$pesananBaru,
        'recent_orders'    => $recentOrders,
    ]);
    exit;
}

// ---- CUSTOMER: DAFTAR PESANAN SAYA ----
if ($action === 'my_orders') {
    if (!isset($_SESSION['pelanggan_id'])) { echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit; }
    $pid    = (int)$_SESSION['pelanggan_id'];
    $result = $db->query("SELECT * FROM pesanan WHERE pelanggan_id=$pid ORDER BY created_at DESC");
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));
    exit;
}

// ---- CUSTOMER/ADMIN: DETAIL ITEM PESANAN ----
if ($action === 'detail') {
    $id     = (int)($_GET['id'] ?? 0);
    $result = $db->query("
        SELECT dp.*, p.nama as produk_nama, k.nama as kategori_nama
        FROM detail_pesanan dp
        JOIN produk p ON dp.produk_id = p.id
        LEFT JOIN kategori k ON p.kategori_id = k.id
        WHERE dp.pesanan_id = $id
    ");
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));
    exit;
}

echo json_encode(['error' => 'Action tidak valid']);
