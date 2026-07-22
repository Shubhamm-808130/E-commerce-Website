<?php
include 'config/db.php';

$pincode = trim($_POST['pincode'] ?? '');
$wants_json = isset($_POST['json']) && $_POST['json'] == 1;

// Basic sanity check — Indian pincodes are 6 digits
if (!preg_match('/^\d{6}$/', $pincode)) {
  if ($wants_json) {
    header('Content-Type: application/json');
    echo json_encode(["status" => "not_available", "message" => "Enter a valid 6-digit pincode"]);
  } else {
    echo "not_available";
  }
  exit;
}

// Fetch from API
$api_response = fetchPincodeDetails($pincode);
if (!$api_response) {
  if ($wants_json) {
    header('Content-Type: application/json');
    echo json_encode(["status" => "not_available", "message" => "Could not contact validation server"]);
  } else {
    echo "not_available";
  }
  exit;
}

$data = json_decode($api_response, true);
if (!is_array($data) || empty($data[0]) || ($data[0]['Status'] ?? '') !== 'Success' || empty($data[0]['PostOffice'])) {
  if ($wants_json) {
    header('Content-Type: application/json');
    echo json_encode(["status" => "not_available", "message" => "Pincode not found in India Post records"]);
  } else {
    echo "not_available";
  }
  exit;
}

$postOffice = $data[0]['PostOffice'][0];
$state = trim($postOffice['State'] ?? '');
$city = trim($postOffice['District'] ?? $postOffice['Circle'] ?? '');

// Verify if State is allowed in database
$stmt = $conn->prepare("SELECT id FROM allowed_states WHERE LOWER(TRIM(state_name)) = LOWER(TRIM(?)) AND status = 1 LIMIT 1");
$stmt->bind_param("s", $state);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
  if ($wants_json) {
    header('Content-Type: application/json');
    echo json_encode([
      "status" => "available",
      "city" => $city,
      "state" => $state,
      "message" => "✓ Delivery available in $city, $state"
    ]);
  } else {
    echo "available";
  }
} else {
  if ($wants_json) {
    header('Content-Type: application/json');
    echo json_encode([
      "status" => "not_available",
      "message" => "Sorry, we do not deliver to $state yet"
    ]);
  } else {
    echo "not_available";
  }
}

// Helper function to fetch from external postoffice API
function fetchPincodeDetails($pincode) {
  $url = "https://api.postalpincode.in/pincode/" . urlencode($pincode);
  if (function_exists('curl_init')) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 6);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    closeCurlSafely($ch);
    return $response;
  } else {
    $opts = [
      "http" => [
        "method" => "GET",
        "header" => "Accept: application/json\r\n",
        "timeout" => 6
      ]
    ];
    $context = stream_context_create($opts);
    return @file_get_contents($url, false, $context);
  }
}

function closeCurlSafely($ch) {
  if (is_resource($ch) || (is_object($ch) && $ch instanceof CurlHandle)) {
    curl_close($ch);
  }
}
?>