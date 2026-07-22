<?php
include_once __DIR__ . '/config/session.php';
include_once __DIR__ . '/config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['status' => 'error', 'message' => 'Unauthorized access. Please log in.']);
  exit();
}

$user_id = $_SESSION['user_id'];
$otpInput = isset($_POST['otp']) ? trim($_POST['otp']) : '';

if (empty($otpInput)) {
  echo json_encode(['status' => 'error', 'message' => 'Please enter the OTP.']);
  exit();
}

if (!isset($_SESSION['delete_account_otp']) || !isset($_SESSION['delete_account_otp_time'])) {
  echo json_encode(['status' => 'error', 'message' => 'No OTP request found. Please request a new OTP.']);
  exit();
}

$sessionOtp = $_SESSION['delete_account_otp'];
$sessionTime = $_SESSION['delete_account_otp_time'];

// Check expiry: 10 minutes (600 seconds)
if (time() - $sessionTime > 600) {
  unset($_SESSION['delete_account_otp']);
  unset($_SESSION['delete_account_otp_time']);
  echo json_encode(['status' => 'error', 'message' => 'OTP has expired. Please request a new one.']);
  exit();
}

if ($otpInput !== $sessionOtp) {
  echo json_encode(['status' => 'error', 'message' => 'Invalid OTP. Please try again.']);
  exit();
}

// Successful OTP verification! Update user record (Soft Delete)
// Fetch profile image filename to delete from disk first
$imgQuery = $conn->prepare("SELECT image FROM users WHERE id = ?");
$imgQuery->bind_param("i", $user_id);
$imgQuery->execute();
$imgRes = $imgQuery->get_result()->fetch_assoc();
if ($imgRes && !empty($imgRes['image'])) {
  $imageName = $imgRes['image'];
  $imagePath = __DIR__ . "/uploads/user_image/" . $imageName;
  if (file_exists($imagePath)) {
    @unlink($imagePath);
  }
}
$imgQuery->close();

// Append '_deleted_TIMESTAMP' to the email to release it for new registrations and clear image filename
$stmt = $conn->prepare("UPDATE users SET deleted_at = NOW(), email = CONCAT(email, '_deleted_', UNIX_TIMESTAMP()), image = '' WHERE id = ?");
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
  // Clear user sessions
  unset($_SESSION['user_id']);
  unset($_SESSION['user_name']);
  unset($_SESSION['recently_viewed']);
  unset($_SESSION['delete_account_otp']);
  unset($_SESSION['delete_account_otp_time']);
  session_destroy();

  echo json_encode(['status' => 'success', 'message' => 'Your account has been successfully deleted.']);
} else {
  echo json_encode(['status' => 'error', 'message' => 'Failed to delete account. Please try again.']);
}
?>
