<?php
header('Content-Type: application/json');
session_start();
require_once '../config/database.php';

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$orderId = intval($data['id'] ?? 0);
$status = $data['status'] ?? '';

$allowedStatus = ['Lunas', 'Diproses', 'Selesai', 'Dibatalkan'];
if (!in_array($status, $allowedStatus)) {
    echo json_encode(['success' => false, 'message' => 'Status tidak valid']);
    exit();
}

$db = new mysqli('localhost', 'root', '', 'bookbase');

if ($db->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Koneksi gagal']);
    exit();
}

$stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $orderId);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => "Status diupdate ke '$status'"]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal update']);
}

$stmt->close();
$db->close();
?>