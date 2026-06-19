<?php
/**
 * ToyLand Store - Setup & Migration Script
 * Jalankan SEKALI, lalu HAPUS file ini!
 */

$configPaths = [__DIR__ . '/includes/config.php', __DIR__ . '/../includes/config.php'];
$configLoaded = false;
foreach ($configPaths as $path) {
    if (file_exists($path)) { require_once $path; $configLoaded = true; break; }
}
if (!$configLoaded) {
    die('<b style="color:red">❌ File includes/config.php tidak ditemukan.</b><br>Pastikan setup.php berada di root folder project.');
}

$db = getDB();
$results = [];
$errors  = [];

// 1. BUAT TABEL PEMBAYARAN
$createSQL = "CREATE TABLE IF NOT EXISTS pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    metode VARCHAR(50) NOT NULL,
    status ENUM('menunggu','menunggu_konfirmasi','dikonfirmasi','gagal') DEFAULT 'menunggu',
    jumlah DECIMAL(12,2) NOT NULL,
    kode_unik INT DEFAULT 0,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($db->query($createSQL)) {
    $results[] = ['icon'=>'✅','text'=>'Tabel <b>pembayaran</b> siap digunakan'];
} else {
    $errors[] = 'Gagal membuat tabel pembayaran: ' . $db->error;
}

// 2. PASSWORD ADMIN
$adminHash = password_hash('admin123', PASSWORD_BCRYPT, ['cost'=>10]);
$db->query("UPDATE admins SET password='$adminHash' WHERE username='admin'");
if ($db->affected_rows > 0) {
    $results[] = ['icon'=>'✅','text'=>'Admin <b>admin</b> → password: <code>admin123</code>'];
} else {
    $db->query("INSERT IGNORE INTO admins (username,password,nama,email) VALUES ('admin','$adminHash','Administrator','admin@toyland.com')");
    $row = $db->query("SELECT password FROM admins WHERE username='admin'")->fetch_assoc();
    if ($row && password_verify('admin123', $row['password'])) {
        $results[] = ['icon'=>'ℹ️','text'=>'Admin <b>admin</b> sudah punya password yang benar'];
    } else {
        $results[] = ['icon'=>'✅','text'=>'Akun admin <b>admin</b> dibuat → <code>admin123</code>'];
    }
}

// 3. PASSWORD PELANGGAN DEMO
$custHash = password_hash('pelanggan123', PASSWORD_BCRYPT, ['cost'=>10]);
$demos = [
    ['budi123','Budi Santoso','budi@email.com','081234567890','Jl. Merdeka No. 10, Jakarta Pusat'],
    ['siti_rahayu','Siti Rahayu','siti@email.com','082345678901','Jl. Sudirman No. 45, Bandung'],
];
foreach ($demos as [$u, $n, $e, $t, $a]) {
    $db->query("UPDATE pelanggan SET password='$custHash' WHERE username='$u'");
    if ($db->affected_rows > 0) {
        $results[] = ['icon'=>'✅','text'=>"Pelanggan <b>$u</b> → password: <code>pelanggan123</code>"];
    } else {
        $db->query("INSERT IGNORE INTO pelanggan (username,password,nama,email,telepon,alamat) VALUES ('$u','$custHash','$n','$e','$t','$a')");
        $results[] = ['icon'=>'✅','text'=>"Akun <b>$u</b> siap → password: <code>pelanggan123</code>"];
    }
}

