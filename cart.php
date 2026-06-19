<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['pelanggan_id'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu', 'login_required' => true]);
    exit;
}

$db          = getDB();
$action      = $_POST['action'] ?? $_GET['action'] ?? '';
$pelangganId = (int)$_SESSION['pelanggan_id'];

switch ($action) {

    // Tambah produk ke keranjang
    case 'add':
        $produkId = (int)($_POST['produk_id'] ?? 0);
        $jumlah   = max(1, (int)($_POST['jumlah'] ?? 1));

        $produk = $db->query("SELECT stok FROM produk WHERE id = $produkId")->fetch_assoc();
        if (!$produk) {
            echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']); exit;
        }
        if ($produk['stok'] < $jumlah) {
            echo json_encode(['success' => false, 'message' => 'Stok tidak cukup']); exit;
        }

        $existing = $db->query("SELECT id, jumlah FROM keranjang WHERE pelanggan_id=$pelangganId AND produk_id=$produkId")->fetch_assoc();
        if ($existing) {
            $newJumlah = $existing['jumlah'] + $jumlah;
            if ($newJumlah > $produk['stok']) {
                echo json_encode(['success' => false, 'message' => 'Melebihi stok yang tersedia']); exit;
            }
            $db->query("UPDATE keranjang SET jumlah=$newJumlah WHERE id={$existing['id']}");
        } else {
            $db->query("INSERT INTO keranjang (pelanggan_id, produk_id, jumlah) VALUES ($pelangganId, $produkId, $jumlah)");
        }

        $count = $db->query("SELECT SUM(jumlah) as total FROM keranjang WHERE pelanggan_id=$pelangganId")->fetch_assoc()['total'];
        echo json_encode(['success' => true, 'message' => 'Produk ditambahkan ke keranjang!', 'cart_count' => (int)$count]);
        break;

    // Daftar isi keranjang
    case 'list':
        $result = $db->query("
            SELECT k.id, k.jumlah, p.id as produk_id, p.nama, p.harga, p.stok, p.gambar, ka.nama as kategori_nama
            FROM keranjang k
            JOIN produk p ON k.produk_id = p.id
            LEFT JOIN kategori ka ON p.kategori_id = ka.id
            WHERE k.pelanggan_id = $pelangganId
        ");
        $items = $result->fetch_all(MYSQLI_ASSOC);
        $total = array_sum(array_map(fn($i) => $i['harga'] * $i['jumlah'], $items));
        echo json_encode(['items' => $items, 'total' => $total, 'count' => count($items)]);
        break;

    // Update jumlah item
    case 'update':
        $id     = (int)($_POST['id']     ?? 0);
        $jumlah = max(1, (int)($_POST['jumlah'] ?? 1));
        $item   = $db->query("SELECT k.id, p.stok FROM keranjang k JOIN produk p ON k.produk_id=p.id WHERE k.id=$id AND k.pelanggan_id=$pelangganId")->fetch_assoc();
        if (!$item) { echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan']); exit; }
        if ($jumlah > $item['stok']) { echo json_encode(['success' => false, 'message' => 'Melebihi stok tersedia']); exit; }
        $db->query("UPDATE keranjang SET jumlah=$jumlah WHERE id=$id");
        echo json_encode(['success' => true, 'message' => 'Jumlah diperbarui']);
        break;

    // Hapus item dari keranjang
    case 'remove':
        $id = (int)($_POST['id'] ?? 0);
        $db->query("DELETE FROM keranjang WHERE id=$id AND pelanggan_id=$pelangganId");
        $count = $db->query("SELECT SUM(jumlah) as total FROM keranjang WHERE pelanggan_id=$pelangganId")->fetch_assoc()['total'];
        echo json_encode(['success' => true, 'message' => 'Item dihapus dari keranjang', 'cart_count' => (int)$count]);
        break;

    // Hitung total item di keranjang
    case 'count':
        $count = $db->query("SELECT SUM(jumlah) as total FROM keranjang WHERE pelanggan_id=$pelangganId")->fetch_assoc()['total'];
        echo json_encode(['count' => (int)$count]);
        break;

    // Checkout - buat pesanan baru
    case 'checkout':
        $alamat  = sanitize($_POST['alamat']  ?? '');
        $catatan = sanitize($_POST['catatan'] ?? '');

        if (!$alamat) {
            echo json_encode(['success' => false, 'message' => 'Alamat pengiriman wajib diisi']); exit;
        }

        $items = $db->query("
            SELECT k.jumlah, p.id as pid, p.harga, p.stok, p.nama
            FROM keranjang k JOIN produk p ON k.produk_id=p.id
            WHERE k.pelanggan_id=$pelangganId
        ")->fetch_all(MYSQLI_ASSOC);

        if (!$items) {
            echo json_encode(['success' => false, 'message' => 'Keranjang kosong']); exit;
        }

        $total = array_sum(array_map(fn($i) => $i['harga'] * $i['jumlah'], $items));

        // Validasi stok semua item
        foreach ($items as $item) {
            if ($item['jumlah'] > $item['stok']) {
                echo json_encode(['success' => false, 'message' => "Stok {$item['nama']} tidak cukup"]); exit;
            }
        }

        // Buat pesanan
        $db->query("INSERT INTO pesanan (pelanggan_id, total, alamat_pengiriman, catatan)
                    VALUES ($pelangganId, $total, '$alamat', '$catatan')");
        $pesananId = $db->insert_id;

        // Detail pesanan + kurangi stok
        foreach ($items as $item) {
            $db->query("INSERT INTO detail_pesanan (pesanan_id, produk_id, jumlah, harga_satuan)
                        VALUES ($pesananId, {$item['pid']}, {$item['jumlah']}, {$item['harga']})");
            $db->query("UPDATE produk SET stok=stok-{$item['jumlah']}, terjual=terjual+{$item['jumlah']} WHERE id={$item['pid']}");
        }

        // Kosongkan keranjang
        $db->query("DELETE FROM keranjang WHERE pelanggan_id=$pelangganId");

        echo json_encode([
            'success'    => true,
            'message'    => 'Pesanan berhasil dibuat!',
            'pesanan_id' => $pesananId,
        ]);
        break;

    default:
        echo json_encode(['error' => 'Action tidak valid']);
}
