<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$id = $_GET['id'] ?? 0;

$database = new Database();
$db = $database->getConnection();

$stmt = $db->prepare("SELECT * FROM books WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    echo json_encode(['success' => true, 'data' => $stmt->fetch(PDO::FETCH_ASSOC)]);
} else {
    echo json_encode(['success' => false, 'message' => 'Buku tidak ditemukan']);
}
?>