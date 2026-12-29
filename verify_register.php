<?php
include("includes/header.php");
if (!isset($conn)) {
  require_once __DIR__ . '/config/db.php';
}

$error_msg = "";
$success_msg = "";

$email = isset($_GET['email']) ? trim($_GET['email']) : '';
$otp = isset($_GET['otp']) ? trim($_GET['otp']) : '';

// 1. Process OTP Verification
if (isset($_POST['verify_otp'])) {
  $email = trim($_POST['email'] ?? '');
  $otp = trim($_POST['otp'] ?? '');

  if (empty($email) || empty($otp)) {
    $error_msg = "Please fill in all fields.";
  } else {
    // Check if the credentials match
    $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = ? AND verification_otp = ? AND is_verified = 0 LIMIT 1");
    $stmt->bind_param("ss", $email, $otp);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
      $error_msg = "Invalid OTP code, incorrect email, or your account is already verified.";
    } else {
      $user = $result->fetch_assoc();
      $user_id = $user['id'];
      $name = $user['name'];

      // Mark user as verified
      $upd = $conn->prepare("UPDATE users SET is_verified = 1, verification_otp = NULL WHERE id = ?");
      $upd->bind_param("i", $user_id);

      if ($upd->execute()) {
        // Auto-login after successful verification
        $old_sess_id = session_id();
        unset($_SESSION['user_id']);
        unset($_SESSION['user_name']);
        unset($_SESSION['recently_viewed']);
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_name'] = $name;

        // Link previous guest visitor logs under this session to the registered user
        $updateLogs = $conn->prepare("UPDATE visitor_logs SET user_id = ? WHERE session_id = ? AND user_id IS NULL");
        if ($updateLogs) {
          $updateLogs->bind_param("is", $user_id, $old_sess_id);
          $updateLogs->execute();
          $updateLogs->close();
        }

        // Redirect to Myproject.php with JS
        echo "<script>alert('Account activated successfully! Welcome to Laddoo Store 🍬'); window.location.href='Myproject.php';</script>";
        exit();
      } else {
        $error_msg = "Something went wrong. Please try again later.";
      }
    }
  }
}

// 2. Process OTP Resend / Re-request
if (isset($_POST['resend_otp'])) {
  $email = trim($_POST['email'] ?? '');

  if (empty($email)) {
    $error_msg = "Please enter your email to resend OTP.";
  } else {
    // Enforce 60-second rate limit
    $now = time();
    $last_resend = $_SESSION['last_resend_time'] ?? 0;
    if ($now - $last_resend < 60) {
      $seconds_left = 60 - ($now - $last_resend);
      $error_msg = "Please wait {$seconds_left} seconds before requesting a new OTP.";
    } else {
      $stmt = $conn->prepare("SELECT id, name, is_verified FROM users WHERE email = ? LIMIT 1");
      $email_param = $email;
      $stmt->bind_param("s", $email_param);
      $stmt->execute();
      $res = $stmt->get_result();

      if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if ((int)$user['is_verified'] === 0) {
          $otp = (string) mt_rand(100000, 999999);

          $upd = $conn->prepare("UPDATE users SET verification_otp = ? WHERE id = ?");
          $upd->bind_param("si", $otp, $user['id']);

          if ($upd->execute()) {
            $_SESSION['last_resend_time'] = $now; // Set timestamp on successful database update
            require_once __DIR__ . '/includes/email_helper.php';
            if (sendRegistrationOTPEmail($email, $user['name'], $otp)) {
              $success_msg = "A new verification OTP code has been sent to your email!";
            } else {
              $otp_sim = "verify_register.php?email=" . urlencode($email) . "&otp=" . $otp;
              $error_msg = "Could not send email. Local simulation OTP link: <a href='$otp_sim'>Click to verify</a>";
            }
          }
        } else {
          $error_msg = "This email is already activated. Please login instead.";
        }
      } else {
        $error_msg = "No registered account found with this email.";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Verify Registration - Laddoo</title>
  <link rel="stylesheet" href="assets/css/footer.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8fafc;
      color: #334155;
    }

    .verify-container {
      max-width: 500px;
      margin: 60px auto;
      padding: 0 15px;
    }

    .verify-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
      padding: 40px;
      border-top: 5px solid #ff7a18;
      transition: all 0.3s ease;
    }

    .verify-title {
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 15px;
      text-align: center;
    }

    .verify-subtitle {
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

    .btn-verify {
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

    .btn-verify:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(255, 122, 24, 0.3);
    }

    .btn-verify:active {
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
  <div class="verify-container">
    <div class="verify-card">
      <h3 class="verify-title">Verify Registration</h3>
      <?php if (isset($_GET['status']) && $_GET['status'] === 'sent' && empty($success_msg) && empty($error_msg)): ?>
        <div class="alert alert-success">
          ✅ A 6-digit OTP code has been sent to your email to activate your account.
        </div>
      <?php endif; ?>
      <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger">
          ⚠️ <?php echo $error_msg; ?>
        </div>
      <?php endif; ?>
      <?php if (!empty($success_msg)): ?>
        <div class="alert alert-success">
          ✅ <?php echo htmlspecialchars($success_msg); ?>
        </div>
      <?php endif; ?>
      <p class="verify-subtitle">Please check your email and enter the 6-digit activation code below.</p>
      <form method="post" action="verify_register.php">
        <div class="form-group">
          <input type="email" name="email" class="form-control-custom" placeholder="Email Address" required value="<?php echo htmlspecialchars($email); ?>">
        </div>
        <div class="form-group">
          <input type="text" name="otp" class="form-control-custom" placeholder="6-Digit Activation OTP" required maxlength="6" pattern="\d{6}" title="Please enter a 6-digit number" value="<?php echo htmlspecialchars($otp); ?>">
        </div>
        <button type="submit" name="verify_otp" class="btn-verify">Activate Account</button>
      </form>
      <!-- Resend OTP Option -->
      <form method="post" action="verify_register.php" style="margin-top: 15px;">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <div class="text-center">
          <span style="font-size: 0.9rem; color: #64748b;">Didn't receive the OTP?</span>
          <button type="submit" name="resend_otp" style="background: none; border: none; padding: 0; color: #ff7a18; font-weight: 600; font-size: 0.9rem; text-decoration: underline; cursor: pointer;">Resend OTP</button>
        </div>
      </form>
      <a href="Myproject.php" class="back-to-home">← Back to Home / Login</a>
    </div>
  </div>
  <?php include("includes/footer.php"); ?>
</body>
</html>