<?php
include_once __DIR__ . '/config/session.php';
include_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/includes/email_helper.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['status' => 'error', 'message' => 'Unauthorized access. Please log in.']);
  exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user email and name
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
  echo json_encode(['status' => 'error', 'message' => 'User not found.']);
  exit();
}
$user = $res->fetch_assoc();

$otp = (string) mt_rand(100000, 999999);
$_SESSION['delete_account_otp'] = $otp;
$_SESSION['delete_account_otp_time'] = time();

if (sendDeleteAccountOTPEmail($user['email'], $user['name'], $otp)) {
  echo json_encode(['status' => 'success', 'message' => 'OTP sent successfully to your email.']);
} else {
  echo json_encode(['status' => 'error', 'message' => 'Failed to send OTP email. Please try again.']);
}
?>
