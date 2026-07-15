<?php
// Buffer all output so any stray PHP warning/notice never corrupts the JSON response
ob_start();

// This endpoint must ALWAYS return clean JSON — never let PHP dump HTML errors into the response
ini_set('display_errors', '0');
error_reporting(E_ALL);

include_once __DIR__ . '/config/session.php';
include 'config/db.php';

header('Content-Type: application/json');

function respond($data)
{
  // Discard any warning/notice text that may have been buffered before this point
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

  // Make sure this order belongs to the logged-in user
  $stmt = $conn->prepare("SELECT order_status FROM orders WHERE order_id = ? AND user_id = ?");
  if (!$stmt) {
    respond(["success" => false, "message" => "Server error (lookup). Please try again."]);
  }
  $stmt->bind_param("ii", $order_id, $user_id);
  $stmt->execute();
  $order = $stmt->get_result()->fetch_assoc();

  if (!$order) {
    respond(["success" => false, "message" => "Order not found."]);
  }

  $status = strtolower((string) $order['order_status']);

  // Only allow cancelling before it has been delivered
  if (!in_array($status, ['pending', 'confirmed', 'shipped'], true)) {
    respond(["success" => false, "message" => "This order can no longer be cancelled."]);
  }

  $conn->begin_transaction();

  // Restore stock for every item in this order
  $itemStmt = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
  $itemStmt->bind_param("i", $order_id);
  $itemStmt->execute();
  $items = $itemStmt->get_result();

  $restoreStmt = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");

  while ($item = $items->fetch_assoc()) {
    $qty = (int) $item['quantity'];
    $pid = (int) $item['product_id'];
    $restoreStmt->bind_param("ii", $qty, $pid);
    $restoreStmt->execute();
  }

  // Mark the order as cancelled
  $updStmt = $conn->prepare("UPDATE orders SET order_status = 'Cancelled' WHERE order_id = ? AND user_id = ?");
  $updStmt->bind_param("ii", $order_id, $user_id);
  $updStmt->execute();

  $conn->commit();

  respond(["success" => true, "message" => "Order cancelled."]);
} catch (\Throwable $e) {
  if ($conn->in_transaction ?? false) {
    $conn->rollback();
  } else {
    // in_transaction property isn't always available; rollback is harmless if no transaction is active
    @$conn->rollback();
  }
  respond(["success" => false, "message" => "Could not cancel order. Please try again."]);
}
