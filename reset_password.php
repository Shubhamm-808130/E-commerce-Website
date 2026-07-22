<?php
include("includes/header.php");
if (!isset($conn)) {
  require_once __DIR__ . '/config/db.php';
}

$error_msg = "";
$success_msg = "";

$email = isset($_GET['email']) ? trim($_GET['email']) : '';
$otp = isset($_GET['otp']) ? trim($_GET['otp']) : '';

// Process form submission
if (isset($_POST['reset_password'])) {
  $email = trim($_POST['email'] ?? '');
  $otp = trim($_POST['otp'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm_password = $_POST['confirm_password'] ?? '';

  if (empty($email) || empty($otp) || empty($password) || empty($confirm_password)) {
    $error_msg = "Please fill in all fields.";
  } elseif ($password !== $confirm_password) {
    $error_msg = "Passwords do not match.";
  } elseif (strlen($password) < 6) {
    $error_msg = "Password must be at least 6 characters long.";
  } else {
    // Query to find user with matching OTP and non-expired token
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ? AND reset_token = ? AND reset_token_expire > NOW() LIMIT 1");
    $stmt->bind_param("ss", $email, $otp);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
      $error_msg = "Invalid OTP code, incorrect email, or the OTP has expired. Please try again.";
    } else {
      $user_data = $result->fetch_assoc();
      $user_id = $user_data['id'];

      if (password_verify($password, $user_data['password'])) {
        $error_msg = "Your new password cannot be the same as your old password. Please choose a different password.";
      } else {
        // Hash the new password
        $new_hash = password_hash($password, PASSWORD_DEFAULT);

        // Update user record and clear reset token info
        $update_stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expire = NULL WHERE id = ?");
        $update_stmt->bind_param("si", $new_hash, $user_id);

        if ($update_stmt->execute()) {
          $success_msg = "Your password has been reset successfully! You can now log in with your new password.";
          $email = ""; // clear form values
          $otp = "";
        } else {
          $error_msg = "Something went wrong. Please try again later.";
        }
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password - Laddoo</title>
  <link rel="stylesheet" href="assets/css/footer.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8fafc;
      color: #334155;
    }

    .reset-container {
      max-width: 500px;
      margin: 60px auto;
      padding: 0 15px;
    }

    .reset-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
      padding: 40px;
      border-top: 5px solid #ff7a18;
      transition: all 0.3s ease;
    }

    .reset-title {
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 15px;
      text-align: center;
    }

    .reset-subtitle {
      font-size: 0.95rem;
      color: #64748b;
      margin-bottom: 25px;
      text-align: center;
      line-height: 1.5;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-control-custom {
      width: 100%;
      padding: 12px 16px;
      font-size: 1rem;
      border-radius: 8px;
      border: 1px solid #cbd5e1;
      background-color: #f8fafc;
      outline: none;
      transition: all 0.3s ease;
    }

    .form-control-custom:focus {
      border-color: #ff7a18;
      box-shadow: 0 0 0 3px rgba(255, 122, 24, 0.15);
      background-color: #ffffff;
    }

    .btn-reset {
      background: linear-gradient(135deg, #ff7a18, #ffaf40);
      color: white;
      font-weight: 600;
      padding: 12px;
      border: none;
      border-radius: 8px;
      width: 100%;
      cursor: pointer;
      font-size: 1rem;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(255, 122, 24, 0.2);
    }

    .btn-reset:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(255, 122, 24, 0.3);
    }

    .btn-reset:active {
      transform: translateY(0);
    }

    .alert {
      padding: 14px;
      border-radius: 8px;
      font-size: 0.95rem;
      margin-bottom: 20px;
      line-height: 1.5;
    }

    .alert-danger {
      background-color: #fef2f2;
      color: #991b1b;
      border: 1px solid #fee2e2;
    }

    .alert-success {
      background-color: #f0fdf4;
      color: #166534;
      border: 1px solid #dcfce7;
    }

    .back-to-home {
      display: block;
      text-align: center;
      margin-top: 20px;
      font-size: 0.9rem;
      color: #64748b;
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .back-to-home:hover {
      color: #ff7a18;
    }
  </style>
</head>
<body>
  <div class="reset-container">
    <div class="reset-card">
      <h3 class="reset-title">Reset Password</h3>
      <?php if (isset($_GET['status']) && $_GET['status'] === 'sent' && empty($success_msg) && empty($error_msg)): ?>
        <div class="alert alert-success">
          ✅ An OTP code has been sent to your email. Please check your inbox and enter it below.
        </div>
      <?php endif; ?>
      <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger">
          ⚠️ <?php echo htmlspecialchars($error_msg); ?>
        </div>
      <?php endif; ?>
      <?php if (!empty($success_msg)): ?>
        <div class="alert alert-success">
          ✅ <?php echo htmlspecialchars($success_msg); ?>
        </div>
      <?php endif; ?>
      <?php if (empty($success_msg)): ?>
        <p class="reset-subtitle">Enter the 6-digit OTP code sent to your email and choose a new password.</p>
        <form method="post" action="reset_password.php">
          <div class="form-group">
            <input type="email" name="email" class="form-control-custom" placeholder="Email Address" required value="<?php echo htmlspecialchars($email); ?>">
          </div>
          <div class="form-group">
            <input type="text" name="otp" class="form-control-custom" placeholder="6-Digit OTP Code" required maxlength="6" pattern="\d{6}" title="Please enter a 6-digit number" value="<?php echo htmlspecialchars($otp); ?>">
          </div>
          <div class="form-group">
            <input type="password" name="password" class="form-control-custom" placeholder="New Password" required minlength="6">
          </div>
          <div class="form-group">
            <input type="password" name="confirm_password" class="form-control-custom" placeholder="Confirm New Password" required minlength="6">
          </div>
          <button type="submit" name="reset_password" class="btn-reset">Update Password</button>
        </form>
      <?php endif; ?>
      <a href="Myproject.php" class="back-to-home">← Back to Home / Login</a>
    </div>
  </div>
  <?php include("includes/footer.php"); ?>
</body>
</html>