<?php
include_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/config/db.php';

// Only logged-in admin can update order status
if (!isset($_SESSION['admin'])) {
  http_response_code(403);
  die("Unauthorized");
}

$order_id = isset($_POST['order_id']) ? (int) $_POST['order_id'] : 0;
$status   = $_POST['status'] ?? '';

$allowedStatuses = ['Pending', 'Confirmed', 'Shipped', 'Delivered', 'Cancelled'];

if ($order_id <= 0 || !in_array($status, $allowedStatuses, true)) {
  http_response_code(400);
  die("Invalid request");
}

$stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
$stmt->bind_param("si", $status, $order_id);
$stmt->execute();

echo "ok";
