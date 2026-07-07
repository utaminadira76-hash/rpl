<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Login dulu']);
    exit();
}

$userId = $_SESSION['user_id'];
$db = new mysqli('localhost', 'root', '', 'bookbase');

$query = "SELECT b.id, b.title, b.cover, e.filename, oi.order_id, o.status
          FROM order_items oi
          JOIN orders o ON oi.order_id = o.id
          JOIN books b ON oi.book_id = b.id
          LEFT JOIN ebooks e ON b.id = e.book_id
          WHERE o.user_id = ? AND o.status = 'Selesai'";

$stmt = $db->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$ebooks = [];
while ($row = $result->fetch_assoc()) {
    $ebooks[] = $row;
}

echo json_encode(['success' => true, 'data' => $ebooks]);
$db->close();
?>