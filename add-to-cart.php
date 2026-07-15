<?php
include_once __DIR__ . '/config/session.php';
include("config/db.php");

if (!isset($_POST['product_id'])) {
  die("invalid_request");
}

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$product_id = intval($_POST['product_id']);
$qty = isset($_POST['qty']) ? intval($_POST['qty']) : 1;

// Product check
$checkProduct = $conn->query("
    SELECT id, stock
    FROM products
    WHERE id='$product_id' AND status=1
");

if ($checkProduct->num_rows == 0) {
  die("invalid_product");
}

$product = $checkProduct->fetch_assoc();

if ($product['stock'] <= 0) {
  die("out_of_stock");
}

$weight_multiplier = isset($_POST['weight_multiplier']) ? (float)$_POST['weight_multiplier'] : 1.00;
if ($weight_multiplier <= 0) {
  $weight_multiplier = 1.00;
}

// Already in cart with this exact weight?
$check = $conn->query("
    SELECT *
    FROM cart
    WHERE user_id='$user_id'
    AND product_id='$product_id'
    AND weight_multiplier='$weight_multiplier'
");

if ($check->num_rows > 0) {
  $conn->query("
        UPDATE cart
        SET quantity = quantity + $qty
        WHERE user_id='$user_id'
        AND product_id='$product_id'
        AND weight_multiplier='$weight_multiplier'
    ");
} else {
  $conn->query("
        INSERT INTO cart (user_id, product_id, quantity, weight_multiplier)
        VALUES ('$user_id', '$product_id', '$qty', '$weight_multiplier')
    ");
}

if (isset($_POST['redirect_to_checkout']) && $_POST['redirect_to_checkout'] == '1') {
  header("Location: order_now.php?id=" . $product_id . "&weight=" . $weight_multiplier);
  exit();
} else {
  header("Location: cart.php");
  exit();
}
