<?php
ob_start();
ini_set('display_errors', '0');
error_reporting(E_ALL);

include_once __DIR__ . '/config/session.php';
include 'config/db.php';

header('Content-Type: application/json');

function respond($data)
{
  ob_end_clean();
  echo json_encode($data);
  exit;
}

try {
  if (!isset($_SESSION['user_id'])) {
    respond(["success" => false, "message" => "Please login again."]);
  }

  $user_id  = (int) $_SESSION['user_id'];
  $order_id = isset($_POST['order_id']) ? (int) $_POST['order_id'] : 0;

  if ($order_id <= 0) {
    respond(["success" => false, "message" => "Invalid order."]);
  }

  // Fetch the order
  $stmt = $conn->prepare("SELECT order_status, order_date FROM orders WHERE order_id = ? AND user_id = ?");
  if (!$stmt) {
    respond(["success" => false, "message" => "Server error. Please try again."]);
  }
  $stmt->bind_param("ii", $order_id, $user_id);
  $stmt->execute();
  $order = $stmt->get_result()->fetch_assoc();

  if (!$order) {
    respond(["success" => false, "message" => "Order not found."]);
  }

  $status = strtolower(trim((string) $order['order_status']));

  // Returns can only be requested on strictly 'Delivered' orders
  if ($status !== 'delivered') {
    respond(["success" => false, "message" => "Only delivered orders can be returned."]);
  }

  // Restrict return time to 7 days of ordering
  $orderTime = strtotime($order['order_date']);
  $daysSinceOrder = (time() - $orderTime) / 86400;
  if ($daysSinceOrder > 7) {
    respond(["success" => false, "message" => "Return request rejected. Returns are only allowed within 7 days of ordering."]);
  }

  // Update order status to 'Returned'
  $updStmt = $conn->prepare("UPDATE orders SET order_status = 'Returned' WHERE order_id = ? AND user_id = ?");
  $updStmt->bind_param("ii", $order_id, $user_id);
  $updStmt->execute();

  respond(["success" => true, "message" => "Return request registered successfully."]);
} catch (\Throwable $e) {
  respond(["success" => false, "message" => "Could not register return. Please try again."]);
}
