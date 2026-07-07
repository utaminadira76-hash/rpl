<?php
header('Content-Type: application/json');
session_start();
require_once '../config/database.php';

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$id = intval($data['id'] ?? 0);

$db = new mysqli('localhost', 'root', '', 'bookbase');
$stmt = $db->prepare("DELETE FROM users WHERE id = ? AND role != 'admin' AND role != 'owner'");
$stmt->bind_param("i", $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'User dihapus']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal hapus atau user admin/owner']);
}
$stmt->close();
$db->close();
?>