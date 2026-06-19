<?php
require_once '../includes/config.php';
requireLogin('admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pembayaran - ToyLand Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
    <style>
        /* ---- Payment stats mini cards ---- */
        .pay-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; margin-bottom: 22px; }
        .pay-stat {
            background: white;
            border-radius: var(--radius);
            padding: 16px 18px;
            box-shadow: var(--shadow-sm);
            border-left: 4px solid var(--c, var(--primary));
        }
        .pay-stat .ps-num { font-family: var(--font-display); font-size: 1.6rem; color: var(--dark); }
        .pay-stat .ps-lbl { font-size: 0.75rem; color: var(--text-light); font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; }

        /* ---- Method badge ---- */
        .method-badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 10px; border-radius: 50px;
            font-size: 0.75rem; font-weight: 800;
            background: var(--gray-100); color: var(--dark);
        }
        .method-badge.bank    { background: #DBEAFE; color: #1E40AF; }
        .method-badge.ewallet { background: #D1FAE5; color: #065F46; }
        .method-badge.cod     { background: #FEF3C7; color: #92400E; }

        /* ---- Payment status pill ---- */
        .pay-pill {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 4px 11px; border-radius: 50px;
            font-size: 0.72rem; font-weight: 800; white-space: nowrap;
        }
        .pay-pill.menunggu            { background: #FEF3C7; color: #92400E; }
        .pay-pill.menunggu_konfirmasi { background: #DBEAFE; color: #1E40AF; }
        .pay-pill.dikonfirmasi        { background: #D1FAE5; color: #065F46; }
        .pay-pill.gagal               { background: #FEE2E2; color: #991B1B; }

        /* ---- Action buttons ---- */
        .confirm-action-btn {
            padding: 6px 14px;
            border-radius: 50px;
            border: none;
            font-family: var(--font-body);
            font-weight: 700;
            font-size: 0.75rem;
            cursor: pointer;
            transition: var(--transition);
        }
        .confirm-action-btn.approve { background: #D1FAE5; color: #065F46; }
        .confirm-action-btn.approve:hover { background: #10B981; color: white; }
        .confirm-action-btn.reject  { background: #FEE2E2; color: #991B1B; }
        .confirm-action-btn.reject:hover  { background: #EF4444; color: white; }

        @media(max-width:1200px) { .pay-stats { grid-template-columns: repeat(2,1fr); } }
        @media(max-width:600px)  { .pay-stats { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body class="admin-body">

<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <span class="sidebar-icon">🧸</span>
        <div><div class="sidebar-name">ToyLand</div><div class="sidebar-sub">Admin Panel</div></div>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php"  class="nav-link">📊 Dashboard</a>
        <a href="products.php"   class="nav-link">🏷️ Produk</a>
        <a href="orders.php"     class="nav-link">📦 Pesanan</a>
        <a href="payments.php"   class="nav-link active">💳 Pembayaran</a>
        <a href="customers.php"  class="nav-link">👥 Pelanggan</a>
    </nav>
    <div class="sidebar-footer">
        <div class="admin-info">
            <span>⚙️</span>
            <div>
                <div style="font-weight:800;font-size:0.85rem"><?= htmlspecialchars($_SESSION['admin_nama']) ?></div>
                <div style="font-size:0.75rem;opacity:0.6">Administrator</div>
            </div>
        </div>
        <a href="#" onclick="adminLogout()" class="logout-link">🚪 Keluar</a>
    </div>
</aside>

<main class="admin-main">
    <div class="admin-topbar">
        <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
        <h1 class="page-title">💳 Kelola Pembayaran</h1>
    </div>

    <div class="page-content">

        <!-- Mini stats -->
        <div class="pay-stats" id="payStats">
            <div class="pay-stat" style="--c:#F59E0B">
                <div class="ps-num" id="ps-menunggu">-</div>
                <div class="ps-lbl">Menunggu Bayar</div>
            </div>
            <div class="pay-stat" style="--c:#3B82F6">
                <div class="ps-num" id="ps-verifikasi">-</div>
                <div class="ps-lbl">Perlu Verifikasi</div>
            </div>
            <div class="pay-stat" style="--c:#10B981">
                <div class="ps-num" id="ps-dikonfirmasi">-</div>
                <div class="ps-lbl">Dikonfirmasi</div>
            </div>
            <div class="pay-stat" style="--c:#10B981">
                <div class="ps-num" id="ps-pendapatan">-</div>
                <div class="ps-lbl">Total Pendapatan</div>
            </div>
        </div>

        <!-- Filter bar -->
        <div class="admin-filter-bar">
            <label style="font-weight:700;font-size:0.9rem">Filter Status:</label>
            <select class="status-filter" id="payFilter" onchange="loadPayments(this.value)">
                <option value="">Semua Pembayaran</option>
                <option value="menunggu">💳 Menunggu Bayar</option>
                <option value="menunggu_konfirmasi">⏳ Perlu Verifikasi</option>
                <option value="dikonfirmasi">✅ Dikonfirmasi</option>
                <option value="gagal">❌ Gagal</option>
            </select>
            <button class="btn btn-secondary btn-sm" onclick="loadPayments(document.getElementById('payFilter').value)">
                🔄 Refresh
            </button>
        </div>

        <!-- Table -->
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Kode Unik</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="paymentsTbody">
                    <tr>
                        <td colspan="9" style="text-align:center;padding:40px">
                            <div class="loading-spinner" style="margin:0 auto"></div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</main>

<script src="<?= BASE_URL ?>assets/js/main.js"></script>
<script src="<?= BASE_URL ?>assets/js/admin.js"></script>
<script>
const BASE = '<?= BASE_URL ?>';

// ---- Load stats ----
async function loadPayStats() {
    try {
        const res  = await fetch(BASE + 'api/payment.php?action=admin_stats');
        const data = await res.json();
        document.getElementById('ps-menunggu').textContent   = data.menunggu ?? 0;
        document.getElementById('ps-verifikasi').textContent = data.verifikasi ?? 0;
        document.getElementById('ps-dikonfirmasi').textContent = data.dikonfirmasi ?? 0;
        document.getElementById('ps-pendapatan').textContent =
            'Rp ' + parseInt(data.pendapatan || 0).toLocaleString('id-ID');
    } catch {}
}

// ---- Method display ----
function methodDisplay(m) {
    const map = {
        transfer_bca:     { icon:'🏦', label:'BCA',     cls:'bank'    },
        transfer_mandiri: { icon:'🏦', label:'Mandiri', cls:'bank'    },
        transfer_bri:     { icon:'🏦', label:'BRI',     cls:'bank'    },
        gopay:            { icon:'💚', label:'GoPay',   cls:'ewallet' },
        ovo:              { icon:'💜', label:'OVO',      cls:'ewallet' },
        dana:             { icon:'💙', label:'DANA',    cls:'ewallet' },
        cod:              { icon:'🏠', label:'COD',     cls:'cod'     },
    };
    const d = map[m] || { icon:'💳', label: m, cls:'' };
    return `<span class="method-badge ${d.cls}">${d.icon} ${d.label}</span>`;
}

// ---- Payment status pill ----
function payStatusPill(s) {
    const map = {
        menunggu:             '💳 Menunggu Bayar',
        menunggu_konfirmasi:  '⏳ Perlu Verifikasi',
        dikonfirmasi:         '✅ Dikonfirmasi',
        gagal:                '❌ Gagal',
    };
    return `<span class="pay-pill ${s}">${map[s] || s}</span>`;
}

// ---- Load payments table ----
async function loadPayments(status = '') {
    const tbody = document.getElementById('paymentsTbody');
    tbody.innerHTML = `<tr><td colspan="9" style="text-align:center;padding:40px"><div class="loading-spinner" style="margin:0 auto"></div></td></tr>`;

    try {
        const url  = BASE + 'api/payment.php?action=admin_list' + (status ? '&status=' + status : '');
        const res  = await fetch(url);
        const data = await res.json();

        if (!data.length) {
            tbody.innerHTML = `<tr><td colspan="9" style="text-align:center;color:var(--text-light);padding:40px">Tidak ada data pembayaran</td></tr>`;
            return;
        }

        tbody.innerHTML = data.map(p => `
            <tr>
                <td><strong>#${p.id}</strong></td>
                <td>
                    <a href="orders.php" style="font-weight:700;color:var(--primary);text-decoration:none">
                        #${p.pesanan_id}
                    </a>
                </td>
                <td>
                    <div style="font-weight:700">${p.pelanggan_nama}</div>
                    <div style="font-size:0.73rem;color:var(--text-light)">${p.email}</div>
                    <div style="font-size:0.73rem;color:var(--text-light)">${p.telepon || '-'}</div>
                </td>
                <td>${methodDisplay(p.metode)}</td>
                <td style="font-weight:700;color:var(--primary)">
                    Rp ${parseInt(p.jumlah).toLocaleString('id-ID')}
                </td>
                <td>
                    ${p.kode_unik > 0
                        ? `<span style="font-family:monospace;font-weight:700;color:var(--purple)">+${p.kode_unik}</span>`
                        : '<span style="color:var(--text-light)">-</span>'}
                </td>
                <td>${payStatusPill(p.status)}</td>
                <td style="font-size:0.8rem;color:var(--text-light)">
                    ${new Date(p.created_at).toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'})}
                    <br>
                    <span style="font-size:0.72rem">${new Date(p.created_at).toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'})}</span>
                </td>
                <td>
                    ${p.status === 'menunggu_konfirmasi' ? `
                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                            <button class="confirm-action-btn approve" onclick="confirmPayment(${p.id})">
                                ✅ Konfirmasi
                            </button>
                            <button class="confirm-action-btn reject" onclick="rejectPayment(${p.id})">
                                ❌ Tolak
                            </button>
                        </div>` : `
                        <span style="font-size:0.8rem;color:var(--text-light)">—</span>`
                    }
                </td>
            </tr>`).join('');
    } catch(err) {
        tbody.innerHTML = `<tr><td colspan="9" style="text-align:center;color:var(--red);padding:30px">Gagal memuat data: ${err.message}</td></tr>`;
    }
}

// ---- Confirm payment ----
async function confirmPayment(paymentId) {
    showConfirm('Konfirmasi pembayaran ini? Status pesanan akan berubah menjadi "Diproses".', async () => {
        const fd = new FormData();
        fd.append('action', 'admin_confirm');
        fd.append('payment_id', paymentId);
        const res  = await fetch(BASE + 'api/payment.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
            showToast(data.message, 'success');
            loadPayments(document.getElementById('payFilter').value);
            loadPayStats();
        } else {
            showToast(data.message || 'Gagal konfirmasi', 'error');
        }
    });
}

// ---- Reject payment ----
async function rejectPayment(paymentId) {
    showConfirm('Tolak pembayaran ini? Pelanggan akan diminta membayar ulang.', async () => {
        const fd = new FormData();
        fd.append('action', 'admin_reject');
        fd.append('payment_id', paymentId);
        fd.append('catatan', 'Ditolak oleh admin');
        const res  = await fetch(BASE + 'api/payment.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
            showToast('Pembayaran ditolak', 'warning');
            loadPayments(document.getElementById('payFilter').value);
            loadPayStats();
        } else {
            showToast('Gagal menolak pembayaran', 'error');
        }
    });
}

// ---- Init ----
loadPayStats();
loadPayments();
</script>
</body>
</html>
