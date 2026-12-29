<?php
include_once __DIR__ . '/config/session.php';
include_once __DIR__ . '/config/db.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$lat = isset($data['latitude']) ? floatval($data['latitude']) : null;
$lng = isset($data['longitude']) ? floatval($data['longitude']) : null;

if ($lat !== null && $lng !== null) {
  $_SESSION['user_latitude'] = $lat;
  $_SESSION['user_longitude'] = $lng;
  
  // Update the latest visitor log entry in the current session with GPS coordinates
  $sess_id = session_id();
  
  $stmt = $conn->prepare("UPDATE visitor_logs SET latitude = ?, longitude = ? WHERE session_id = ? ORDER BY id DESC LIMIT 1");
  if ($stmt) {
    $stmt->bind_param("dds", $lat, $lng, $sess_id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(['status' => 'success']);
  } else {
    echo json_encode(['status' => 'error', 'message' => 'Query preparation failed']);
  }
} else {
  echo json_encode(['status' => 'error', 'message' => 'Invalid coordinates data']);
}
