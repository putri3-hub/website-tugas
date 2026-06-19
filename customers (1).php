<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$db     = getDB();
$action = $_GET['action'] ?? '';

if ($action === 'list') {
    $result = $db->query("
        SELECT id, username, nama, email, telepon, created_at
        FROM pelanggan
        ORDER BY created_at DESC
    ");
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));
} else {
    echo json_encode(['error' => 'Action tidak valid']);
}
