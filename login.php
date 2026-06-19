<?php
require_once '../includes/config.php';
if (isset($_SESSION['admin_id'])) redirect('admin/dashboard.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - ToyLand Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/auth.css">
</head>
<body class="auth-body">
    <div class="auth-bg">
        <div class="auth-shapes">
            <div class="shape s1">⚙️</div>
            <div class="shape s2">📊</div>
            <div class="shape s3">🛒</div>
            <div class="shape s4">📦</div>
            <div class="shape s5">💳</div>
            <div class="shape s6">📋</div>
        </div>
    </div>

    <div class="auth-wrapper">
        <a href="<?= BASE_URL ?>" class="back-btn">← Kembali ke Beranda</a>

        <div class="auth-card admin-variant" id="authCard">
            <div class="auth-header">
                <div class="auth-icon">⚙️</div>
                <h1>Panel Admin</h1>
                <p>Masuk ke dashboard administrator ToyLand Store</p>
            </div>

            <div id="adminAlert"></div>

            <form id="adminLoginForm" novalidate>
                <div class="form-group">
                    <label>Username Admin</label>
                    <div class="input-wrap">
                        <span class="input-icon">👤</span>
                        <input type="text" class="form-control" name="username" id="adminUsername"
                               placeholder="Masukkan username admin" required autocomplete="username">
                    </div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrap">
                        <span class="input-icon">🔐</span>
                        <input type="password" class="form-control" name="password" id="adminPassword"
                               placeholder="Masukkan password" required autocomplete="current-password">
                        <button type="button" class="toggle-pw" onclick="togglePw()">👁️</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg" id="loginBtn"
                        style="background:linear-gradient(135deg,#0F3460,#16213E);box-shadow:0 4px 15px rgba(15,52,96,0.4)">
                    <span class="btn-text">🔐 Masuk ke Dashboard</span>
                    <span class="btn-loader" style="display:none">⌛ Memverifikasi...</span>
                </button>
            </form>

            <div class="demo-info" style="background:linear-gradient(135deg,#EFF6FF,#DBEAFE);border-color:#93C5FD;color:#1E40AF">
                <strong>🧪 Demo Admin:</strong> username: <code>admin</code> | password: <code>admin123</code>
            </div>

            <div class="auth-switch" style="margin-top:20px">
                Anda pelanggan?
                <a href="<?= BASE_URL ?>customer/login.php" class="link-btn" style="color:#0F3460">Login sebagai Pelanggan →</a>
            </div>
        </div>
    </div>

    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
    <script>
    function togglePw() {
        const input = document.getElementById('adminPassword');
        const btn   = document.querySelector('.toggle-pw');
        if (input.type === 'password') { input.type = 'text'; btn.textContent = '🙈'; }
        else { input.type = 'password'; btn.textContent = '👁️'; }
    }

    document.getElementById('adminLoginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('loginBtn');
        btn.querySelector('.btn-text').style.display   = 'none';
        btn.querySelector('.btn-loader').style.display = 'inline';
        btn.disabled = true;

        const fd = new FormData(e.target);
        fd.append('action', 'login_admin');

        try {
            const res  = await fetch('<?= BASE_URL ?>api/auth.php', { method: 'POST', body: fd });
            const data = await res.json();
            const alert = document.getElementById('adminAlert');

            if (data.success) {
                alert.innerHTML = `<div class="alert alert-success">✅ ${data.message}</div>`;
                setTimeout(() => window.location.href = data.redirect, 900);
            } else {
                alert.innerHTML = `<div class="alert alert-error">❌ ${data.message}</div>`;
                document.getElementById('authCard').classList.add('shake');
                setTimeout(() => document.getElementById('authCard').classList.remove('shake'), 500);
                btn.querySelector('.btn-text').style.display   = 'inline';
                btn.querySelector('.btn-loader').style.display = 'none';
                btn.disabled = false;
            }
        } catch {
            document.getElementById('adminAlert').innerHTML = '<div class="alert alert-error">❌ Koneksi gagal</div>';
            btn.disabled = false;
        }
    });
    </script>
</body>
</html>
