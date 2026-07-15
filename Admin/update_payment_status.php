<?php
include_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/config/db.php';

// Only logged-in admin can update payment status
if (!isset($_SESSION['admin'])) {
  http_response_code(403);
  die("Unauthorized");
}

$order_id = isset($_POST['order_id']) ? (int) $_POST['order_id'] : 0;
$status   = $_POST['status'] ?? '';

$allowedStatuses = ['Pending', 'Paid'];

if ($order_id <= 0 || !in_array($status, $allowedStatuses, true)) {
  http_response_code(400);
  die("Invalid request status");
}

$paymentDate = ($status === 'Paid') ? date('Y-m-d H:i:s') : null;

$stmt = $conn->prepare("UPDATE orders SET payment_status = ?, payment_date = ? WHERE order_id = ?");
$stmt->bind_param("ssi", $status, $paymentDate, $order_id);
$stmt->execute();

echo "ok";
