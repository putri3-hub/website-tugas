<?php
require_once '../includes/config.php';
requireLogin('customer');
$db   = getDB();
$id   = (int)$_SESSION['pelanggan_id'];
$user = $db->query("SELECT * FROM pelanggan WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - ToyLand Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/shop.css">
    <style>
        .profile-page  { max-width: 620px; margin: 40px auto; padding: 0 24px 60px; }
        .profile-card  { background: white; border-radius: var(--radius-lg); padding: 36px; box-shadow: var(--shadow); }
        .profile-header { text-align: center; margin-bottom: 32px; }
        .profile-avatar { font-size: 5rem; margin-bottom: 12px; }
        .profile-name   { font-family: var(--font-display); font-size: 1.8rem; color: var(--dark); }
        .profile-username { color: var(--text-light); font-weight: 700; margin-top: 4px; }
        .section-divider {
            border: none; border-top: 1px solid var(--gray-200);
            margin: 24px 0 20px;
        }
        .section-hint { font-weight: 700; font-size: 0.88rem; color: var(--text-light); margin-bottom: 14px; }
    </style>
</head>
<body>
<nav class="shop-nav">
    <a href="home.php" class="nav-logo">🧸 <span>ToyLand</span></a>
    <div style="flex:1"></div>
    <div class="nav-actions">
        <div class="user-menu">
            <button class="user-btn" onclick="toggleUserMenu()">
                👤 <?= htmlspecialchars($user['nama']) ?> ▾
            </button>
            <div class="user-dropdown" id="userDropdown">
                <a href="orders.php">📦 Pesanan Saya</a>
                <a href="profile.php" style="color:var(--primary)">⚙️ Profil</a>
                <a href="#" onclick="doLogout()">🚪 Keluar</a>
            </div>
        </div>
    </div>
</nav>

<div class="profile-page">
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar">👤</div>
            <div class="profile-name"><?= htmlspecialchars($user['nama']) ?></div>
            <div class="profile-username">@<?= htmlspecialchars($user['username']) ?></div>
        </div>

        <div id="profileAlert"></div>

        <form id="profileForm">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" class="form-control" name="nama"
                       value="<?= htmlspecialchars($user['nama']) ?>" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email"
                           value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="tel" class="form-control" name="telepon"
                           value="<?= htmlspecialchars($user['telepon'] ?? '') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea class="form-control" name="alamat" rows="3"><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea>
            </div>

            <hr class="section-divider">
            <p class="section-hint">🔒 Ganti Password (kosongkan jika tidak ingin mengubah)</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" class="form-control" name="password_baru" placeholder="Password baru">
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" class="form-control" name="password_konfirm" placeholder="Ulangi password">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg">💾 Simpan Perubahan</button>
        </form>
    </div>
</div>

<script src="<?= BASE_URL ?>assets/js/main.js"></script>
<script>
const BASE = '<?= BASE_URL ?>';

function toggleUserMenu() { document.getElementById('userDropdown').classList.toggle('open'); }
document.addEventListener('click', e => {
    if (!e.target.closest('.user-menu')) document.getElementById('userDropdown')?.classList.remove('open');
});

async function doLogout() {
    const res  = await fetch(BASE + 'api/auth.php?action=logout&role=customer');
    const data = await res.json();
    window.location.href = data.redirect;
}

document.getElementById('profileForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const pw = fd.get('password_baru'), pk = fd.get('password_konfirm');

    if (pw && pw !== pk) {
        document.getElementById('profileAlert').innerHTML =
            '<div class="alert alert-error">❌ Konfirmasi password tidak cocok</div>';
        return;
    }

    fd.append('action', 'update_profile');
    const btn = e.target.querySelector('button[type=submit]');
    btn.disabled    = true;
    btn.textContent = '⌛ Menyimpan...';

    try {
        const res  = await fetch(BASE + 'api/profile.php', { method: 'POST', body: fd });
        const d    = await res.json();
        document.getElementById('profileAlert').innerHTML =
            `<div class="alert alert-${d.success ? 'success' : 'error'}">${d.success ? '✅' : '❌'} ${d.message}</div>`;
        setTimeout(() => document.getElementById('profileAlert').innerHTML = '', 3500);
    } catch {
        document.getElementById('profileAlert').innerHTML =
            '<div class="alert alert-error">❌ Gagal menyimpan, coba lagi</div>';
    } finally {
        btn.disabled    = false;
        btn.textContent = '💾 Simpan Perubahan';
    }
});
</script>
</body>
</html>
