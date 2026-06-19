<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['pelanggan_id'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']); exit;
}

$db     = getDB();
$id     = (int)$_SESSION['pelanggan_id'];
$action = $_POST['action'] ?? '';

if ($action === 'update_profile') {
    $nama    = sanitize($_POST['nama']    ?? '');
    $email   = sanitize($_POST['email']   ?? '');
    $telepon = sanitize($_POST['telepon'] ?? '');
    $alamat  = sanitize($_POST['alamat']  ?? '');
    $pwBaru  = $_POST['password_baru']    ?? '';

    if (!$nama || !$email) {
        echo json_encode(['success' => false, 'message' => 'Nama dan email wajib diisi']); exit;
    }

    // Cek email dipakai akun lain
    $check = $db->query("SELECT id FROM pelanggan WHERE email='$email' AND id != $id");
    if ($check->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Email sudah digunakan akun lain']); exit;
    }

    $setClause = "nama='$nama', email='$email', telepon='$telepon', alamat='$alamat'";

    if ($pwBaru) {
        if (strlen($pwBaru) < 6) {
            echo json_encode(['success' => false, 'message' => 'Password baru minimal 6 karakter']); exit;
        }
        $hash       = password_hash($pwBaru, PASSWORD_BCRYPT, ['cost' => 10]);
        $setClause .= ", password='$hash'";
    }

    $db->query("UPDATE pelanggan SET $setClause WHERE id=$id");
    $_SESSION['pelanggan_nama'] = $nama;
    echo json_encode(['success' => true, 'message' => 'Profil berhasil diperbarui']);
} else {
    echo json_encode(['error' => 'Action tidak valid']);
}
