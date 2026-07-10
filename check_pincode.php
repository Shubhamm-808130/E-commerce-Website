<?php
include 'config/db.php';

$pincode = trim($_POST['pincode'] ?? '');

// Basic sanity check — Indian pincodes are 6 digits
if (!preg_match('/^\d{6}$/', $pincode)) {
  echo "not_available";
  exit;
}

$stmt = $conn->prepare("SELECT id FROM delivery_pincodes WHERE pincode = ? LIMIT 1");
$stmt->bind_param("s", $pincode);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  echo "available";
} else {
  echo "not_available";
}
