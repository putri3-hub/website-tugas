<?php
require_once '../includes/config.php';
requireLogin('customer');
$nama = $_SESSION['pelanggan_nama'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - ToyLand Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/shop.css">
    <style>
        /* ---- Orders Page ---- */
        .orders-page { max-width: 860px; margin: 40px auto; padding: 0 24px 60px; }
        .orders-page h1 {
            font-family: var(--font-display);
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 24px;
        }

        .order-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 0;
            margin-bottom: 16px;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: var(--transition);
            border: 2px solid transparent;
        }
        .order-card:hover { box-shadow: var(--shadow); border-color: var(--gray-200); }

        .order-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 22px;
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-100);
            flex-wrap: wrap;
            gap: 10px;
        }
        .order-id-wrap { display: flex; align-items: center; gap: 12px; }
        .order-id {
            font-family: var(--font-display);
            font-size: 1.1rem;
            color: var(--dark);
        }
        .order-date {
            font-size: 0.78rem;
            color: var(--text-light);
            font-weight: 600;
        }

        .order-card-body { padding: 18px 22px; }

        .order-items-preview {
            display: flex;
            gap: 8px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }
        .order-item-chip {
            display: flex;
            align-items: center;
            gap: 6px;
            background: var(--gray-50);
            border: 1px solid var(--gray-100);
            border-radius: 50px;
            padding: 5px 12px;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--text);
        }

        .order-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .order-total-wrap .label { font-size: 0.78rem; color: var(--text-light); font-weight: 600; }
        .order-total {
            font-family: var(--font-display);
            font-size: 1.4rem;
            color: var(--primary);
            line-height: 1;
        }
        .order-addr {
            font-size: 0.8rem;
            color: var(--text-light);
            margin-top: 10px;
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }

        .order-actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }

        /* Payment status badge */
        .pay-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 800;
        }
        .pay-badge.unpaid      { background: #FEF3C7; color: #92400E; }
        .pay-badge.waiting     { background: #DBEAFE; color: #1E40AF; }
        .pay-badge.confirmed   { background: #D1FAE5; color: #065F46; }
        .pay-badge.failed      { background: #FEE2E2; color: #991B1B; }

        .pay-now-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 20px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border-radius: 50px;
            font-family: var(--font-body);
            font-weight: 800;
            font-size: 0.85rem;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(255,107,53,0.35);
        }
        .pay-now-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(255,107,53,0.5); }

        .detail-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            background: white;
            color: var(--text);
            border: 2px solid var(--gray-200);
            border-radius: 50px;
            font-family: var(--font-body);
            font-weight: 700;
            font-size: 0.82rem;
            cursor: pointer;
            transition: var(--transition);
        }
        .detail-btn:hover { border-color: var(--primary); color: var(--primary); }

        /* Empty state */
        .empty-orders {
            text-align: center;
            padding: 80px 20px;
            color: var(--text-light);
        }
        .empty-orders .big-icon { font-size: 5rem; margin-bottom: 16px; }
        .empty-orders h3 { font-size: 1.3rem; font-weight: 800; color: var(--dark); margin-bottom: 8px; }

        /* Detail collapse */
        .order-detail-panel {
            border-top: 1px solid var(--gray-100);
            padding: 16px 22px;
            display: none;
            background: #FAFAFA;
        }
        .order-detail-panel.open { display: block; }
        .detail-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        .detail-table th { text-align: left; padding: 8px; color: var(--text-light); font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; border-bottom: 1px solid var(--gray-200); }
        .detail-table td { padding: 10px 8px; border-bottom: 1px solid var(--gray-100); vertical-align: middle; }
        .detail-table tr:last-child td { border: none; }
    </style>
</head>
<body>

<nav class="shop-nav">
    <a href="home.php" class="nav-logo">🧸 <span>ToyLand</span></a>
    <div style="flex:1"></div>
    <div class="nav-actions">
        <button class="nav-icon-btn" onclick="window.location.href='home.php'" title="Toko">🏪 Toko</button>
        <div class="user-menu">
            <button class="user-btn" onclick="toggleUserMenu()">👤 <?= htmlspecialchars($nama) ?> ▾</button>
            <div class="user-dropdown" id="userDropdown">
                <a href="orders.php" style="color:var(--primary)">📦 Pesanan Saya</a>
                <a href="profile.php">⚙️ Profil</a>
                <a href="#" onclick="doLogout()">🚪 Keluar</a>
            </div>
        </div>
    </div>
</nav>

<div class="orders-page">
    <h1>📦 Pesanan Saya</h1>
    <div id="ordersContainer">
        <div style="text-align:center;padding:60px"><div class="loading-spinner"></div></div>
    </div>
</div>

<script src="<?= BASE_URL ?>assets/js/main.js"></script>
<script>
const BASE = '<?= BASE_URL ?>';

// ---- User menu ----
function toggleUserMenu() { document.getElementById('userDropdown').classList.toggle('open'); }
document.addEventListener('click', e => {
    if (!e.target.closest('.user-menu')) document.getElementById('userDropdown')?.classList.remove('open');
});

// ---- Logout ----
async function doLogout() {
    const res  = await fetch(BASE + 'api/auth.php?action=logout&role=customer');
    const data = await res.json();
    window.location.href = data.redirect;
}

// ---- Status maps ----
const STATUS_LABELS = {
    menunggu:'⏳ Menunggu', diproses:'⚙️ Diproses',
    dikirim:'🚚 Dikirim', selesai:'✅ Selesai', dibatalkan:'❌ Dibatalkan'
};
const STATUS_CLASSES = {
    menunggu:'badge-warning', diproses:'badge-primary',
    dikirim:'badge-primary', selesai:'badge-success', dibatalkan:'badge-danger'
};

const PAYMENT_STATUS = {
    null:        { icon:'💳', label:'Belum Bayar',       cls:'unpaid'    },
    menunggu:    { icon:'💳', label:'Belum Bayar',       cls:'unpaid'    },
    menunggu_konfirmasi: { icon:'⏳', label:'Menunggu Verifikasi', cls:'waiting' },
    dikonfirmasi:{ icon:'✅', label:'Pembayaran Lunas',  cls:'confirmed' },
    gagal:       { icon:'❌', label:'Pembayaran Gagal',  cls:'failed'    },
};

const EMOJIS = {
    'Action Figure':'🦸','Board Game':'♟️','Edukatif':'🎓',
    'RC & Remote':'🚗','Boneka':'🧸','Puzzle':'🧩'
};

// ---- Load orders + payment status ----
async function loadOrders() {
    const container = document.getElementById('ordersContainer');
    try {
        // Fetch orders & payments in parallel
        const [ordersRes, paymentsRes] = await Promise.all([
            fetch(BASE + 'api/orders.php?action=my_orders'),
            fetch(BASE + 'api/payment.php?action=my_payments').catch(() => ({ json: async () => [] }))
        ]);
        const orders   = await ordersRes.json();
        const payments = await paymentsRes.json().catch(() => []);

        // Build payment map: pesanan_id -> payment status
        const payMap = {};
        if (Array.isArray(payments)) {
            payments.forEach(p => payMap[p.pesanan_id] = p.status);
        }

        if (!orders || !orders.length) {
            container.innerHTML = `
                <div class="empty-orders">
                    <div class="big-icon">📦</div>
                    <h3>Belum ada pesanan</h3>
                    <p>Yuk mulai belanja mainan favoritmu!</p>
                    <br>
                    <a href="home.php" class="btn btn-primary">🛒 Mulai Belanja</a>
                </div>`;
            return;
        }

        container.innerHTML = orders.map(o => {
            const payStatus = payMap[o.id] ?? null;
            const payInfo   = PAYMENT_STATUS[payStatus] || PAYMENT_STATUS[null];

            // Determine if "Bayar Sekarang" button should show
            const canPay = (o.status === 'menunggu' || o.status === 'diproses')
                        && (payStatus === null || payStatus === 'menunggu' || payStatus === 'gagal');

            return `
            <div class="order-card" id="card-${o.id}">
                <div class="order-card-head">
                    <div class="order-id-wrap">
                        <div class="order-id">📦 Pesanan #${o.id}</div>
                        <div class="order-date">
                            ${new Date(o.created_at).toLocaleDateString('id-ID',{weekday:'short',year:'numeric',month:'short',day:'numeric'})}
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <span class="badge ${STATUS_CLASSES[o.status]}">${STATUS_LABELS[o.status]}</span>
                        <span class="pay-badge ${payInfo.cls}">${payInfo.icon} ${payInfo.label}</span>
                    </div>
                </div>

                <div class="order-card-body">
                    <div class="order-meta-row">
                        <div class="order-total-wrap">
                            <div class="label">Total Pembayaran</div>
                            <div class="order-total">Rp ${parseInt(o.total).toLocaleString('id-ID')}</div>
                        </div>
                        <div class="order-actions">
                            ${canPay
                                ? `<a href="payment.php?order_id=${o.id}" class="pay-now-btn">💳 Bayar Sekarang</a>`
                                : ''
                            }
                            <button class="detail-btn" onclick="toggleDetail(${o.id}, this)">
                                🔍 Detail
                            </button>
                        </div>
                    </div>
                    <div class="order-addr">
                        <span>📍</span>
                        <span>${o.alamat_pengiriman}</span>
                    </div>
                    ${o.catatan ? `<div class="order-addr">📝 <span>${o.catatan}</span></div>` : ''}
                </div>

                <!-- Detail panel (lazy loaded) -->
                <div class="order-detail-panel" id="detail-${o.id}">
                    <div style="color:var(--text-light);font-size:0.85rem">Memuat detail...</div>
                </div>
            </div>`;
        }).join('');

    } catch(err) {
        container.innerHTML = `<div style="text-align:center;padding:60px;color:var(--text-light)">Gagal memuat pesanan. Coba muat ulang halaman.</div>`;
    }
}

// ---- Toggle order detail ----
async function toggleDetail(id, btn) {
    const panel = document.getElementById('detail-' + id);
    const isOpen = panel.classList.toggle('open');
    btn.textContent = isOpen ? '🔼 Tutup' : '🔍 Detail';

    if (!isOpen) return;
    if (panel.dataset.loaded) return; // Already fetched

    try {
        const res   = await fetch(BASE + 'api/orders.php?action=detail&id=' + id);
        const items = await res.json();

        if (!items.length) {
            panel.innerHTML = '<p style="color:var(--text-light);font-size:0.85rem">Tidak ada detail item.</p>';
            return;
        }

        panel.innerHTML = `
            <table class="detail-table">
                <thead>
                    <tr><th>Produk</th><th>Qty</th><th>Harga Satuan</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                    ${items.map(item => `
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:8px">
                                    <span style="font-size:1.5rem">${EMOJIS[item.kategori_nama] || '🎁'}</span>
                                    <span style="font-weight:700">${item.produk_nama}</span>
                                </div>
                            </td>
                            <td style="font-weight:700">×${item.jumlah}</td>
                            <td>Rp ${parseInt(item.harga_satuan).toLocaleString('id-ID')}</td>
                            <td style="font-weight:800;color:var(--primary)">
                                Rp ${parseInt(item.harga_satuan * item.jumlah).toLocaleString('id-ID')}
                            </td>
                        </tr>`).join('')}
                </tbody>
            </table>`;
        panel.dataset.loaded = '1';
    } catch {
        panel.innerHTML = '<p style="color:var(--red);font-size:0.85rem">Gagal memuat detail.</p>';
    }
}

loadOrders();
</script>
</body>
</html>
