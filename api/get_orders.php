<?php
header('Content-Type: application/json');
session_start();
require_once '../config/database.php';

// Cek role (admin atau owner)
if (!isAdmin() && !isOwner()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$db = new mysqli('localhost', 'root', '', 'bookbase');

if ($db->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Koneksi gagal']);
    exit();
}

$query = "SELECT o.*, u.fullname as buyer_name,
           GROUP_CONCAT(CONCAT(b.title, ' (', oi.qty, ')') SEPARATOR ', ') as items
          FROM orders o
          JOIN users u ON o.user_id = u.id
          JOIN order_items oi ON o.id = oi.order_id
          JOIN books b ON oi.book_id = b.id
          GROUP BY o.id 
          ORDER BY o.created_at DESC";

$result = $db->query($query);

$orders = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Query error: ' . $db->error]);
    $db->close();
    exit();
}

echo json_encode(['success' => true, 'data' => $orders]);

$db->close();
?>