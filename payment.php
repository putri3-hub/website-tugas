<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$db     = getDB();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Auto-create tabel pembayaran jika belum ada (idempotent migration)
ensurePaymentTable();

// ---- GUARD: Customer endpoints ----
if (in_array($action, ['create', 'confirm_transfer', 'get', 'my_payments'])) {
    if (!isset($_SESSION['pelanggan_id'])) {
        echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
        exit;
    }
    $pelangganId = (int)$_SESSION['pelanggan_id'];
}

// ---- GUARD: Admin endpoints ----
if (in_array($action, ['admin_list', 'admin_confirm', 'admin_reject', 'admin_stats'])) {
    if (!isset($_SESSION['admin_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
}

switch ($action) {

    // ---- BUAT PEMBAYARAN BARU ----
    case 'create':
        $pesananId = (int)($_POST['pesanan_id'] ?? 0);
        $metode    = sanitize($_POST['metode']   ?? '');
        $validMetode = ['transfer_bca','transfer_mandiri','transfer_bri','gopay','ovo','dana','cod'];

        if (!$pesananId || !in_array($metode, $validMetode)) {
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap atau metode tidak valid']); exit;
        }

        $order = $db->query("SELECT * FROM pesanan WHERE id = $pesananId AND pelanggan_id = $pelangganId")->fetch_assoc();
        if (!$order) {
            echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan']); exit;
        }

        // Cek jika sudah ada pembayaran
        $existing = $db->query("SELECT id, status FROM pembayaran WHERE pesanan_id = $pesananId")->fetch_assoc();
        if ($existing) {
            echo json_encode([
                'success'    => false,
                'message'    => 'Pembayaran untuk pesanan ini sudah dibuat',
                'payment_id' => $existing['id'],
                'status'     => $existing['status'],
            ]); exit;
        }

        $jumlah     = (float)$order['total'];
        $kodeUnik   = rand(100, 999);
        $totalBayar = $jumlah + $kodeUnik;

        $db->query("INSERT INTO pembayaran (pesanan_id, metode, jumlah, kode_unik)
                    VALUES ($pesananId, '$metode', $totalBayar, $kodeUnik)");
        $paymentId = $db->insert_id;

        // COD langsung dikonfirmasi
        if ($metode === 'cod') {
            $db->query("UPDATE pembayaran SET status = 'dikonfirmasi' WHERE id = $paymentId");
            $db->query("UPDATE pesanan SET status = 'diproses' WHERE id = $pesananId");
            echo json_encode([
                'success'    => true,
                'message'    => 'Pesanan COD dikonfirmasi! Barang segera diproses.',
                'payment_id' => $paymentId,
                'status'     => 'cod_confirmed',
            ]);
        } else {
            echo json_encode([
                'success'    => true,
                'message'    => 'Pembayaran berhasil dibuat',
                'payment_id' => $paymentId,
                'metode'     => $metode,
                'jumlah'     => $totalBayar,
                'kode_unik'  => $kodeUnik,
                'status'     => 'menunggu',
            ]);
        }
        break;

    // ---- KONFIRMASI TRANSFER (oleh customer) ----
    case 'confirm_transfer':
        $paymentId = (int)($_POST['payment_id'] ?? 0);
        $pay = $db->query("
            SELECT pb.*, ps.pelanggan_id, ps.id as order_id
            FROM pembayaran pb JOIN pesanan ps ON pb.pesanan_id = ps.id
            WHERE pb.id = $paymentId
        ")->fetch_assoc();

        if (!$pay || (int)$pay['pelanggan_id'] !== $pelangganId) {
            echo json_encode(['success' => false, 'message' => 'Pembayaran tidak ditemukan']); exit;
        }
        if ($pay['status'] !== 'menunggu') {
            echo json_encode(['success' => false, 'message' => 'Status pembayaran tidak valid']); exit;
        }

        $db->query("UPDATE pembayaran SET status = 'menunggu_konfirmasi' WHERE id = $paymentId");
        $db->query("UPDATE pesanan SET status = 'diproses' WHERE id = {$pay['order_id']}");
        echo json_encode(['success' => true, 'message' => 'Konfirmasi terkirim! Admin akan verifikasi dalam 1×24 jam.']);
        break;

    // ---- GET DETAIL PEMBAYARAN ----
    case 'get':
        $pesananId = (int)($_GET['pesanan_id'] ?? 0);
        $pay = $db->query("
            SELECT pb.*, ps.total as total_pesanan, ps.status as status_pesanan
            FROM pembayaran pb JOIN pesanan ps ON pb.pesanan_id = ps.id
            WHERE pb.pesanan_id = $pesananId AND ps.pelanggan_id = $pelangganId
        ")->fetch_assoc();
        echo json_encode($pay ?: ['not_found' => true]);
        break;

    // ---- SEMUA PEMBAYARAN MILIK CUSTOMER ----
    case 'my_payments':
        $result = $db->query("
            SELECT pb.pesanan_id, pb.status, pb.metode, pb.jumlah, pb.kode_unik, pb.id
            FROM pembayaran pb JOIN pesanan ps ON pb.pesanan_id = ps.id
            WHERE ps.pelanggan_id = $pelangganId
            ORDER BY pb.created_at DESC
        ");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    // ---- ADMIN: LIST SEMUA PEMBAYARAN ----
    case 'admin_list':
        $status = sanitize($_GET['status'] ?? '');
        $where  = $status ? "AND pb.status = '$status'" : '';
        $result = $db->query("
            SELECT pb.*, ps.id as order_id, pl.nama as pelanggan_nama, pl.email, pl.telepon
            FROM pembayaran pb
            JOIN pesanan ps ON pb.pesanan_id = ps.id
            JOIN pelanggan pl ON ps.pelanggan_id = pl.id
            WHERE 1=1 $where
            ORDER BY pb.created_at DESC
            LIMIT 100
        ");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    // ---- ADMIN: KONFIRMASI PEMBAYARAN ----
    case 'admin_confirm':
        $paymentId = (int)($_POST['payment_id'] ?? 0);
        $pay = $db->query("SELECT * FROM pembayaran WHERE id = $paymentId")->fetch_assoc();
        if (!$pay) { echo json_encode(['success'=>false,'message'=>'Tidak ditemukan']); exit; }
        $db->query("UPDATE pembayaran SET status = 'dikonfirmasi' WHERE id = $paymentId");
        $db->query("UPDATE pesanan SET status = 'diproses' WHERE id = {$pay['pesanan_id']}");
        echo json_encode(['success' => true, 'message' => 'Pembayaran dikonfirmasi, pesanan diproses']);
        break;

    // ---- ADMIN: TOLAK PEMBAYARAN ----
    case 'admin_reject':
        $paymentId = (int)($_POST['payment_id'] ?? 0);
        $catatan   = sanitize($_POST['catatan'] ?? 'Ditolak admin');
        $db->query("UPDATE pembayaran SET status = 'gagal', catatan = '$catatan' WHERE id = $paymentId");
        echo json_encode(['success' => true, 'message' => 'Pembayaran ditolak']);
        break;

    // ---- ADMIN: STATISTIK PEMBAYARAN ----
    case 'admin_stats':
        $total      = $db->query("SELECT COUNT(*) FROM pembayaran")->fetch_row()[0];
        $menunggu   = $db->query("SELECT COUNT(*) FROM pembayaran WHERE status='menunggu'")->fetch_row()[0];
        $verifikasi = $db->query("SELECT COUNT(*) FROM pembayaran WHERE status='menunggu_konfirmasi'")->fetch_row()[0];
        $confirmed  = $db->query("SELECT COUNT(*) FROM pembayaran WHERE status='dikonfirmasi'")->fetch_row()[0];
        $pendapatan = $db->query("SELECT COALESCE(SUM(jumlah),0) FROM pembayaran WHERE status='dikonfirmasi'")->fetch_row()[0];
        echo json_encode([
            'total'        => (int)$total,
            'menunggu'     => (int)$menunggu,
            'verifikasi'   => (int)$verifikasi,
            'dikonfirmasi' => (int)$confirmed,
            'pendapatan'   => (float)$pendapatan,
        ]);
        break;

    default:
        echo json_encode(['error' => 'Action tidak valid']);
}
