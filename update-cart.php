<?php
include_once __DIR__ . '/config/session.php';
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  die("Please login again.");
}

$user_id    = (int) $_SESSION['user_id'];
$product_id = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
$change     = isset($_POST['change']) ? (int) $_POST['change'] : 0;

if ($product_id <= 0 || $change === 0) {
  http_response_code(400);
  die("Invalid request.");
}

// If increasing quantity, make sure enough stock is available
if ($change > 0) {
  $stockStmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
  $stockStmt->bind_param("i", $product_id);
  $stockStmt->execute();
  $product = $stockStmt->get_result()->fetch_assoc();

  $cartStmt = $conn->prepare("SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?");
  $cartStmt->bind_param("ii", $user_id, $product_id);
  $cartStmt->execute();
  $cartRow = $cartStmt->get_result()->fetch_assoc();

  $currentQty = $cartRow['quantity'] ?? 0;

  if (!$product || ($currentQty + $change) > $product['stock']) {
    http_response_code(409);
    die("Not enough stock available.");
  }
}

$stmt = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?");
$stmt->bind_param("iii", $change, $user_id, $product_id);
$stmt->execute();

// Clean up any items that dropped to zero or below — scoped to this user only
$cleanup = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND quantity <= 0");
$cleanup->bind_param("i", $user_id);
$cleanup->execute();

echo "ok";
