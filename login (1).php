<?php
require_once '../includes/config.php';
if (isset($_SESSION['pelanggan_id'])) redirect('customer/home.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelanggan - ToyLand Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/auth.css">
</head>
<body class="auth-body">
    <div class="auth-bg">
        <div class="auth-shapes">
            <div class="shape s1">🧸</div>
            <div class="shape s2">🚀</div>
            <div class="shape s3">🎮</div>
            <div class="shape s4">🏎️</div>
            <div class="shape s5">🎯</div>
            <div class="shape s6">🧩</div>
        </div>
    </div>

    <div class="auth-wrapper">
        <a href="<?= BASE_URL ?>" class="back-btn">← Kembali ke Beranda</a>

        <div class="auth-card" id="authCard">
            <!-- LOGIN PANEL -->
            <div class="auth-panel" id="loginPanel">
                <div class="auth-header">
                    <div class="auth-icon">👨‍👩‍👧‍👦</div>
                    <h1>Selamat Datang!</h1>
                    <p>Masuk ke akun pelanggan ToyLand kamu</p>
                </div>
                <div id="loginAlert"></div>
                <form id="loginForm" novalidate>
                    <div class="form-group">
                        <label>Username / Email</label>
                        <div class="input-wrap">
                            <span class="input-icon">👤</span>
                            <input type="text" class="form-control" id="loginUsername" name="username"
                                   placeholder="Masukkan username atau email" required autocomplete="username">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-wrap">
                            <span class="input-icon">🔑</span>
                            <input type="password" class="form-control" id="loginPassword" name="password"
                                   placeholder="Masukkan password" required autocomplete="current-password">
                            <button type="button" class="toggle-pw" onclick="togglePassword('loginPassword', this)">👁️</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg" id="loginBtn">
                        <span class="btn-text">Masuk Sekarang</span>
                        <span class="btn-loader" style="display:none">⌛ Loading...</span>
                    </button>
                </form>

                <div class="auth-divider"><span>atau</span></div>
                <div class="auth-switch">
                    Belum punya akun?
                    <button class="link-btn" onclick="switchPanel('register')">Daftar Sekarang →</button>
                </div>
                <div class="demo-info">
                    <strong>🧪 Demo Login:</strong> username: <code>budi123</code> | password: <code>pelanggan123</code>
                </div>
            </div>

            <!-- REGISTER PANEL -->
            <div class="auth-panel" id="registerPanel" style="display:none">
                <div class="auth-header">
                    <div class="auth-icon">🎉</div>
                    <h1>Buat Akun Baru</h1>
                    <p>Daftar dan mulai berbelanja mainan favoritmu!</p>
                </div>
                <div id="registerAlert"></div>
                <form id="registerForm" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nama Lengkap *</label>
                            <div class="input-wrap">
                                <span class="input-icon">📝</span>
                                <input type="text" class="form-control" name="nama" placeholder="Nama lengkap" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Username *</label>
                            <div class="input-wrap">
                                <span class="input-icon">👤</span>
                                <input type="text" class="form-control" name="username" placeholder="Username unik" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <div class="input-wrap">
                            <span class="input-icon">✉️</span>
                            <input type="email" class="form-control" name="email" placeholder="email@contoh.com" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Password *</label>
                            <div class="input-wrap">
                                <span class="input-icon">🔑</span>
                                <input type="password" class="form-control" id="regPassword" name="password"
                                       placeholder="Min. 6 karakter" required>
                                <button type="button" class="toggle-pw" onclick="togglePassword('regPassword', this)">👁️</button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>No. Telepon</label>
                            <div class="input-wrap">
                                <span class="input-icon">📱</span>
                                <input type="tel" class="form-control" name="telepon" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <div class="input-wrap">
                            <span class="input-icon">📍</span>
                            <textarea class="form-control" name="alamat" placeholder="Alamat lengkap pengiriman" rows="2"></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg" id="registerBtn">
                        <span class="btn-text">🎉 Daftar Sekarang</span>
                        <span class="btn-loader" style="display:none">⌛ Loading...</span>
                    </button>
                </form>
                <div class="auth-switch">
                    Sudah punya akun?
                    <button class="link-btn" onclick="switchPanel('login')">← Masuk</button>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
    <script>
    function switchPanel(to) {
        const card = document.getElementById('authCard');
        card.style.animation = 'none';
        card.offsetHeight;
        card.style.animation = 'flipIn 0.4s ease';
        document.getElementById('loginPanel').style.display    = to === 'login'    ? 'block' : 'none';
        document.getElementById('registerPanel').style.display = to === 'register' ? 'block' : 'none';
    }

    function togglePassword(id, btn) {
        const input = document.getElementById(id);
        if (input.type === 'password') { input.type = 'text'; btn.textContent = '🙈'; }
        else { input.type = 'password'; btn.textContent = '👁️'; }
    }

    function showAlert(id, message, type) {
        const el = document.getElementById(id);
        el.innerHTML = `<div class="alert alert-${type}">${type === 'success' ? '✅' : '❌'} ${message}</div>`;
        setTimeout(() => el.innerHTML = '', 4000);
    }

    // Login
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('loginBtn');
        btn.querySelector('.btn-text').style.display  = 'none';
        btn.querySelector('.btn-loader').style.display = 'inline';
        btn.disabled = true;

        const fd = new FormData(e.target);
        fd.append('action', 'login_customer');

        try {
            const res  = await fetch('<?= BASE_URL ?>api/auth.php', { method: 'POST', body: fd });
            const data = await res.json();
            if (data.success) {
                showAlert('loginAlert', data.message, 'success');
                setTimeout(() => window.location.href = data.redirect, 900);
            } else {
                showAlert('loginAlert', data.message, 'error');
                document.getElementById('authCard').classList.add('shake');
                setTimeout(() => document.getElementById('authCard').classList.remove('shake'), 500);
                btn.querySelector('.btn-text').style.display   = 'inline';
                btn.querySelector('.btn-loader').style.display = 'none';
                btn.disabled = false;
            }
        } catch {
            showAlert('loginAlert', 'Koneksi gagal, coba lagi', 'error');
            btn.disabled = false;
        }
    });

    // Register
    document.getElementById('registerForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('registerBtn');
        btn.querySelector('.btn-text').style.display   = 'none';
        btn.querySelector('.btn-loader').style.display = 'inline';
        btn.disabled = true;

        const fd = new FormData(e.target);
        fd.append('action', 'register');

        try {
            const res  = await fetch('<?= BASE_URL ?>api/auth.php', { method: 'POST', body: fd });
            const data = await res.json();
            if (data.success) {
                showAlert('registerAlert', data.message, 'success');
                setTimeout(() => window.location.href = data.redirect, 900);
            } else {
                showAlert('registerAlert', data.message, 'error');
                btn.querySelector('.btn-text').style.display   = 'inline';
                btn.querySelector('.btn-loader').style.display = 'none';
                btn.disabled = false;
            }
        } catch {
            showAlert('registerAlert', 'Koneksi gagal, coba lagi', 'error');
            btn.disabled = false;
        }
    });
    </script>
</body>
</html>
