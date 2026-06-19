<?php
/**
 * ToyLand Store — Password Reset Tool
 * =====================================
 * Letakkan file ini di root folder (sejajar index.php)
 * Akses via browser: http://localhost/toystore/reset_password.php
 * HAPUS file ini setelah selesai!
 * =====================================
 */

// Auto-detect config.php
$configPath = __DIR__ . '/includes/config.php';
if (!file_exists($configPath)) {
    die('<div style="font-family:sans-serif;padding:30px;color:red">
        ❌ File includes/config.php tidak ditemukan.<br>
        Pastikan reset_password.php ada di folder root project (sejajar dengan folder includes/).
    </div>');
}
require_once $configPath;

$db      = getDB();
$message = '';
$success = false;

// =============================================
// PROSES FORM SUBMIT
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Reset password admin
    if ($action === 'reset_admin') {
        $newPass = 'admin123';
        // Generate hash LANGSUNG di PHP server ini - paling kompatibel
        $hash = password_hash($newPass, PASSWORD_BCRYPT, ['cost' => 10]);

        // Update atau insert admin
        $db->query("DELETE FROM admins WHERE username = 'admin'");
        $db->query("INSERT INTO admins (username, password, nama, email)
                    VALUES ('admin', '$hash', 'Administrator', 'admin@toyland.com')");

        // Verifikasi
        $row = $db->query("SELECT password FROM admins WHERE username = 'admin'")->fetch_assoc();
        if ($row && password_verify($newPass, $row['password'])) {
            $success = true;
            $message = "✅ Password admin berhasil direset!<br>
                        <b>Username:</b> <code>admin</code><br>
                        <b>Password:</b> <code>admin123</code>";
        } else {
            $message = "❌ Reset gagal. Cek koneksi database.";
        }
    }

    // Reset password pelanggan demo
    if ($action === 'reset_customers') {
        $newPass = 'pelanggan123';
        $hash    = password_hash($newPass, PASSWORD_BCRYPT, ['cost' => 10]);

        $accounts = [
            ['budi123',    'Budi Santoso', 'budi@email.com',  '081234567890', 'Jl. Merdeka No. 10, Jakarta Pusat'],
            ['siti_rahayu','Siti Rahayu',  'siti@email.com',  '082345678901', 'Jl. Sudirman No. 45, Bandung'],
        ];

        $done = 0;
        foreach ($accounts as [$u, $n, $e, $t, $a]) {
            $db->query("DELETE FROM pelanggan WHERE username = '$u'");
            $db->query("INSERT INTO pelanggan (username, password, nama, email, telepon, alamat)
                        VALUES ('$u','$hash','$n','$e','$t','$a')");
            $row = $db->query("SELECT password FROM pelanggan WHERE username = '$u'")->fetch_assoc();
            if ($row && password_verify($newPass, $row['password'])) $done++;
        }

        if ($done === count($accounts)) {
            $success = true;
            $message = "✅ Password pelanggan demo berhasil direset!<br>
                        <b>Username:</b> <code>budi123</code> / <code>siti_rahayu</code><br>
                        <b>Password:</b> <code>pelanggan123</code>";
        } else {
            $message = "❌ Reset gagal sebagian ($done/" . count($accounts) . "). Cek koneksi database.";
        }
    }

    // Reset semua sekaligus
    if ($action === 'reset_all') {
        // Reset admin
        $adminPass = 'admin123';
        $adminHash = password_hash($adminPass, PASSWORD_BCRYPT, ['cost' => 10]);
        $db->query("DELETE FROM admins WHERE username = 'admin'");
        $db->query("INSERT INTO admins (username, password, nama, email)
                    VALUES ('admin', '$adminHash', 'Administrator', 'admin@toyland.com')");

        // Reset pelanggan
        $custPass = 'pelanggan123';
        $custHash = password_hash($custPass, PASSWORD_BCRYPT, ['cost' => 10]);
        $accounts = [
            ['budi123',    'Budi Santoso', 'budi@email.com',  '081234567890', 'Jl. Merdeka No. 10, Jakarta Pusat'],
            ['siti_rahayu','Siti Rahayu',  'siti@email.com',  '082345678901', 'Jl. Sudirman No. 45, Bandung'],
        ];
        foreach ($accounts as [$u, $n, $e, $t, $a]) {
            $db->query("DELETE FROM pelanggan WHERE username = '$u'");
            $db->query("INSERT INTO pelanggan (username, password, nama, email, telepon, alamat)
                        VALUES ('$u','$custHash','$n','$e','$t','$a')");
        }

        // Verifikasi semua
        $adminRow = $db->query("SELECT password FROM admins WHERE username='admin'")->fetch_assoc();
        $budiRow  = $db->query("SELECT password FROM pelanggan WHERE username='budi123'")->fetch_assoc();
        $adminOK  = $adminRow && password_verify($adminPass, $adminRow['password']);
        $custOK   = $budiRow  && password_verify($custPass,  $budiRow['password']);

        if ($adminOK && $custOK) {
            $success = true;
            $message = "✅ Semua password berhasil direset dan diverifikasi!";
        } else {
            $message = "⚠️ Reset selesai tapi verifikasi gagal. Admin: " .
                       ($adminOK ? '✅' : '❌') . " | Pelanggan: " . ($custOK ? '✅' : '❌');
        }
    }
}

// Cek status saat ini
$adminRow  = $db->query("SELECT id, username, nama FROM admins WHERE username='admin'")->fetch_assoc();
$custCount = $db->query("SELECT COUNT(*) FROM pelanggan WHERE username IN ('budi123','siti_rahayu')")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password - ToyLand Store</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Nunito',sans-serif;background:linear-gradient(135deg,#1A1A2E,#16213E);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
.wrap{width:100%;max-width:520px}
.card{background:white;border-radius:24px;padding:36px;box-shadow:0 30px 80px rgba(0,0,0,.45);border-top:5px solid #FF6B35}
.logo{text-align:center;font-size:3rem;margin-bottom:8px}
h1{font-family:'Fredoka One',cursive;font-size:1.9rem;color:#1A1A2E;text-align:center;margin-bottom:4px}
.sub{color:#718096;text-align:center;font-size:.88rem;margin-bottom:28px}

.status-box{background:#F9FAFB;border-radius:14px;padding:16px 18px;margin-bottom:22px;font-size:.88rem}
.status-row{display:flex;align-items:center;justify-content:space-between;padding:7px 0;border-bottom:1px solid #E5E7EB}
.status-row:last-child{border:none;padding-bottom:0}
.status-label{color:#718096;font-weight:700}
.status-val{font-weight:800;color:#1A1A2E}

.msg{border-radius:14px;padding:14px 18px;margin-bottom:22px;font-size:.9rem;line-height:1.7}
.msg.ok{background:#D1FAE5;border:1px solid #6EE7B7;color:#065F46}
.msg.err{background:#FEE2E2;border:1px solid #FECACA;color:#991B1B}

.btn-group{display:flex;flex-direction:column;gap:10px;margin-bottom:20px}
.btn{display:block;width:100%;padding:14px 20px;border:none;border-radius:50px;
     font-family:'Nunito',sans-serif;font-weight:800;font-size:.95rem;
     cursor:pointer;text-align:center;text-decoration:none;transition:transform .15s,box-shadow .15s}
.btn:hover{transform:translateY(-2px)}
.btn-primary{background:linear-gradient(135deg,#FF6B35,#E85520);color:white;box-shadow:0 4px 15px rgba(255,107,53,.4)}
.btn-primary:hover{box-shadow:0 8px 25px rgba(255,107,53,.5)}
.btn-blue{background:linear-gradient(135deg,#3B82F6,#1D4ED8);color:white;box-shadow:0 4px 15px rgba(59,130,246,.4)}
.btn-blue:hover{box-shadow:0 8px 25px rgba(59,130,246,.5)}
.btn-dark{background:linear-gradient(135deg,#0F3460,#16213E);color:white;box-shadow:0 4px 15px rgba(15,52,96,.4)}
.btn-dark:hover{box-shadow:0 8px 25px rgba(15,52,96,.5)}
.btn-green{background:linear-gradient(135deg,#10B981,#059669);color:white;box-shadow:0 4px 15px rgba(16,185,129,.4)}
.btn-green:hover{box-shadow:0 8px 25px rgba(16,185,129,.5)}

.creds{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px}
.cred-card{border-radius:14px;padding:14px;font-size:.83rem}
.cred-card.admin{background:linear-gradient(135deg,#EFF6FF,#DBEAFE);border:1px solid #93C5FD}
.cred-card.cust{background:linear-gradient(135deg,#F0FDF4,#DCFCE7);border:1px solid #86EFAC}
.cred-card strong{display:block;margin-bottom:6px;color:#1A1A2E;font-size:.88rem}
code{background:rgba(255,107,53,.12);color:#E85520;padding:2px 8px;border-radius:6px;font-family:monospace;font-weight:700}

.warn{background:#FFF7ED;border:2px solid #FED7AA;border-radius:14px;padding:14px 18px;font-size:.82rem;color:#92400E;line-height:1.6;margin-top:4px}
.warn strong{display:block;margin-bottom:4px}

.divider{height:1px;background:#E5E7EB;margin:18px 0}
.section-lbl{font-size:.73rem;font-weight:800;text-transform:uppercase;letter-spacing:.08em;color:#A0AEC0;margin-bottom:10px}
</style>
</head>
<body>
<div class="wrap">
<div class="card">
    <div class="logo">🔑</div>
    <h1>Reset Password</h1>
    <p class="sub">ToyLand Store — Alat reset password akun demo</p>

    <?php if ($message): ?>
    <div class="msg <?= $success ? 'ok' : 'err' ?>"><?= $message ?></div>
    <?php endif; ?>

    <!-- Status akun saat ini -->
    <div class="section-lbl">Status Database</div>
    <div class="status-box">
        <div class="status-row">
            <span class="status-label">Akun Admin</span>
            <span class="status-val">
                <?= $adminRow ? '✅ Ada (' . htmlspecialchars($adminRow['nama']) . ')' : '❌ Belum ada' ?>
            </span>
        </div>
        <div class="status-row">
            <span class="status-label">Akun Pelanggan Demo</span>
            <span class="status-val"><?= $custCount ?>/2 akun ditemukan</span>
        </div>
        <div class="status-row">
            <span class="status-label">Database</span>
            <span class="status-val" style="color:#10B981">✅ Terhubung (<?= DB_NAME ?>)</span>
        </div>
    </div>

    <!-- Tombol reset -->
    <div class="section-lbl">Pilih Aksi</div>
    <div class="btn-group">
        <form method="POST">
            <input type="hidden" name="action" value="reset_all">
            <button type="submit" class="btn btn-primary">
                🔄 Reset Semua Password (Rekomendasi)
            </button>
        </form>
        <form method="POST">
            <input type="hidden" name="action" value="reset_admin">
            <button type="submit" class="btn btn-dark">⚙️ Reset Password Admin Saja</button>
        </form>
        <form method="POST">
            <input type="hidden" name="action" value="reset_customers">
            <button type="submit" class="btn btn-blue">👥 Reset Password Pelanggan Saja</button>
        </form>
    </div>

    <!-- Kredensial -->
    <div class="divider"></div>
    <div class="section-lbl">Kredensial Setelah Reset</div>
    <div class="creds">
        <div class="cred-card admin">
            <strong>⚙️ Admin</strong>
            Username: <code>admin</code><br>
            Password: <code>admin123</code>
        </div>
        <div class="cred-card cust">
            <strong>👤 Pelanggan</strong>
            Username: <code>budi123</code><br>
            Password: <code>pelanggan123</code>
        </div>
    </div>

    <!-- Aksi navigasi -->
    <div class="btn-group">
        <a href="admin/login.php" class="btn btn-green">🚀 Login Admin Sekarang →</a>
    </div>

    <div class="warn">
        <strong>⚠️ Keamanan — Hapus file ini setelah selesai!</strong>
        File <code>reset_password.php</code> harus dihapus dari server setelah digunakan
        karena memiliki akses penuh ke database.
    </div>
</div>
</div>
</body>
</html>