// 4. VERIFIKASI TABEL
$required = ['admins','pelanggan','kategori','produk','keranjang','pesanan','detail_pesanan','pembayaran'];
$existing = array_column($db->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE()")->fetch_all(MYSQLI_ASSOC),'TABLE_NAME');
$missing  = array_diff($required, $existing);
if (empty($missing)) {
    $results[] = ['icon'=>'✅','text'=>'Semua ' . count($required) . ' tabel database terverifikasi'];
} else {
    foreach ($missing as $t) { $errors[] = "Tabel <b>$t</b> belum ada - import ulang <code>database.sql</code>"; }
}

// 5. AUTO-SEED KATEGORI & PRODUK JIKA KOSONG
if ($db->query("SELECT COUNT(*) FROM kategori")->fetch_row()[0] == 0) {
    $db->query("INSERT IGNORE INTO kategori (nama,deskripsi,icon) VALUES
        ('Action Figure','Mainan karakter aksi','🦸'),
        ('Board Game','Permainan papan keluarga','♟️'),
        ('Edukatif','Mainan edukatif dan kreatif','🎓'),
        ('RC & Remote','Mainan remote control','🚗'),
        ('Boneka','Boneka berbagai karakter','🧸'),
        ('Puzzle','Puzzle untuk semua umur','🧩')");
    $results[] = ['icon'=>'✅','text'=>'6 kategori produk ditambahkan'];
}
if ($db->query("SELECT COUNT(*) FROM produk")->fetch_row()[0] == 0) {
    $db->query("INSERT IGNORE INTO produk (nama,deskripsi,harga,stok,kategori_id,rating,terjual) VALUES
        ('Iron Man Action Figure 30cm','Action figure Iron Man detail tinggi bisa dipose',285000,50,1,4.8,234),
        ('Spider-Man Deluxe Figure','Figure Spider-Man dengan web shooter tinggi 25cm',195000,30,1,4.6,189),
        ('Uno Card Game','Permainan kartu Uno original 108 kartu cocok 2-10 pemain',85000,100,2,4.9,512),
        ('Monopoly Indonesia Edition','Monopoly edisi Indonesia kota-kota besar',325000,25,2,4.7,98),
        ('Lego City Police Station','Set Lego City 894 pcs usia 7+',750000,15,3,4.9,67),
        ('Puzzle 1000pcs Dunia Hewan','Puzzle 1000 potongan ukuran 70x50cm',145000,40,6,4.5,156),
        ('RC Mobil Off-Road 4WD','Mobil RC 4WD berbagai medan baterai isi ulang',580000,20,4,4.7,43),
        ('Barbie Fashion Doll','Boneka Barbie set pakaian fashion aksesori lengkap',220000,60,5,4.6,298),
        ('Baby Einstein Gym Mainan Bayi','Gym bayi sensorik aman 0-12 bulan',395000,35,3,4.8,87),
        ('Rubik Cube 3x3 Original','Rubik 3x3 putaran halus warna cerah',65000,80,3,4.4,445),
        ('Hot Wheels Track Builder','Set track Hot Wheels loop 15 potongan',485000,18,4,4.6,62),
        ('Snakes and Ladders Board Game','Ular tangga klasik ukuran besar bisa dilipat',55000,120,2,4.5,334)");
    $results[] = ['icon'=>'✅','text'=>'12 produk demo ditambahkan'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Setup ToyLand Store</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Nunito',sans-serif;background:linear-gradient(135deg,#1A1A2E,#16213E,#0F3460);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
.card{background:white;border-radius:24px;padding:40px;max-width:580px;width:100%;box-shadow:0 30px 80px rgba(0,0,0,.4)}
.card.ok{border-top:5px solid #10B981}.card.err{border-top:5px solid #EF4444}
.logo{font-size:3.5rem;text-align:center;margin-bottom:8px}
h1{font-family:'Fredoka One',cursive;font-size:2rem;color:#1A1A2E;text-align:center;margin-bottom:4px}
.sub{color:#718096;text-align:center;font-size:.9rem;margin-bottom:24px}
.lbl{font-size:.72rem;font-weight:800;text-transform:uppercase;letter-spacing:.08em;color:#A0AEC0;margin:16px 0 8px}
.item{display:flex;align-items:flex-start;gap:10px;padding:11px 14px;border-radius:12px;margin-bottom:7px;background:#F9FAFB;font-size:.88rem;color:#2D3748;line-height:1.5}
.item.er{background:#FEE2E2}.item.wa{background:#FEF3C7}
code{background:rgba(255,107,53,.13);color:#E85520;padding:2px 7px;border-radius:5px;font-family:monospace;font-weight:700}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:18px}
.acc{background:linear-gradient(135deg,#F0FDF4,#DCFCE7);border:1px solid #86EFAC;border-radius:12px;padding:13px;font-size:.82rem}
.acc.adm{background:linear-gradient(135deg,#EFF6FF,#DBEAFE);border-color:#93C5FD}
.acc strong{display:block;margin-bottom:4px;color:#1A1A2E}
.warn{background:linear-gradient(135deg,#FFF7ED,#FFEDD5);border:2px solid #FED7AA;border-radius:14px;padding:15px 18px;margin-top:18px;font-size:.85rem;color:#92400E;line-height:1.6}
.warn strong{display:block;margin-bottom:5px}
.btn{display:block;width:100%;padding:14px;margin-top:14px;background:linear-gradient(135deg,#FF6B35,#E85520);color:white;border:none;border-radius:50px;font-family:'Nunito',sans-serif;font-weight:800;font-size:1rem;cursor:pointer;text-align:center;text-decoration:none;box-shadow:0 4px 15px rgba(255,107,53,.4);transition:transform .2s,box-shadow .2s}
.btn:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(255,107,53,.5)}
.btn.adm{background:linear-gradient(135deg,#0F3460,#16213E);box-shadow:0 4px 15px rgba(15,52,96,.4)}
.btn.adm:hover{box-shadow:0 8px 25px rgba(15,52,96,.5)}
</style>
</head>
<body>
<div class="card <?= empty($errors)?'ok':'err' ?>">
    <div class="logo">🧸</div>
    <h1>ToyLand Setup</h1>
    <p class="sub">Konfigurasi database & password demo</p>

    <?php if(!empty($errors)): ?>
    <div class="lbl">❌ Error yang perlu diperbaiki</div>
    <?php foreach($errors as $e): ?>
        <div class="item er"><span>❌</span><span><?=$e?></span></div>
    <?php endforeach; ?>
    <?php endif; ?>

    <div class="lbl">Hasil Setup</div>
    <?php foreach($results as $r): ?>
        <div class="item <?=str_contains($r['icon'],'⚠️')?'wa':''?>">
            <span><?=$r['icon']?></span><span><?=$r['text']?></span>
        </div>
    <?php endforeach; ?>

    <?php if(empty($errors)): ?>
    <div class="lbl">Akun Demo Siap</div>
    <div class="grid">
        <div class="acc adm"><strong>⚙️ Admin</strong>Username: <code>admin</code><br>Password: <code>admin123</code></div>
        <div class="acc"><strong>👤 Pelanggan</strong>Username: <code>budi123</code><br>Password: <code>pelanggan123</code></div>
    </div>
    <div class="warn">
        <strong>⚠️ Hapus file ini setelah setup selesai!</strong>
        File <code>setup.php</code> mengandung operasi database sensitif dan harus dihapus dari server produksi.
    </div>
    <a href="index.php" class="btn">🚀 Buka ToyLand Store →</a>
    <a href="admin/login.php" class="btn adm">⚙️ Login sebagai Admin →</a>
    <?php else: ?>
    <div class="warn">
        <strong>⚠️ Import database terlebih dahulu</strong>
        Import <code>database.sql</code> via phpMyAdmin, lalu refresh halaman ini.
    </div>
    <a href="setup.php" class="btn">🔄 Coba Lagi</a>
    <?php endif; ?>
</div>
</body>
</html>
