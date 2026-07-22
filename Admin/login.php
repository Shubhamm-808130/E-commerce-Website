<?php
include_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/config/db.php';

$msg = "";

if (isset($_GET['reset']) && $_GET['reset'] === 'success') {
  $msg = "Password reset successful. Please login with your new password.";
  $msgType = "success";
}

// ---------------------------------------------
// RATE LIMIT CHECK (Brute Force Protection)
// ---------------------------------------------
if (!isset($_SESSION['admin_login_attempts'])) {
  $_SESSION['admin_login_attempts'] = 0;
}

if ($_SESSION['admin_login_attempts'] >= 5) {
  $seconds_left = 900 - (time() - ($_SESSION['admin_last_attempt_time'] ?? 0));
  if ($seconds_left > 0) {
    $minutes_left = ceil($seconds_left / 60);
    $msg = "Too many failed attempts. Please try again after {$minutes_left} minutes.";
    $msgType = "danger";
  } else {
    $_SESSION['admin_login_attempts'] = 0; // Reset after lock expires
  }
}

if (isset($_POST['login'])) {
  // If still blocked, prevent processing
  if ($_SESSION['admin_login_attempts'] >= 5 && (900 - (time() - ($_SESSION['admin_last_attempt_time'] ?? 0))) > 0) {
    // Already blocked
  } else {
    $u = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
    $p = $_POST['password'] ?? '';

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$u'");
    $admin = mysqli_fetch_assoc($query);

    if ($admin && password_verify($p, $admin['password'])) {
      $_SESSION['admin'] = $admin['username'];
      $_SESSION['admin_login_attempts'] = 0; // Reset attempts on success
      header("Location: dashboard.php");
      exit();
    } else {
      $_SESSION['admin_login_attempts']++;
      $_SESSION['admin_last_attempt_time'] = time();
      
      $attempts_left = 5 - $_SESSION['admin_login_attempts'];
      if ($attempts_left > 0) {
        $msg = "Invalid Admin Credentials. {$attempts_left} attempts remaining.";
      } else {
        $msg = "Too many failed attempts. You are blocked for 15 minutes.";
      }
      $msgType = "danger";
    }
  }
}

if (!isset($msgType)) {
  $msgType = "danger";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/dark_mode.css" rel="stylesheet">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      background: linear-gradient(135deg, #ff4b2b, #ff416c);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-card {
      width: 100%;
      max-width: 400px;
      border-radius: 15px;
      backdrop-filter: blur(10px);
      background: rgba(255, 255, 255, 0.1);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      padding: 30px;
      color: #fff;
    }

    .login-card h3 {
      text-align: center;
      margin-bottom: 20px;
      font-weight: 600;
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

    .alert {
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h3>Admin Panel</h3>
    <?php if ($msg) { ?>
      <div class="alert alert-<?php echo $msgType; ?>"><?php echo htmlspecialchars($msg); ?></div>
    <?php } ?>
    <form method="post">
      <input class="form-control mb-3" name="username" placeholder="Username" required>
      <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
      <button class="btn btn-custom w-100" name="login">Login</button>
    </form>
    <div class="text-center mt-3">
      <a href="forgot_password.php" class="text-white text-decoration-none" style="font-size:14px; opacity:0.9;">
        Forgot Password?
      </a>
    </div>
  </div>
  <script src="assets/dark_mode.js"></script>
</body>
</html>