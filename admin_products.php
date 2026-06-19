<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$db     = getDB();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    case 'list':
        $result = $db->query("
            SELECT p.*, k.nama as kategori_nama
            FROM produk p
            LEFT JOIN kategori k ON p.kategori_id=k.id
            ORDER BY p.created_at DESC
        ");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    case 'add':
        $nama       = sanitize($_POST['nama']       ?? '');
        $deskripsi  = sanitize($_POST['deskripsi']  ?? '');
        $harga      = (float)($_POST['harga']       ?? 0);
        $stok       = (int)($_POST['stok']          ?? 0);
        $kategoriId = (int)($_POST['kategori_id']   ?? 0);

        if (!$nama || !$harga) {
            echo json_encode(['success' => false, 'message' => 'Nama dan harga wajib diisi']); exit;
        }

        $katVal = $kategoriId > 0 ? $kategoriId : 'NULL';
        $db->query("INSERT INTO produk (nama, deskripsi, harga, stok, kategori_id)
                    VALUES ('$nama','$deskripsi',$harga,$stok,$katVal)");
        echo json_encode(['success' => true, 'message' => 'Produk berhasil ditambahkan', 'id' => $db->insert_id]);
        break;

    case 'edit':
        $id         = (int)($_POST['id']          ?? 0);
        $nama       = sanitize($_POST['nama']       ?? '');
        $deskripsi  = sanitize($_POST['deskripsi']  ?? '');
        $harga      = (float)($_POST['harga']       ?? 0);
        $stok       = (int)($_POST['stok']          ?? 0);
        $kategoriId = (int)($_POST['kategori_id']   ?? 0);

        if (!$nama || !$harga) {
            echo json_encode(['success' => false, 'message' => 'Nama dan harga wajib diisi']); exit;
        }

        $katVal = $kategoriId > 0 ? $kategoriId : 'NULL';
        $db->query("UPDATE produk
                    SET nama='$nama', deskripsi='$deskripsi', harga=$harga, stok=$stok, kategori_id=$katVal
                    WHERE id=$id");
        echo json_encode(['success' => true, 'message' => 'Produk berhasil diperbarui']);
        break;

    case 'delete':
        $id = (int)($_POST['id'] ?? 0);
        $db->query("DELETE FROM produk WHERE id=$id");
        echo json_encode(['success' => true, 'message' => 'Produk berhasil dihapus']);
        break;

    case 'get':
        $id     = (int)($_GET['id'] ?? 0);
        $result = $db->query("SELECT * FROM produk WHERE id=$id");
        $p      = $result->fetch_assoc();
        echo json_encode($p ?: ['error' => 'Produk tidak ditemukan']);
        break;

    default:
        echo json_encode(['error' => 'Action tidak valid']);
}
