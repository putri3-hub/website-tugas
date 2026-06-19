<?php
require_once '../includes/config.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$db     = getDB();
$action = $_GET['action'] ?? 'list';

switch ($action) {

    // Produk terlaris untuk preview
    case 'featured':
        $limit  = (int)($_GET['limit'] ?? 8);
        $result = $db->query("
            SELECT p.*, k.nama as kategori_nama
            FROM produk p
            LEFT JOIN kategori k ON p.kategori_id = k.id
            ORDER BY p.terjual DESC
            LIMIT $limit
        ");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    // Daftar produk dengan filter, sort, paginasi
    case 'list':
        $kategori = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
        $search   = isset($_GET['search'])   ? sanitize($_GET['search']) : '';
        $sort     = $_GET['sort'] ?? 'terjual';
        $page     = max(1, (int)($_GET['page'] ?? 1));
        $limit    = 12;
        $offset   = ($page - 1) * $limit;

        $where = 'WHERE 1=1';
        if ($kategori > 0) $where .= " AND p.kategori_id = $kategori";
        if ($search)       $where .= " AND p.nama LIKE '%$search%'";

        $orderMap = [
            'terjual'    => 'p.terjual DESC',
            'harga_asc'  => 'p.harga ASC',
            'harga_desc' => 'p.harga DESC',
            'nama'       => 'p.nama ASC',
            'rating'     => 'p.rating DESC',
        ];
        $order = $orderMap[$sort] ?? 'p.terjual DESC';

        $total  = $db->query("SELECT COUNT(*) FROM produk p $where")->fetch_row()[0];
        $result = $db->query("
            SELECT p.*, k.nama as kategori_nama
            FROM produk p
            LEFT JOIN kategori k ON p.kategori_id = k.id
            $where ORDER BY $order LIMIT $limit OFFSET $offset
        ");

        echo json_encode([
            'data'         => $result->fetch_all(MYSQLI_ASSOC),
            'total'        => (int)$total,
            'pages'        => (int)ceil($total / $limit),
            'current_page' => $page,
        ]);
        break;

    // Detail satu produk
    case 'detail':
        $id     = (int)($_GET['id'] ?? 0);
        $result = $db->query("
            SELECT p.*, k.nama as kategori_nama
            FROM produk p
            LEFT JOIN kategori k ON p.kategori_id = k.id
            WHERE p.id = $id
        ");
        $produk = $result->fetch_assoc();
        echo $produk ? json_encode($produk) : json_encode(['error' => 'Produk tidak ditemukan']);
        break;

    // Daftar kategori + jumlah produk
    case 'kategori':
        $result = $db->query("
            SELECT k.*, COUNT(p.id) as jumlah_produk
            FROM kategori k
            LEFT JOIN produk p ON k.id = p.kategori_id
            GROUP BY k.id
            ORDER BY k.id
        ");
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    default:
        echo json_encode(['error' => 'Action tidak valid']);
}
