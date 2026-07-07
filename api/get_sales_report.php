<?php
header('Content-Type: application/json');
session_start();
require_once '../config/database.php';

if (!isOwner()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$database = new Database();
$db = $database->getConnection();

$startDate = $_GET['start_date'] ?? '2000-01-01';
$endDate = $_GET['end_date'] ?? date('Y-m-d');

$stmt = $db->prepare("
    SELECT o.*, u.fullname as buyer_name,
           GROUP_CONCAT(CONCAT(b.title, ' (', oi.qty, ')') SEPARATOR ', ') as items
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN order_items oi ON o.id = oi.order_id
    JOIN books b ON oi.book_id = b.id
    WHERE o.status = 'Selesai' AND DATE(o.created_at) BETWEEN :start_date AND :end_date
    GROUP BY o.id
    ORDER BY o.created_at DESC
");
$stmt->bindParam(':start_date', $startDate);
$stmt->bindParam(':end_date', $endDate);
$stmt->execute();

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
$totalRevenue = array_sum(array_column($orders, 'total'));

echo json_encode([
    'success' => true,
    'data' => $orders,
    'total_transactions' => count($orders),
    'total_revenue' => $totalRevenue
]);
?>