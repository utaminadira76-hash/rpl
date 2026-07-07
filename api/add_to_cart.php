<?php
header('Content-Type: application/json');
session_start();
require_once '../config/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login dulu']);
    exit();
}

// Ambil input
$input = json_decode(file_get_contents('php://input'), true);
$userId = $_SESSION['user_id'];
$bookId = intval($input['book_id'] ?? 0);
$qty = intval($input['qty'] ?? 1);

if ($bookId <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID buku tidak valid']);
    exit();
}

// Koneksi database
$db = new mysqli('localhost', 'root', '', 'bookbase');

if ($db->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Koneksi gagal']);
    exit();
}

// Cek stok buku
$checkBook = $db->prepare("SELECT id, title, stock FROM books WHERE id = ?");
$checkBook->bind_param("i", $bookId);
$checkBook->execute();
$bookResult = $checkBook->get_result();

if ($bookResult->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Buku tidak ditemukan']);
    exit();
}

$book = $bookResult->fetch_assoc();

if ($book['stock'] < $qty) {
    echo json_encode(['success' => false, 'message' => 'Stok tidak cukup']);
    exit();
}

// Cek apakah sudah ada di keranjang
$checkCart = $db->prepare("SELECT id, qty FROM cart WHERE user_id = ? AND book_id = ?");
$checkCart->bind_param("ii", $userId, $bookId);
$checkCart->execute();
$cartResult = $checkCart->get_result();

if ($cartResult->num_rows > 0) {
    // Update qty
    $cartItem = $cartResult->fetch_assoc();
    $newQty = $cartItem['qty'] + $qty;
    
    $update = $db->prepare("UPDATE cart SET qty = ? WHERE id = ?");
    $update->bind_param("ii", $newQty, $cartItem['id']);
    $update->execute();
} else {
    // Insert baru
    $insert = $db->prepare("INSERT INTO cart (user_id, book_id, qty) VALUES (?, ?, ?)");
    $insert->bind_param("iii", $userId, $bookId, $qty);
    $insert->execute();
}

echo json_encode([
    'success' => true, 
    'message' => $book['title'] . ' ditambahkan ke keranjang'
]);

$db->close();
?>