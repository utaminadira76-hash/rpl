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

if ($db->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Koneksi gagal']);
    exit();
}

$stmt = $db->prepare("DELETE FROM books WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Buku berhasil dihapus']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus']);
}

$stmt->close();
$db->close();
?>