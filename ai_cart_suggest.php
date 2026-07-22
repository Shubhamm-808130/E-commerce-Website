<?php
include_once __DIR__ . '/config/session.php';
include_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/includes/gemini_helper.php';

header('Content-Type: application/json');

// Rate Limiting: Max 10 cart recommendations requests per minute
if (!isset($_SESSION['ai_cart_requests'])) {
  $_SESSION['ai_cart_requests'] = [];
}
$now = time();
$_SESSION['ai_cart_requests'] = array_filter($_SESSION['ai_cart_requests'], function($t) use ($now) {
  return ($now - $t) < 60;
});
if (count($_SESSION['ai_cart_requests']) >= 10) {
  echo json_encode(['corrected' => false, 'products' => []]);
  exit();
}
$_SESSION['ai_cart_requests'][] = $now;

$cart_product_ids = [];
if (isset($_SESSION['user_id'])) {
  $uid = intval($_SESSION['user_id']);
  $res = $conn->query("SELECT product_id FROM cart WHERE user_id = $uid");
  while ($row = $res->fetch_assoc()) {
    $cart_product_ids[] = intval($row['product_id']);
  }
}

if (empty($cart_product_ids)) {
  echo json_encode(['corrected' => false, 'products' => []]);
  exit();
}

$not_in_ids = [84, 85, 86, 88, 98, 120];
$not_in_ids = array_merge($not_in_ids, $cart_product_ids);
$not_in_clause = "AND id NOT IN (" . implode(',', $not_in_ids) . ")";

// Generate a cache key based on the current cart IDs
sort($cart_product_ids);
$cart_hash = md5(implode(',', $cart_product_ids));
$cache_key = 'ai_recs_' . $cart_hash;

$rec_ids = [];

if (isset($_SESSION[$cache_key])) {
  $rec_ids = $_SESSION[$cache_key];
} else {
  // Query candidates
  $candidatesRes = $conn->query("SELECT id, name FROM products WHERE status = 1 $not_in_clause");
  if ($candidatesRes && $candidatesRes->num_rows > 0) {
    $candidates = [];
    while ($cRow = $candidatesRes->fetch_assoc()) {
      $candidates[] = $cRow['name'] . " (ID: " . $cRow['id'] . ")";
    }

    // Get cart item names
    $cart_names = [];
    $cartItemsRes = $conn->query("SELECT name FROM products WHERE id IN (" . implode(',', $cart_product_ids) . ")");
    while ($cItem = $cartItemsRes->fetch_assoc()) {
      $cart_names[] = $cItem['name'];
    }

    $prompt = "The user has these items in their shopping cart: " . implode(', ', $cart_names) . ".\nChoose 2 product recommendations from this candidate list that pair best or are popular additions: " . implode(', ', $candidates) . ".\nReturn ONLY the product IDs of the 2 chosen items as a comma-separated list (e.g. '90, 110'). Do not write any explanation, just the IDs or 'none'.";

    $recResponse = callGeminiAPI($prompt, "You are a shopping cart recommendation engine. Output only comma-separated product IDs.");
    if ($recResponse && $recResponse !== 'none') {
      $raw_ids = explode(',', $recResponse);
      foreach ($raw_ids as $rid) {
        $clean_id = intval(trim($rid));
        if ($clean_id > 0) {
          $rec_ids[] = $clean_id;
        }
      }
      if (!empty($rec_ids)) {
        $_SESSION[$cache_key] = $rec_ids;
      }
    }
  }
}

// Fetch details for recommended IDs
if (!empty($rec_ids)) {
  $rec_list = implode(',', $rec_ids);
  $sug_query = "SELECT id, name, price, offer_price, image FROM products WHERE id IN ($rec_list) AND status = 1 LIMIT 4";
  $sug_result = $conn->query($sug_query);
  $sugData = [];
  if ($sug_result) {
    while ($row = $sug_result->fetch_assoc()) {
      $price = (!empty($row['offer_price']) && $row['offer_price'] > 0) ? $row['offer_price'] : $row['price'];
      $sugData[] = [
        "product_id" => $row['id'],
        "name" => $row['name'],
        "price" => $price,
        "image" => "Admin/uploads/" . $row['image']
      ];
    }
    echo json_encode(['corrected' => true, 'products' => $sugData]);
    exit();
  }
}

echo json_encode(['corrected' => false, 'products' => []]);