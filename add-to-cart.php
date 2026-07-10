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

// Already in cart?
$check = $conn->query("
    SELECT *
    FROM cart
    WHERE user_id='$user_id'
    AND product_id='$product_id'
");

if ($check->num_rows > 0) {

  $conn->query("
        UPDATE cart
        SET quantity = quantity + $qty
        WHERE user_id='$user_id'
        AND product_id='$product_id'
    ");
} else {

  $conn->query("
        INSERT INTO cart (user_id, product_id, quantity)
        VALUES ('$user_id', '$product_id', '$qty')
    ");
}

header("Location: cart.php");
exit();
