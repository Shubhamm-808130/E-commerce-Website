<?php
include_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/config/db.php';

$msg = "";
$msgType = "danger";

$username = isset($_GET['username']) ? trim($_GET['username']) : '';
$otp = isset($_GET['otp']) ? trim($_GET['otp']) : '';

if (isset($_POST['reset_password'])) {
  $username = trim($_POST['username'] ?? '');
  $otp = trim($_POST['otp'] ?? '');
  $newPass = $_POST['new_password'] ?? '';
  $confirmPass = $_POST['confirm_password'] ?? '';

  if (empty($username) || empty($otp) || empty($newPass) || empty($confirmPass)) {
    $msg = "Please fill in all fields.";
    $msgType = "danger";
  } elseif (strlen($newPass) < 6) {
    $msg = "Password must be at least 6 characters.";
    $msgType = "danger";
  } elseif ($newPass !== $confirmPass) {
    $msg = "Passwords do not match.";
    $msgType = "danger";
  } else {
    // Verify OTP code in database
    $stmt = $conn->prepare("SELECT username, expires_at FROM admin_password_resets WHERE username = ? AND token = ? LIMIT 1");
    $stmt->bind_param("ss", $username, $otp);
    $stmt->execute();
    $reset = $stmt->get_result()->fetch_assoc();

    if ($reset && strtotime($reset['expires_at']) >= time()) {
      $hash = password_hash($newPass, PASSWORD_DEFAULT);

      // Update admin password
      $upd = $conn->prepare("UPDATE admin SET password = ? WHERE username = ?");
      $upd->bind_param("ss", $hash, $username);
      $upd->execute();

      // Clear reset token entry
      $del = $conn->prepare("DELETE FROM admin_password_resets WHERE username = ?");
      $del->bind_param("s", $username);
      $del->execute();

      header("Location: login.php?reset=success");
      exit();
    } else {
      $msg = "Invalid OTP code, incorrect username, or the OTP has expired.";
      $msgType = "danger";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/dark_mode.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      background: linear-gradient(135deg, #ff4b2b, #ff416c);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .login-card {
      width: 100%;
      max-width: 420px;
      border-radius: 15px;
      backdrop-filter: blur(10px);
      background: rgba(255, 255, 255, 0.1);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      padding: 30px;
      color: #fff;
    }

    .login-card h3 {
      text-align: center;
      margin-bottom: 10px;
      font-weight: 600;
    }

    .login-card p.subtitle {
      text-align: center;
      font-size: 14px;
      opacity: 0.9;
      margin-bottom: 20px;
    }

    .form-control {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      color: #fff;
    }

    .form-control::placeholder {
      color: #ddd;
    }

    .form-control:focus {
      background: rgba(255, 255, 255, 0.3);
      box-shadow: none;
      color: #fff;
    }

    .btn-custom {
      background: #fff;
      color: #ff416c;
      font-weight: 600;
      border-radius: 25px;
      transition: 0.3s;
    }

    .btn-custom:hover {
      background: #ff416c;
      color: #fff;
    }

    .back-link {
      color: #fff;
      text-decoration: none;
      font-size: 14px;
      display: block;
      text-align: center;
      margin-top: 15px;
      opacity: 0.9;
    }

    .back-link:hover {
      color: #fff;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h3>Reset Password</h3>
    <?php if (isset($_GET['status']) && $_GET['status'] === 'sent' && empty($msg)): ?>
      <div class="alert alert-success bg-success text-white border-0">
        ✅ OTP code has been sent to your registered recovery email. Enter it below to reset your password.
      </div>
    <?php endif; ?>
    <?php if ($msg) { ?>
      <div class="alert alert-<?php echo $msgType; ?>"><?php echo htmlspecialchars($msg); ?></div>
    <?php } ?>
    <p class="subtitle">Enter your OTP and choose a new password.</p>
    <form method="post" class="mt-3">
      <input class="form-control mb-3" name="username" placeholder="Username" required value="<?php echo htmlspecialchars($username); ?>">
      <input class="form-control mb-3" name="otp" placeholder="6-Digit OTP Code" required maxlength="6" pattern="\d{6}" title="Please enter a 6-digit number" value="<?php echo htmlspecialchars($otp); ?>">
      <input class="form-control mb-3" type="password" name="new_password" placeholder="New Password" minlength="6" required>
      <input class="form-control mb-3" type="password" name="confirm_password" placeholder="Confirm Password" minlength="6" required>
      <button class="btn btn-custom w-100" name="reset_password">Update Password</button>
    </form>
    <a href="login.php" class="back-link">Back to Login</a>
  </div>
  <script src="assets/dark_mode.js"></script>
</body>
</html>