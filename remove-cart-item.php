<?php
include_once __DIR__ . '/config/session.php';
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  die("Please login again.");
}

$user_id    = (int) $_SESSION['user_id'];
$product_id = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
$weight_multiplier = isset($_POST['weight_multiplier']) ? (float)$_POST['weight_multiplier'] : 1.00;

if ($product_id <= 0) {
  http_response_code(400);
  die("Invalid request.");
}

$stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ? AND weight_multiplier = ?");
$stmt->bind_param("iid", $user_id, $product_id, $weight_multiplier);
$stmt->execute();

echo "ok";
