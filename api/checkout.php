<?php
header('Content-Type: application/json');
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login dulu']);
    exit();
}

$userId = $_SESSION['user_id'];

// Koneksi database
$db = new mysqli('localhost', 'root', '', 'bookbase');

if ($db->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal']);
    exit();
}

// Ambil cart user
$cartQuery = "SELECT c.id as cart_id, c.qty, b.id as book_id, b.title, b.price, b.stock 
              FROM cart c 
              JOIN books b ON c.book_id = b.id 
              WHERE c.user_id = ?";
$cartStmt = $db->prepare($cartQuery);
$cartStmt->bind_param("i", $userId);
$cartStmt->execute();
$cartResult = $cartStmt->get_result();
$cartItems = [];

while ($row = $cartResult->fetch_assoc()) {
    $cartItems[] = $row;
}
$cartStmt->close();

if (count($cartItems) === 0) {
    echo json_encode(['success' => false, 'message' => 'Keranjang kosong']);
    $db->close();
    exit();
}

// Cek stok
foreach ($cartItems as $item) {
    if ($item['stock'] < $item['qty']) {
        echo json_encode(['success' => false, 'message' => "Stok '{$item['title']}' tidak cukup (tersedia: {$item['stock']})"]);
        $db->close();
        exit();
    }
}

// Hitung total
$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['qty'];
}

// Mulai transaksi
$db->begin_transaction();

try {
    $invoice = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);
    $paymentMethod = 'QRIS';
    
    // Insert order
    $orderStmt = $db->prepare("INSERT INTO orders (invoice, user_id, total, payment_method, status) VALUES (?, ?, ?, ?, 'Lunas')");
    $orderStmt->bind_param("sids", $invoice, $userId, $total, $paymentMethod);
    $orderStmt->execute();
    $orderId = $db->insert_id;
    $orderStmt->close();
    
    // Insert items & update stok
    foreach ($cartItems as $item) {
        $subtotal = $item['price'] * $item['qty'];
        
        $itemStmt = $db->prepare("INSERT INTO order_items (order_id, book_id, qty, price, subtotal) VALUES (?, ?, ?, ?, ?)");
        $itemStmt->bind_param("iiidd", $orderId, $item['book_id'], $item['qty'], $item['price'], $subtotal);
        $itemStmt->execute();
        $itemStmt->close();
        
        $updateStmt = $db->prepare("UPDATE books SET stock = stock - ? WHERE id = ?");
        $updateStmt->bind_param("ii", $item['qty'], $item['book_id']);
        $updateStmt->execute();
        $updateStmt->close();
    }
    
    // Clear cart
    $clearStmt = $db->prepare("DELETE FROM cart WHERE user_id = ?");
    $clearStmt->bind_param("i", $userId);
    $clearStmt->execute();
    $clearStmt->close();
    
    $db->commit();
    
    // Simulasi: 80% sukses, 20% gagal
$pembayaranSukses = rand(1, 100) <= 80;

if ($pembayaranSukses) {
    $db->commit();
    echo json_encode([
        'success' => true,
        'message' => 'Pembayaran berhasil!',
        'invoice' => $invoice,
        'total' => $total
    ]);
} else {
    $db->rollback();
    echo json_encode([
        'success' => false,
        'message' => 'Pembayaran gagal! Saldo tidak mencukupi. Silakan coba lagi.'
    ]);
}

} catch (Exception $e) {
    $db->rollback();
    echo json_encode(['success' => false, 'message' => 'Gagal: ' . $e->getMessage()]);
}

$db->close();
?>