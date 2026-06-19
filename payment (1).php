<?php
require_once '../includes/config.php';
requireLogin('customer');

$db          = getDB();
$orderId     = (int)($_GET['order_id'] ?? 0);
$pelangganId = (int)$_SESSION['pelanggan_id'];

if (!$orderId) redirect('customer/orders.php');

// Get order + customer data
$order = $db->query("
    SELECT o.*, pl.nama as pelanggan_nama, pl.email, pl.telepon
    FROM pesanan o
    JOIN pelanggan pl ON o.pelanggan_id = pl.id
    WHERE o.id = $orderId AND o.pelanggan_id = $pelangganId
")->fetch_assoc();

if (!$order) redirect('customer/orders.php');

// Get order items
$items = $db->query("
    SELECT dp.*, pr.nama as produk_nama, k.nama as kategori_nama
    FROM detail_pesanan dp
    JOIN produk pr ON dp.produk_id = pr.id
    LEFT JOIN kategori k ON pr.kategori_id = k.id
    WHERE dp.pesanan_id = $orderId
")->fetch_all(MYSQLI_ASSOC);

// Auto-create tabel pembayaran jika belum ada (idempotent migration)
ensurePaymentTable();

// Check existing payment
$existingPayment = $db->query("SELECT * FROM pembayaran WHERE pesanan_id = $orderId")->fetch_assoc();

$nama = $_SESSION['pelanggan_nama'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran #<?= $orderId ?> - ToyLand</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/shop.css">
    <style>
        /* =============================================
           PAYMENT PAGE STYLES
        ============================================= */
        .payment-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            padding: 32px 24px 60px;
        }

        .payment-title {
            font-family: var(--font-display);
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 6px;
        }

        .payment-subtitle {
            color: var(--text-light);
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 28px;
        }

        /* Steps bar */
        .steps-bar {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 32px;
            padding: 16px 20px;
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }
        .step {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
        }
        .step-num {
            width: 32px; height: 32px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 0.85rem;
            flex-shrink: 0;
        }
        .step.done .step-num   { background: var(--green); color: white; }
        .step.active .step-num { background: var(--primary); color: white; box-shadow: 0 4px 12px rgba(255,107,53,0.4); }
        .step.pending .step-num { background: var(--gray-200); color: var(--text-light); }
        .step-label { font-size: 0.8rem; font-weight: 700; color: var(--text-light); }
        .step.active .step-label { color: var(--primary); }
        .step.done .step-label { color: var(--green); }
        .step-line { flex: 1; height: 2px; background: var(--gray-200); margin: 0 12px; }
        .step-line.done { background: var(--green); }

        /* Main grid */
        .payment-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 24px;
            align-items: start;
        }

        /* === LEFT PANEL === */
        .panel {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }
        .panel-head {
            padding: 20px 24px 16px;
            border-bottom: 1px solid var(--gray-100);
        }
        .panel-head h2 {
            font-family: var(--font-display);
            font-size: 1.2rem;
            color: var(--dark);
        }
        .panel-body { padding: 20px 24px; }

        /* Payment method tabs */
        .method-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .tab-btn {
            padding: 9px 18px;
            border-radius: 50px;
            border: 2px solid var(--gray-200);
            background: white;
            font-family: var(--font-body);
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
            color: var(--text);
        }
        .tab-btn:hover { border-color: var(--primary); color: var(--primary); }
        .tab-btn.active { background: var(--primary); border-color: var(--primary); color: white; }

        /* Method cards grid */
        .method-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }
        .method-card {
            border: 2px solid var(--gray-200);
            border-radius: var(--radius);
            padding: 16px 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.25s;
            position: relative;
        }
        .method-card:hover { border-color: var(--primary); transform: translateY(-2px); box-shadow: var(--shadow-sm); }
        .method-card.selected {
            border-color: var(--primary);
            background: rgba(255,107,53,0.05);
            box-shadow: 0 0 0 3px rgba(255,107,53,0.15);
        }
        .method-card .check {
            position: absolute;
            top: 8px; right: 8px;
            width: 20px; height: 20px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            font-size: 0.65rem;
            display: none;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }
        .method-card.selected .check { display: flex; }
        .method-logo {
            font-size: 2rem;
            margin-bottom: 8px;
            display: block;
        }
        .method-name { font-weight: 800; font-size: 0.85rem; color: var(--dark); }
        .method-note { font-size: 0.7rem; color: var(--text-light); margin-top: 3px; }

        /* Payment instructions */
        .payment-instructions {
            margin-top: 20px;
            display: none;
            animation: fadeInUp 0.35s ease;
        }
        .payment-instructions.visible { display: block; }

        .instruction-box {
            background: linear-gradient(135deg, #F0FDF4, #DCFCE7);
            border: 1px solid #86EFAC;
            border-radius: var(--radius);
            padding: 20px;
            margin-bottom: 16px;
        }
        .instruction-box.blue  { background: linear-gradient(135deg, #EFF6FF, #DBEAFE); border-color: #93C5FD; }
        .instruction-box.orange { background: linear-gradient(135deg, #FFF7ED, #FFEDD5); border-color: #FED7AA; }
        .instruction-box.purple { background: linear-gradient(135deg, #FAF5FF, #EDE9FE); border-color: #C4B5FD; }

        .bank-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(0,0,0,0.06);
        }
        .bank-row:last-of-type { border: none; }
        .bank-label { font-size: 0.8rem; color: #666; font-weight: 600; }
        .bank-value { font-weight: 800; font-size: 0.95rem; color: var(--dark); font-family: monospace; }
        .copy-btn {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 5px 12px;
            font-family: var(--font-body);
            font-weight: 700;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .copy-btn:hover { background: var(--primary-dark); }
        .copy-btn.copied { background: var(--green); }

        .amount-special {
            background: var(--dark);
            color: white;
            border-radius: var(--radius);
            padding: 16px 20px;
            margin: 12px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .amount-label { font-size: 0.85rem; opacity: 0.7; font-weight: 600; }
        .amount-value { font-family: var(--font-display); font-size: 1.4rem; color: var(--secondary); }

        .steps-list { list-style: none; counter-reset: step-counter; }
        .steps-list li {
            counter-increment: step-counter;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin-bottom: 12px;
            font-size: 0.88rem;
            color: var(--text);
            line-height: 1.5;
        }
        .steps-list li::before {
            content: counter(step-counter);
            background: var(--primary);
            color: white;
            border-radius: 50%;
            width: 22px; height: 22px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800;
            font-size: 0.75rem;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* Timer */
        .timer-wrap {
            background: linear-gradient(135deg, #1A1A2E, #16213E);
            border-radius: var(--radius);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 16px;
        }
        .timer-icon { font-size: 1.8rem; }
        .timer-label { font-size: 0.8rem; color: rgba(255,255,255,0.6); font-weight: 600; margin-bottom: 4px; }
        .timer-count { font-family: var(--font-display); font-size: 1.3rem; color: var(--secondary); }

        /* QR code placeholder */
        .qr-placeholder {
            width: 160px; height: 160px;
            background: var(--dark);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            margin: 0 auto 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.2);
        }

        /* === RIGHT PANEL (Order Summary) === */
        .summary-card {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 80px;
        }
        .summary-head {
            background: linear-gradient(135deg, var(--dark), var(--dark2));
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            padding: 20px 24px;
            color: white;
        }
        .summary-head h3 { font-family: var(--font-display); font-size: 1.2rem; margin-bottom: 4px; }
        .summary-head p { font-size: 0.8rem; opacity: 0.6; font-weight: 600; }
        .summary-body { padding: 20px 24px; }

        .summary-item {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 10px 0;
            border-bottom: 1px solid var(--gray-100);
        }
        .summary-item:last-of-type { border: none; }
        .si-emoji { font-size: 1.6rem; background: var(--gray-50); border-radius: 10px; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .si-info { flex: 1; min-width: 0; }
        .si-name { font-weight: 700; font-size: 0.85rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .si-meta { font-size: 0.75rem; color: var(--text-light); margin-top: 2px; }
        .si-price { font-weight: 800; font-size: 0.9rem; color: var(--primary); white-space: nowrap; }

        .summary-totals { padding: 14px 0 0; }
        .st-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 7px 0;
            font-size: 0.9rem;
        }
        .st-row.total {
            border-top: 2px solid var(--gray-200);
            margin-top: 8px;
            padding-top: 14px;
            font-size: 1.1rem;
            font-weight: 800;
        }
        .st-row.total .st-val { font-family: var(--font-display); color: var(--primary); font-size: 1.25rem; }
        .kode-unik-note {
            background: #FEF3C7;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.75rem;
            color: #92400E;
            margin-top: 8px;
            font-weight: 600;
        }

        /* Confirm button */
        .confirm-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 50px;
            font-family: var(--font-body);
            font-weight: 800;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 16px;
            box-shadow: 0 4px 15px rgba(255,107,53,0.4);
        }
        .confirm-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255,107,53,0.5); }
        .confirm-btn:disabled { background: var(--gray-200); color: var(--text-light); box-shadow: none; transform: none; cursor: not-allowed; }

        /* Success screen */
        .success-panel {
            text-align: center;
            padding: 48px 32px;
        }
        .success-icon { font-size: 6rem; margin-bottom: 16px; display: block; animation: bounce 1s ease; }
        .success-title { font-family: var(--font-display); font-size: 2rem; color: var(--green); margin-bottom: 10px; }
        .success-desc { color: var(--text-light); line-height: 1.6; margin-bottom: 24px; }

        /* Already paid notice */
        .paid-notice {
            display: flex; align-items: center; gap: 12px;
            background: #D1FAE5; border: 1px solid #6EE7B7;
            border-radius: var(--radius); padding: 16px;
            margin-bottom: 20px;
        }
        .paid-notice .pi-icon { font-size: 1.5rem; }
        .paid-notice .pi-text strong { display: block; font-weight: 800; color: #065F46; }
        .paid-notice .pi-text span { font-size: 0.85rem; color: #047857; }

        @keyframes bounce { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-16px)} }
        @keyframes fadeInUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }

        @media (max-width: 768px) {
            .payment-grid { grid-template-columns: 1fr; }
            .method-cards { grid-template-columns: repeat(2, 1fr); }
            .summary-card { position: static; }
        }
        @media (max-width: 480px) {
            .method-cards { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="shop-nav">
    <a href="home.php" class="nav-logo">🧸 <span>ToyLand</span></a>
    <div style="flex:1"></div>
    <div class="nav-actions">
        <a href="orders.php" class="btn btn-secondary btn-sm">📦 Pesanan Saya</a>
        <div class="user-menu">
            <button class="user-btn" onclick="toggleUserMenu()">👤 <?= htmlspecialchars($nama) ?> ▾</button>
            <div class="user-dropdown" id="userDropdown">
                <a href="orders.php">📦 Pesanan Saya</a>
                <a href="profile.php">⚙️ Profil</a>
                <a href="#" onclick="doLogout()">🚪 Keluar</a>
            </div>
        </div>
    </div>
</nav>

<div class="payment-wrapper">

    <!-- Steps -->
    <div class="steps-bar">
        <div class="step done">
            <div class="step-num">✓</div>
            <div class="step-label">Keranjang</div>
        </div>
        <div class="step-line done"></div>
        <div class="step done">
            <div class="step-num">✓</div>
            <div class="step-label">Pesanan</div>
        </div>
        <div class="step-line done"></div>
        <div class="step active">
            <div class="step-num">3</div>
            <div class="step-label">Pembayaran</div>
        </div>
        <div class="step-line"></div>
        <div class="step pending">
            <div class="step-num">4</div>
            <div class="step-label">Konfirmasi</div>
        </div>
    </div>

    <div class="payment-title">💳 Selesaikan Pembayaran</div>
    <div class="payment-subtitle">
        Pesanan #<?= $orderId ?> · <?= htmlspecialchars($order['pelanggan_nama']) ?>
    </div>

    <div class="payment-grid">

        <!-- ============================================================
             LEFT: PAYMENT METHOD PANEL
        ============================================================ -->
        <div>

            <?php if ($existingPayment && $existingPayment['status'] === 'dikonfirmasi'): ?>
            <!-- Sudah dibayar dan dikonfirmasi -->
            <div class="panel">
                <div class="success-panel">
                    <span class="success-icon">🎉</span>
                    <div class="success-title">Pembayaran Dikonfirmasi!</div>
                    <p class="success-desc">Terima kasih! Pembayaran Anda telah dikonfirmasi dan pesanan sedang diproses oleh tim kami.</p>
                    <a href="orders.php" class="btn btn-primary" style="display:inline-flex">📦 Lihat Pesanan →</a>
                </div>
            </div>

            <?php elseif ($existingPayment && $existingPayment['status'] === 'menunggu_konfirmasi'): ?>
            <!-- Menunggu verifikasi admin -->
            <div class="panel">
                <div class="panel-body">
                    <div class="paid-notice">
                        <span class="pi-icon">⏳</span>
                        <div class="pi-text">
                            <strong>Menunggu Verifikasi Admin</strong>
                            <span>Pembayaran Anda sedang diverifikasi (1×24 jam)</span>
                        </div>
                    </div>
                    <p style="color:var(--text-light);font-size:0.9rem;line-height:1.6">
                        Konfirmasi pembayaran Anda telah kami terima. Tim kami akan memverifikasi dan mengupdate status pesanan sesegera mungkin.
                    </p>
                    <a href="orders.php" class="btn btn-primary" style="display:flex;margin-top:16px">📦 Pantau Pesanan →</a>
                </div>
            </div>

            <?php else: ?>
            <!-- Form pilih metode pembayaran -->
            <div class="panel">
                <div class="panel-head">
                    <h2>Pilih Metode Pembayaran</h2>
                </div>
                <div class="panel-body">

                    <!-- Countdown timer -->
                    <div class="timer-wrap">
                        <div class="timer-icon">⏰</div>
                        <div>
                            <div class="timer-label">Selesaikan pembayaran dalam</div>
                            <div class="timer-count" id="countdown">23:59:00</div>
                        </div>
                    </div>

                    <!-- Tab kategori -->
                    <div class="method-tabs">
                        <button class="tab-btn active" onclick="switchTab('bank', this)">🏦 Transfer Bank</button>
                        <button class="tab-btn" onclick="switchTab('ewallet', this)">📱 E-Wallet</button>
                        <button class="tab-btn" onclick="switchTab('cod', this)">🏠 COD</button>
                    </div>

                    <!-- Bank Transfer -->
                    <div id="tab-bank">
                        <div class="method-cards">
                            <div class="method-card" onclick="selectMethod('transfer_bca', this)">
                                <div class="check">✓</div>
                                <span class="method-logo">🏦</span>
                                <div class="method-name">BCA</div>
                                <div class="method-note">Virtual Account</div>
                            </div>
                            <div class="method-card" onclick="selectMethod('transfer_mandiri', this)">
                                <div class="check">✓</div>
                                <span class="method-logo">🏦</span>
                                <div class="method-name">Mandiri</div>
                                <div class="method-note">Virtual Account</div>
                            </div>
                            <div class="method-card" onclick="selectMethod('transfer_bri', this)">
                                <div class="check">✓</div>
                                <span class="method-logo">🏦</span>
                                <div class="method-name">BRI</div>
                                <div class="method-note">Virtual Account</div>
                            </div>
                        </div>

                        <div class="payment-instructions" id="instr-bank">
                            <!-- Filled by JS -->
                        </div>
                    </div>

                    <!-- E-Wallet -->
                    <div id="tab-ewallet" style="display:none">
                        <div class="method-cards">
                            <div class="method-card" onclick="selectMethod('gopay', this)">
                                <div class="check">✓</div>
                                <span class="method-logo">💚</span>
                                <div class="method-name">GoPay</div>
                                <div class="method-note">Gojek</div>
                            </div>
                            <div class="method-card" onclick="selectMethod('ovo', this)">
                                <div class="check">✓</div>
                                <span class="method-logo">💜</span>
                                <div class="method-name">OVO</div>
                                <div class="method-note">Tokopedia</div>
                            </div>
                            <div class="method-card" onclick="selectMethod('dana', this)">
                                <div class="check">✓</div>
                                <span class="method-logo">💙</span>
                                <div class="method-name">DANA</div>
                                <div class="method-note">Digital Wallet</div>
                            </div>
                        </div>

                        <div class="payment-instructions" id="instr-ewallet">
                            <!-- Filled by JS -->
                        </div>
                    </div>

                    <!-- COD -->
                    <div id="tab-cod" style="display:none">
                        <div class="instruction-box orange">
                            <h3 style="font-family:var(--font-display);font-size:1.1rem;color:#92400E;margin-bottom:10px">
                                🏠 Bayar di Tempat (COD)
                            </h3>
                            <ul class="steps-list">
                                <li>Pesanan Anda akan langsung diproses setelah konfirmasi</li>
                                <li>Kurir kami akan mengantarkan ke alamat pengiriman Anda</li>
                                <li>Siapkan uang pas saat barang tiba</li>
                                <li>Pastikan Anda tersedia di alamat pada jam kerja (09.00 - 17.00)</li>
                            </ul>
                            <div style="margin-top:12px;padding-top:12px;border-top:1px solid rgba(0,0,0,0.1)">
                                <strong style="color:#92400E">Biaya tambahan:</strong>
                                <span style="color:#B45309;font-size:0.85rem"> Tidak ada biaya tambahan</span>
                            </div>
                        </div>
                        <button class="confirm-btn" id="codBtn" onclick="processCOD()">
                            🏠 Konfirmasi Pesanan COD
                        </button>
                    </div>

                </div>
            </div>
            <?php endif; ?>

        </div>

        <!-- ============================================================
             RIGHT: ORDER SUMMARY
        ============================================================ -->
        <div class="summary-card">
            <div class="summary-head">
                <h3>📋 Ringkasan Pesanan</h3>
                <p>Order #<?= $orderId ?> · <?= count($items) ?> item</p>
            </div>
            <div class="summary-body">
                <?php
                $EMOJIS = ['Action Figure'=>'🦸','Board Game'=>'♟️','Edukatif'=>'🎓','RC & Remote'=>'🚗','Boneka'=>'🧸','Puzzle'=>'🧩'];
                foreach ($items as $item):
                    $emoji = $EMOJIS[$item['kategori_nama']] ?? '🎁';
                ?>
                <div class="summary-item">
                    <div class="si-emoji"><?= $emoji ?></div>
                    <div class="si-info">
                        <div class="si-name"><?= htmlspecialchars($item['produk_nama']) ?></div>
                        <div class="si-meta">×<?= $item['jumlah'] ?> unit</div>
                    </div>
                    <div class="si-price">Rp <?= number_format($item['harga_satuan'] * $item['jumlah'], 0, ',', '.') ?></div>
                </div>
                <?php endforeach; ?>

                <div class="summary-totals">
                    <div class="st-row">
                        <span>Subtotal</span>
                        <span>Rp <?= number_format($order['total'], 0, ',', '.') ?></span>
                    </div>
                    <div class="st-row">
                        <span>Ongkos Kirim</span>
                        <span style="color:var(--green);font-weight:700">Gratis 🎉</span>
                    </div>
                    <?php if ($existingPayment && $existingPayment['kode_unik'] > 0): ?>
                    <div class="st-row">
                        <span>Kode Unik</span>
                        <span>+Rp <?= $existingPayment['kode_unik'] ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="st-row total">
                        <span>Total Bayar</span>
                        <span class="st-val" id="totalDisplay">
                            Rp <?= number_format($existingPayment ? $existingPayment['jumlah'] : $order['total'], 0, ',', '.') ?>
                        </span>
                    </div>
                </div>

                <div class="kode-unik-note" id="kodeUnikNote" style="display:none">
                    ℹ️ Kode unik ditambahkan agar transfer mudah diverifikasi
                </div>

                <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--gray-100)">
                    <div style="font-size:0.8rem;color:var(--text-light);font-weight:600;margin-bottom:10px">📍 Alamat Pengiriman</div>
                    <div style="font-size:0.85rem;color:var(--dark);line-height:1.5">
                        <?= htmlspecialchars($order['alamat_pengiriman']) ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Toast container injected by main.js -->

<script src="<?= BASE_URL ?>assets/js/main.js"></script>
<script>
const BASE = '<?= BASE_URL ?>';
const ORDER_ID   = <?= $orderId ?>;
const ORDER_TOTAL = <?= $order['total'] ?>;
const HAS_PAYMENT = <?= $existingPayment ? 'true' : 'false' ?>;
let selectedMethod = null;
let currentPaymentId = <?= $existingPayment ? $existingPayment['id'] : 'null' ?>;
let kodeUnik = <?= $existingPayment ? $existingPayment['kode_unik'] : '0' ?>;
let finalTotal = <?= $existingPayment ? $existingPayment['jumlah'] : $order['total'] ?>;

// =============================================
// COUNTDOWN TIMER
// =============================================
function startCountdown() {
    const el = document.getElementById('countdown');
    if (!el) return;
    let seconds = 24 * 3600 - 1;
    const tick = () => {
        if (seconds < 0) { el.textContent = '00:00:00'; return; }
        const h = String(Math.floor(seconds / 3600)).padStart(2, '0');
        const m = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
        const s = String(seconds % 60).padStart(2, '0');
        el.textContent = `${h}:${m}:${s}`;
        seconds--;
        setTimeout(tick, 1000);
    };
    tick();
}
startCountdown();

// =============================================
// TAB SWITCHING
// =============================================
function switchTab(tab, btn) {
    ['bank','ewallet','cod'].forEach(t => {
        document.getElementById('tab-' + t).style.display = t === tab ? 'block' : 'none';
    });
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    // Reset selected method
    document.querySelectorAll('.method-card').forEach(c => c.classList.remove('selected'));
    document.querySelectorAll('.payment-instructions').forEach(i => i.classList.remove('visible'));
    selectedMethod = null;
}

// =============================================
// SELECT PAYMENT METHOD
// =============================================
const bankDetails = {
    transfer_bca: {
        name: 'BCA',
        icon: '🏦',
        color: 'blue',
        va: '7277 1234 5678',
        rekening: '123-456-7890',
        atas_nama: 'ToyLand Store',
    },
    transfer_mandiri: {
        name: 'Mandiri',
        icon: '🏦',
        color: 'blue',
        va: '8880 0812 3456 789',
        rekening: '156-000-1234567',
        atas_nama: 'ToyLand Store',
    },
    transfer_bri: {
        name: 'BRI',
        icon: '🏦',
        color: 'blue',
        va: '88815 00123 45678 901',
        rekening: '0096-0100-1234-567',
        atas_nama: 'ToyLand Store',
    },
};
const ewalletDetails = {
    gopay: { name: 'GoPay', icon: '💚', color: 'green', nomor: '0812-3456-7890', label: 'No. GoPay' },
    ovo:   { name: 'OVO',   icon: '💜', color: 'purple', nomor: '0812-3456-7890', label: 'No. OVO' },
    dana:  { name: 'DANA',  icon: '💙', color: 'blue',  nomor: '0812-3456-7890', label: 'No. DANA' },
};

function selectMethod(method, card) {
    document.querySelectorAll('.method-card').forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');
    selectedMethod = method;

    document.querySelectorAll('.payment-instructions').forEach(i => i.classList.remove('visible'));

    if (bankDetails[method]) {
        const b = bankDetails[method];
        const instr = document.getElementById('instr-bank');
        const fmt   = formatRupiah(finalTotal);
        instr.innerHTML = `
            <div class="instruction-box ${b.color}">
                <strong style="font-size:1rem;color:var(--dark)">${b.icon} Transfer ke ${b.name}</strong>
                <div class="amount-special">
                    <div>
                        <div class="amount-label">Nominal Transfer (unik)</div>
                        <div class="amount-value" id="amountDisplay">${fmt}</div>
                    </div>
                    <button class="copy-btn" onclick="copyText('${finalTotal}', this)">Salin</button>
                </div>
                <div class="bank-row">
                    <div>
                        <div class="bank-label">No. Virtual Account</div>
                        <div class="bank-value" id="vaNum">${b.va}</div>
                    </div>
                    <button class="copy-btn" onclick="copyText('${b.va.replace(/\\s/g,'')}', this)">Salin</button>
                </div>
                <div class="bank-row">
                    <div>
                        <div class="bank-label">No. Rekening</div>
                        <div class="bank-value">${b.rekening}</div>
                    </div>
                    <button class="copy-btn" onclick="copyText('${b.rekening.replace(/-/g,'')}', this)">Salin</button>
                </div>
                <div class="bank-row">
                    <div class="bank-label">Atas Nama</div>
                    <div class="bank-value" style="font-family:inherit">${b.atas_nama}</div>
                </div>
            </div>
            <ul class="steps-list">
                <li>Buka aplikasi ${b.name} Mobile atau ATM</li>
                <li>Pilih menu <strong>Transfer / Virtual Account</strong></li>
                <li>Masukkan nomor VA: <strong>${b.va}</strong></li>
                <li>Pastikan nominal tepat <strong>${fmt}</strong> (termasuk kode unik)</li>
                <li>Selesaikan transfer lalu klik tombol <em>Saya Sudah Transfer</em> di bawah</li>
            </ul>
        `;
        instr.classList.add('visible');
        showConfirmButton();
    }

    if (ewalletDetails[method]) {
        const e = ewalletDetails[method];
        const instr = document.getElementById('instr-ewallet');
        const fmt   = formatRupiah(finalTotal);
        instr.innerHTML = `
            <div class="instruction-box ${e.color}">
                <strong style="font-size:1rem;color:var(--dark)">${e.icon} Bayar dengan ${e.name}</strong>
                <div class="qr-placeholder">${e.icon}</div>
                <div class="amount-special">
                    <div>
                        <div class="amount-label">Nominal (kode unik)</div>
                        <div class="amount-value">${fmt}</div>
                    </div>
                    <button class="copy-btn" onclick="copyText('${finalTotal}', this)">Salin</button>
                </div>
                <div class="bank-row">
                    <div>
                        <div class="bank-label">${e.label}</div>
                        <div class="bank-value" style="font-family:inherit">${e.nomor}</div>
                    </div>
                    <button class="copy-btn" onclick="copyText('${e.nomor.replace(/-/g,'')}', this)">Salin</button>
                </div>
            </div>
            <ul class="steps-list">
                <li>Buka aplikasi ${e.name} di ponsel Anda</li>
                <li>Scan QR Code di atas atau transfer ke nomor <strong>${e.nomor}</strong></li>
                <li>Masukkan nominal <strong>${fmt}</strong> dengan tepat</li>
                <li>Selesaikan pembayaran lalu klik <em>Saya Sudah Transfer</em></li>
            </ul>
        `;
        instr.classList.add('visible');
        showConfirmButton();
    }
}

function showConfirmButton() {
    // Remove old confirm if any
    document.querySelectorAll('.dyn-confirm').forEach(e => e.remove());

    const btn = document.createElement('button');
    btn.className = 'confirm-btn dyn-confirm';
    btn.id = 'confirmTransferBtn';
    btn.textContent = '✅ Saya Sudah Transfer';
    btn.onclick = () => createAndConfirmPayment();

    const instr = document.querySelector('.payment-instructions.visible');
    if (instr) instr.appendChild(btn);
}

// =============================================
// COPY TO CLIPBOARD
// =============================================
function copyText(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const orig = btn.textContent;
        btn.textContent = '✓ Tersalin';
        btn.classList.add('copied');
        setTimeout(() => { btn.textContent = orig; btn.classList.remove('copied'); }, 2000);
    }).catch(() => {
        // Fallback
        const ta = document.createElement('textarea');
        ta.value = text;
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        btn.textContent = '✓ Tersalin';
        setTimeout(() => btn.textContent = 'Salin', 1500);
    });
}

// =============================================
// CREATE PAYMENT + CONFIRM TRANSFER
// =============================================
async function createAndConfirmPayment() {
    if (!selectedMethod) { showToast('Pilih metode pembayaran terlebih dahulu', 'warning'); return; }

    const btn = document.getElementById('confirmTransferBtn');
    btn.disabled = true;
    btn.textContent = '⌛ Memproses...';

    try {
        let paymentId = currentPaymentId;

        // Step 1: Create payment if not yet created
        if (!paymentId) {
            const fd = new FormData();
            fd.append('action', 'create');
            fd.append('pesanan_id', ORDER_ID);
            fd.append('metode', selectedMethod);

            const res  = await fetch(BASE + 'api/payment.php', { method: 'POST', body: fd });
            const data = await res.json();

            if (!data.success) {
                showToast(data.message, 'error');
                btn.disabled = false;
                btn.textContent = '✅ Saya Sudah Transfer';
                return;
            }
            paymentId = data.payment_id;
            currentPaymentId = paymentId;

            // Update displayed total with kode unik
            kodeUnik  = data.kode_unik;
            finalTotal = data.jumlah;
            document.getElementById('totalDisplay').textContent = 'Rp ' + parseInt(finalTotal).toLocaleString('id-ID');
            if (document.getElementById('amountDisplay')) {
                document.getElementById('amountDisplay').textContent = formatRupiah(finalTotal);
            }
            document.getElementById('kodeUnikNote').style.display = 'block';
        }

        // Step 2: Confirm transfer
        const fd2 = new FormData();
        fd2.append('action', 'confirm_transfer');
        fd2.append('payment_id', paymentId);

        const res2  = await fetch(BASE + 'api/payment.php', { method: 'POST', body: fd2 });
        const data2 = await res2.json();

        if (data2.success) {
            showToast(data2.message, 'success');
            setTimeout(() => window.location.href = 'orders.php', 2000);
        } else {
            showToast(data2.message || 'Gagal konfirmasi', 'error');
            btn.disabled = false;
            btn.textContent = '✅ Saya Sudah Transfer';
        }
    } catch (err) {
        showToast('Terjadi kesalahan jaringan', 'error');
        btn.disabled = false;
        btn.textContent = '✅ Saya Sudah Transfer';
    }
}

// =============================================
// COD PROCESS
// =============================================
async function processCOD() {
    const btn = document.getElementById('codBtn');
    btn.disabled = true;
    btn.textContent = '⌛ Memproses...';

    const fd = new FormData();
    fd.append('action', 'create');
    fd.append('pesanan_id', ORDER_ID);
    fd.append('metode', 'cod');

    try {
        const res  = await fetch(BASE + 'api/payment.php', { method: 'POST', body: fd });
        const data = await res.json();

        if (data.success) {
            showToast('Pesanan COD dikonfirmasi! 🎉', 'success');
            setTimeout(() => window.location.href = 'orders.php', 2000);
        } else {
            showToast(data.message, 'error');
            btn.disabled = false;
            btn.textContent = '🏠 Konfirmasi Pesanan COD';
        }
    } catch {
        showToast('Terjadi kesalahan', 'error');
        btn.disabled = false;
        btn.textContent = '🏠 Konfirmasi Pesanan COD';
    }
}

// =============================================
// HELPERS
// =============================================
function formatRupiah(num) {
    return 'Rp ' + parseInt(num).toLocaleString('id-ID');
}

function toggleUserMenu() {
    document.getElementById('userDropdown').classList.toggle('open');
}
document.addEventListener('click', e => {
    if (!e.target.closest('.user-menu')) {
        document.getElementById('userDropdown')?.classList.remove('open');
    }
});

async function doLogout() {
    const res  = await fetch(BASE + 'api/auth.php?action=logout&role=customer');
    const data = await res.json();
    window.location.href = data.redirect;
}
</script>
</body>
</html>
