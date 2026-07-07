<?php
header('Content-Type: application/json');
session_start();
require_once '../config/database.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Silakan login']);
    exit();
}

$database = new Database();
$db = $database->getConnection();
$data = json_decode(file_get_contents('php://input'), true);
$cartId = intval($data['id'] ?? 0);
$userId = $_SESSION['user_id'];

$stmt = $db->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $cartId, $userId);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Item dihapus dari keranjang']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus']);
}

$stmt->close();
$db->close();
?>