<?php
include("config/db.php");

$q = $_GET['q'];

$stmt = $conn->prepare("SELECT id, name, price, image FROM products WHERE name LIKE ? LIMIT 6");
$search = "%" . $q . "%";
$stmt->bind_param("s", $search);
$stmt->execute();

$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode($data);