<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$db     = getDB();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    // ---- LOGIN PELANGGAN ----
    case 'login_customer':
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$username || !$password) {
            echo json_encode(['success' => false, 'message' => 'Username dan password wajib diisi']);
            exit;
        }

        $result = $db->query("SELECT * FROM pelanggan WHERE username = '$username' OR email = '$username' LIMIT 1");
        $user   = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['pelanggan_id']       = $user['id'];
            $_SESSION['pelanggan_nama']     = $user['nama'];
            $_SESSION['pelanggan_username'] = $user['username'];
            // FIX: return absolute URL so JS redirect works regardless of server setup
            echo json_encode([
                'success'  => true,
                'message'  => 'Login berhasil! Selamat datang, ' . $user['nama'],
                'redirect' => BASE_URL . 'customer/home.php',
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Username atau password salah']);
        }
        break;

    // ---- LOGIN ADMIN ----
    case 'login_admin':
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$username || !$password) {
            echo json_encode(['success' => false, 'message' => 'Username dan password wajib diisi']);
            exit;
        }

        $result = $db->query("SELECT * FROM admins WHERE username = '$username' LIMIT 1");
        $admin  = $result->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_nama']     = $admin['nama'];
            $_SESSION['admin_username'] = $admin['username'];
            // FIX: absolute URL
            echo json_encode([
                'success'  => true,
                'message'  => 'Login admin berhasil!',
                'redirect' => BASE_URL . 'admin/dashboard.php',
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Username atau password salah']);
        }
        break;

    // ---- REGISTER PELANGGAN ----
    case 'register':
        $nama     = sanitize($_POST['nama']     ?? '');
        $username = sanitize($_POST['username'] ?? '');
        $email    = sanitize($_POST['email']    ?? '');
        $password = $_POST['password']          ?? '';
        $telepon  = sanitize($_POST['telepon']  ?? '');
        $alamat   = sanitize($_POST['alamat']   ?? '');

        if (!$nama || !$username || !$email || !$password) {
            echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
            exit;
        }
        if (strlen($password) < 6) {
            echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter']);
            exit;
        }

        $check = $db->query("SELECT id FROM pelanggan WHERE username = '$username' OR email = '$email'");
        if ($check->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Username atau email sudah digunakan']);
            exit;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
        $db->query("INSERT INTO pelanggan (nama, username, email, password, telepon, alamat)
                    VALUES ('$nama','$username','$email','$hash','$telepon','$alamat')");

        if ($db->affected_rows > 0) {
            $_SESSION['pelanggan_id']       = $db->insert_id;
            $_SESSION['pelanggan_nama']     = $nama;
            $_SESSION['pelanggan_username'] = $username;
            // FIX: absolute URL
            echo json_encode([
                'success'  => true,
                'message'  => 'Registrasi berhasil! Selamat datang, ' . $nama,
                'redirect' => BASE_URL . 'customer/home.php',
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Registrasi gagal, coba lagi']);
        }
        break;

    // ---- LOGOUT ----
    case 'logout':
        session_destroy();
        $role = $_GET['role'] ?? 'customer';
        // FIX: absolute URL for logout redirect
        $redirect = ($role === 'admin')
            ? BASE_URL . 'admin/login.php'
            : BASE_URL . 'customer/login.php';
        echo json_encode(['success' => true, 'redirect' => $redirect]);
        break;

    // ---- CEK SESSION ----
    case 'check':
        echo json_encode([
            'customer' => isset($_SESSION['pelanggan_id'])
                ? ['id' => $_SESSION['pelanggan_id'], 'nama' => $_SESSION['pelanggan_nama']]
                : null,
            'admin' => isset($_SESSION['admin_id'])
                ? ['id' => $_SESSION['admin_id'], 'nama' => $_SESSION['admin_nama']]
                : null,
        ]);
        break;

    default:
        echo json_encode(['error' => 'Action tidak valid']);
}
