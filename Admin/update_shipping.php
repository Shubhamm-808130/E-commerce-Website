<?php
include_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/config/db.php';

header('Content-Type: application/json');

// Only logged-in admin can update shipping info
if (!isset($_SESSION['admin'])) {
  http_response_code(403);
  echo json_encode(['success' => false, 'message' => 'Unauthorized']);
  exit();
}

$order_id     = isset($_POST['order_id']) ? (int) $_POST['order_id'] : 0;
$courier_name = trim($_POST['courier_name'] ?? '');
$tracking_id  = trim($_POST['tracking_id'] ?? '');
$tracking_url = trim($_POST['tracking_url'] ?? '');

if ($order_id <= 0) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'Invalid order ID']);
  exit();
}

// Update database
$stmt = $conn->prepare("UPDATE orders SET courier_name = ?, tracking_id = ?, tracking_url = ? WHERE order_id = ?");
$stmt->bind_param("sssi", $courier_name, $tracking_id, $tracking_url, $order_id);

if ($stmt->execute()) {
  echo json_encode(['success' => true, 'message' => 'Shipping details updated successfully']);
} else {
  http_response_code(500);
  echo json_encode(['success' => false, 'message' => 'Failed to update shipping details: ' . $conn->error]);
}
exit();
?>
