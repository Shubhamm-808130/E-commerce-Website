<?php
include_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/db.php';

header('Content-Type: application/json');

// Check remove action
if (isset($_POST['action']) && $_POST['action'] === 'remove') {
  unset($_SESSION['coupon']);
  echo json_encode(['status' => 'success', 'message' => 'Coupon removed.']);
  exit;
}

$code = isset($_POST['code']) ? strtoupper(trim($_POST['code'])) : '';
$subtotal = isset($_POST['subtotal']) ? (float)$_POST['subtotal'] : 0.0;

if ($code === '') {
  echo json_encode(['status' => 'error', 'message' => 'Please enter a coupon code.']);
  exit;
}

// Check if this coupon code belongs to the user-specific promo spin pool
$checkPromo = $conn->prepare("SELECT * FROM user_coupons WHERE coupon_code = ? LIMIT 1");
$checkPromo->bind_param("s", $code);
$checkPromo->execute();
$promoRes = $checkPromo->get_result();

if ($promoRes->num_rows > 0) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Please log in to use this coupon.']);
        exit;
    }

    $user_id = (int)$_SESSION['user_id'];

    // Check if the current logged-in user owns this active promo coupon
    $userPromo = $conn->prepare("SELECT * FROM user_coupons WHERE coupon_code = ? AND user_id = ? AND is_used = 0 AND expires_at > NOW() LIMIT 1");
    $userPromo->bind_param("si", $code, $user_id);
    $userPromo->execute();
    $userPromoRes = $userPromo->get_result();

    if ($userPromoRes->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'This coupon has expired or is invalid for your account.']);
        exit;
    }
}

$stmt = $conn->prepare("SELECT * FROM coupons WHERE code = ? AND status = 1 LIMIT 1");
$stmt->bind_param("s", $code);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
  $coupon = $res->fetch_assoc();

  // Check expiry
  if ($coupon['expiry_date'] !== null && strtotime($coupon['expiry_date']) < strtotime(date('Y-m-d'))) {
    echo json_encode(['status' => 'error', 'message' => 'This coupon has expired.']);
    exit;
  }

  // Check min order amount
  if ($subtotal < (float)$coupon['min_order_amount']) {
    echo json_encode([
      'status' => 'error',
      'message' => 'Minimum order amount to use this coupon is ₹' . number_format($coupon['min_order_amount'], 2) . '.'
    ]);
    exit;
  }

  // Calculate discount
  $discount_amount = 0.0;
  if ($coupon['type'] === 'percentage') {
    $discount_amount = ($subtotal * (float)$coupon['discount']) / 100.0;
  } else {
    // Flat
    $discount_amount = (float)$coupon['discount'];
  }

  // Cap discount at subtotal
  if ($discount_amount > $subtotal) {
    $discount_amount = $subtotal;
  }

  // Save to session
  $_SESSION['coupon'] = [
    'code' => $coupon['code'],
    'type' => $coupon['type'],
    'discount' => (float)$coupon['discount'],
    'discount_amount' => $discount_amount,
    'min_order_amount' => (float)$coupon['min_order_amount']
  ];

  echo json_encode([
    'status' => 'success',
    'code' => $coupon['code'],
    'discount_amount' => $discount_amount,
    'message' => 'Coupon "' . $coupon['code'] . '" applied successfully!'
  ]);
  exit;
} else {
  echo json_encode(['status' => 'error', 'message' => 'Invalid or inactive coupon code.']);
  exit;
}
?>