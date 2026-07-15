<?php
include_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_id = (int)$_SESSION['user_id'];
  $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
  $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 5;
  $review_text = trim($_POST['review_text'] ?? '');

  // Validate rating boundary
  if ($rating < 1) $rating = 1;
  if ($rating > 5) $rating = 5;

  if ($product_id > 0) {
    // Check if user has already reviewed this product to avoid duplicate spamming
    $checkStmt = $conn->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ?");
    $checkStmt->bind_param("ii", $user_id, $product_id);
    $checkStmt->execute();
    $checkRes = $checkStmt->get_result();

    if ($checkRes->num_rows > 0) {
      // Update existing review
      $existing = $checkRes->fetch_assoc();
      $updateStmt = $conn->prepare("UPDATE reviews SET rating = ?, review_text = ?, created_at = NOW() WHERE id = ?");
      $updateStmt->bind_param("isi", $rating, $review_text, $existing['id']);
      $updateStmt->execute();
    } else {
      // Insert new review
      $insertStmt = $conn->prepare("INSERT INTO reviews (user_id, product_id, rating, review_text) VALUES (?, ?, ?, ?)");
      $insertStmt->bind_param("iiis", $user_id, $product_id, $rating, $review_text);
      $insertStmt->execute();
    }
  }
  
  header("Location: product.php?id=" . $product_id);
  exit();
} else {
  header("Location: Myproject.php");
  exit();
}
?>
