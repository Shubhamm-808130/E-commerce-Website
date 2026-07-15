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

// Only Pending, Confirmed, Shipped, and Delivered are allowed to be updated by admin
$allowedStatuses = ['Pending', 'Confirmed', 'Shipped', 'Delivered'];

if ($order_id <= 0 || !in_array($status, $allowedStatuses, true)) {
  http_response_code(400);
  die("Invalid request status");
}

// Fetch current order status from DB
$checkStmt = $conn->prepare("SELECT order_status FROM orders WHERE order_id = ?");
$checkStmt->bind_param("i", $order_id);
$checkStmt->execute();
$order = $checkStmt->get_result()->fetch_assoc();

if (!$order) {
  http_response_code(404);
  die("Order not found");
}

$currStatus = trim($order['order_status']);

// Terminal states for admin (Delivered, Cancelled, Returned) are irreversible
if ($currStatus === 'Delivered' || $currStatus === 'Cancelled' || $currStatus === 'Returned') {
  http_response_code(400);
  die("Delivered, Cancelled, or Returned orders cannot be updated by admin");
}

if ($status === 'Delivered') {
  $stmt = $conn->prepare("UPDATE orders SET order_status = ?, payment_status = 'Paid', payment_date = NOW() WHERE order_id = ?");
  $stmt->bind_param("si", $status, $order_id);
} else {
  $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
  $stmt->bind_param("si", $status, $order_id);
}
$stmt->execute();

echo "ok";
