<?php
header('Content-Type: application/json');
session_start();

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Login dulu', 'data' => [], 'total_items' => 0, 'total_price' => 0]);
    exit();
}

$userId = $_SESSION['user_id'];

// Koneksi database
$db = new mysqli('localhost', 'root', '', 'bookbase');

if ($db->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Koneksi gagal', 'data' => [], 'total_items' => 0, 'total_price' => 0]);
    exit();
}

$query = "SELECT c.id, c.qty, b.id as book_id, b.title, b.price, b.cover 
          FROM cart c 
          JOIN books b ON c.book_id = b.id 
          WHERE c.user_id = ?";

$stmt = $db->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$cart = [];
$totalItems = 0;
$totalPrice = 0;

while ($row = $result->fetch_assoc()) {
    $cart[] = $row;
    $totalItems += $row['qty'];
    $totalPrice += $row['price'] * $row['qty'];
}

echo json_encode([
    'success' => true,
    'data' => $cart,
    'total_items' => $totalItems,
    'total_price' => $totalPrice
]);

$db->close();
?>