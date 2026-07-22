<?php
include("config/db.php");

$q = trim($_GET['q'] ?? '');

if ($q === '') {
  echo json_encode([]);
  exit;
}

$stmt = $conn->prepare("SELECT id, name, price, offer_price, image FROM products WHERE name LIKE ? AND status = 1 AND id NOT IN (84, 85, 86, 88, 98, 120) ORDER BY name ASC LIMIT 8");
$search = "%" . $q . "%";
$stmt->bind_param("s", $search);
$stmt->execute();

$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
  $price = (!empty($row['offer_price']) && $row['offer_price'] > 0) ? $row['offer_price'] : $row['price'];

  $data[] = [
    "id"    => (int) $row['id'],
    "name"  => $row['name'],
    "price" => $price,
    "image" => "Admin/uploads/" . $row['image'],
  ];
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($data);