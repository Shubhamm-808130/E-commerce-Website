<?php
include_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/config/db.php';

// Only logged-in admin can delete orders
if (!isset($_SESSION['admin'])) {
  http_response_code(403);
  die("Unauthorized");
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
  http_response_code(400);
  die("Invalid request");
}

// Clean up child rows first (order_items / order_addresses reference this order)
$delItems = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
$delItems->bind_param("i", $id);
$delItems->execute();

$delAddr = $conn->prepare("DELETE FROM order_addresses WHERE order_id = ?");
$delAddr->bind_param("i", $id);
$delAddr->execute();

$delOrder = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
$delOrder->bind_param("i", $id);
$delOrder->execute();

echo "ok";
