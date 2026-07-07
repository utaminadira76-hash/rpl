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
$stock = intval($data['stock'] ?? -1);

if ($stock < 0) {
    echo json_encode(['success' => false, 'message' => 'Stok tidak valid']);
    exit();
}

$db = new mysqli('localhost', 'root', '', 'bookbase');

if ($db->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Koneksi gagal']);
    exit();
}

$stmt = $db->prepare("UPDATE books SET stock = ? WHERE id = ?");
$stmt->bind_param("ii", $stock, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Stok berhasil diperbarui']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal update']);
}

$stmt->close();
$db->close();
?>