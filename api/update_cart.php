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
$qty = intval($data['qty'] ?? 1);
$userId = $_SESSION['user_id'];

if ($cartId <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID cart tidak valid']);
    $db->close();
    exit();
}

if ($qty < 1) {
    $stmt = $db->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cartId, $userId);
    $stmt->execute();
    echo json_encode(['success' => true, 'message' => 'Item dihapus']);
} else {
    $stmt = $db->prepare("UPDATE cart SET qty = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("iii", $qty, $cartId, $userId);
    $stmt->execute();
    echo json_encode(['success' => true, 'message' => 'Qty diperbarui']);
}

$stmt->close();
$db->close();
?>