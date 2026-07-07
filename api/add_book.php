<?php
header('Content-Type: application/json');
session_start();
require_once '../config/database.php';

if (!isAdmin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$database = new Database();
$db = $database->getConnection();

$data = $_POST;

$title = $data['title'] ?? '';
$author = $data['author'] ?? '';
$price = $data['price'] ?? 0;
$stock = $data['stock'] ?? 0;
$category = $data['category'] ?? 'All';
$cover = $data['cover'] ?? 'pict/default-cover.jpg';

if (empty($title) || empty($author) || $price < 0 || $stock < 0) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
    exit();
}

// Cek duplikat
$check = $db->prepare("SELECT id FROM books WHERE title = ?");
$check->bind_param("s", $title);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Buku dengan judul ini sudah ada']);
    $check->close();
    $db->close();
    exit();
}
$check->close();

$stmt = $db->prepare("INSERT INTO books (title, author, price, stock, cover, category) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssdiss", $title, $author, $price, $stock, $cover, $category);

if ($stmt->execute()) {
    $newId = $db->insert_id;
    echo json_encode(['success' => true, 'message' => 'Buku berhasil ditambahkan', 'id' => $newId]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menambahkan buku: ' . $stmt->error]);
}

$stmt->close();
$db->close();
?>