<?php
require_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/config/session.php';

// Dynamic database schema adjustment for registration verification
$hasVerifiedCol = $conn->query("SHOW COLUMNS FROM users LIKE 'is_verified'");
if ($hasVerifiedCol && $hasVerifiedCol->num_rows === 0) {
  $conn->query("ALTER TABLE users ADD COLUMN is_verified TINYINT(1) DEFAULT 1");
  $conn->query("ALTER TABLE users ADD COLUMN verification_otp VARCHAR(6) DEFAULT NULL");
} else {
  // Safe fallback: Auto-verify any existing accounts that don't have a pending activation OTP
  $conn->query("UPDATE users SET is_verified = 1 WHERE is_verified = 0 AND verification_otp IS NULL");
}

if (isset($_POST['register'])) {
  if (empty($_POST['dpdp_consent'])) {
    echo "<script>alert('Please provide your consent to the Privacy Policy (DPDP Act 2023) before registering.'); window.history.back();</script>";
    exit();
  }
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $mobile = trim($_POST['mobile']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  // Check if deleted_at exists in users table to prevent crash on unmigrated DB
  $hasDeletedAt = false;
  $checkCol = $conn->query("SHOW COLUMNS FROM users LIKE 'deleted_at'");
  if ($checkCol && $checkCol->num_rows > 0) {
    $hasDeletedAt = true;
  }

  // Check email already exists
  if ($hasDeletedAt) {
    $stmt = $conn->prepare("SELECT id, is_verified FROM users WHERE email=? AND deleted_at IS NULL");
  } else {
    $stmt = $conn->prepare("SELECT id, is_verified FROM users WHERE email=?");
  }
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $existingUser = $result->fetch_assoc();
    if ((int)$existingUser['is_verified'] === 1) {
      echo "<script>alert('Email already registered');</script>";
    } else {
      // User registered before but is still unverified.
      // Regenerate OTP and redirect to verification.
      $otp = (string) mt_rand(100000, 999999);
      $upd = $conn->prepare("UPDATE users SET name=?, mobile=?, password=?, verification_otp=? WHERE id=?");
      $upd->bind_param("ssssi", $name, $mobile, $password, $otp, $existingUser['id']);

      if ($upd->execute()) {
        require_once __DIR__ . '/includes/email_helper.php';

        if (sendRegistrationOTPEmail($email, $name, $otp)) {
          echo "<script>window.location.href='verify_register.php?email=" . urlencode($email) . "&status=sent';</script>";
          exit();
        } else {
          $simulated_link = "verify_register.php?email=" . urlencode($email) . "&otp=" . $otp;
          echo "<script>alert('SMTP failed. Redirecting to local verification simulation.'); window.location.href='" . $simulated_link . "';</script>";
          exit();
        }
      }
    }
  } else {
    // Brand new user registration
    $otp = (string) mt_rand(100000, 999999);
    $stmt = $conn->prepare("INSERT INTO users(name, email, mobile, password, is_verified, verification_otp) VALUES(?,?,?,?,0,?)");
    $stmt->bind_param("sssss", $name, $email, $mobile, $password, $otp);

    if ($stmt->execute()) {
      require_once __DIR__ . '/includes/email_helper.php';

      if (sendRegistrationOTPEmail($email, $name, $otp)) {
        echo "<script>window.location.href='verify_register.php?email=" . urlencode($email) . "&status=sent';</script>";
        exit();
      } else {
        $simulated_link = "verify_register.php?email=" . urlencode($email) . "&otp=" . $otp;
        echo "<script>alert('SMTP failed. Redirecting to local verification simulation.'); window.location.href='" . $simulated_link . "';</script>";
        exit();
      }
    } else {
      echo "Error: " . $conn->error;
    }
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>User Register</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow">
          <div class="card-header bg-primary text-white text-center">
            <h4>User Registration</h4>
          </div>
          <div class="card-body">
            <form method="post">
              <input class="form-control mb-3" name="name" placeholder="Full Name" required>
              <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
              <!-- FIXED -->
              <input class="form-control mb-3" name="mobile" type="text" placeholder="Mobile Number" required>
              <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="dpdp_consent" value="1" id="regDpdpConsent" required>
                <label class="form-check-label small" for="regDpdpConsent">
                  I consent to the collection &amp; processing of my personal data as per the <a href="privacy_policy.php" target="_blank">Privacy Policy</a> (DPDP Act 2023).
                </label>
              </div>
              <button class="btn btn-primary w-100" name="register">Register</button>
            </form>
            <p class="text-center mt-3">
              Already have an account? <a href="login.php">Login</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>