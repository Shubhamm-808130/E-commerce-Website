<?php
include_once __DIR__ . '/config/session.php';
include_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/includes/gemini_helper.php';

header('Content-Type: application/json');

// Rate Limiting: Max 15 search suggest requests per minute
if (!isset($_SESSION['ai_search_requests'])) {
  $_SESSION['ai_search_requests'] = [];
}
$now = time();
$_SESSION['ai_search_requests'] = array_filter($_SESSION['ai_search_requests'], function($t) use ($now) {
  return ($now - $t) < 60;
});
if (count($_SESSION['ai_search_requests']) >= 15) {
  echo json_encode(['corrected' => false, 'products' => []]);
  exit();
}
$_SESSION['ai_search_requests'][] = $now;

$q = trim($_GET['q'] ?? '');

if (empty($q)) {
  echo json_encode(['corrected' => false, 'products' => []]);
  exit();
}

// Fetch all active product names
$allProducts = [];
$pRes = $conn->query("SELECT name FROM products WHERE status = 1");
if ($pRes && $pRes->num_rows > 0) {
  while ($pRow = $pRes->fetch_assoc()) {
    $allProducts[] = $pRow['name'];
  }
}

if (!empty($allProducts)) {
  $productsList = implode(", ", $allProducts);
  $prompt = "The user searched for: '{$q}'.\nOur product catalog has these exact names: {$productsList}.\nFind if the search matches or is a misspelling/translation of one of our products. Return ONLY the exact product name from our catalog, or return 'none' if no match. Do not explain, return only the name or 'none'.";

  $correctedName = callGeminiAPI($prompt, "You are a database query assistant. Output only the matched product name or 'none'.");

  if ($correctedName) {
    $cleanCorrected = trim(strtolower($correctedName), " \t\n\r\0\x0B\"'*");
    
    $matchedProduct = null;
    foreach ($allProducts as $pName) {
      if (trim(strtolower($pName)) === $cleanCorrected) {
        $matchedProduct = $pName;
        break;
      }
    }

    if ($matchedProduct !== null) {
      // Fetch products matching the corrected name
      $stmt = $conn->prepare("SELECT id, name, price, offer_price, image, description FROM products WHERE name = ? AND status = 1");
      $stmt->bind_param("s", $matchedProduct);
    $stmt->execute();
    $res = $stmt->get_result();
    $products = [];
    while ($row = $res->fetch_assoc()) {
      $price = (!empty($row['offer_price']) && $row['offer_price'] > 0) ? $row['offer_price'] : $row['price'];
      $products[] = [
        'id' => (int) $row['id'],
        'name' => $row['name'],
        'price' => $price,
        'image' => $row['image']
      ];
    }
    $stmt->close();

    if (!empty($products)) {
      echo json_encode([
        'corrected' => true,
        'corrected_q' => $correctedName,
        'products' => $products
      ]);
      exit();
    }
  }
}
}

echo json_encode(['corrected' => false, 'products' => []]);