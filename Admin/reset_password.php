<?php
include_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/config/db.php';

$conn->query("
  CREATE TABLE IF NOT EXISTS admin_password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    token VARCHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY token (token),
    KEY username (username)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$token = trim($_GET['token'] ?? $_POST['token'] ?? '');
$msg = "";
$msgType = "danger";
$validToken = false;
$username = "";

if ($token !== "") {
  $stmt = $conn->prepare("SELECT username, expires_at FROM admin_password_resets WHERE token=? LIMIT 1");
  $stmt->bind_param("s", $token);
  $stmt->execute();
  $reset = $stmt->get_result()->fetch_assoc();

  if ($reset && strtotime($reset['expires_at']) >= time()) {
    $validToken = true;
    $username = $reset['username'];
  } else {
    $msg = "This reset link is invalid or has expired.";
  }
} else {
  $msg = "Invalid reset link.";
}

if ($validToken && isset($_POST['reset_password'])) {
  $newPass = $_POST['new_password'] ?? '';
  $confirmPass = $_POST['confirm_password'] ?? '';

  if (strlen($newPass) < 6) {
    $msg = "Password must be at least 6 characters.";
    $msgType = "danger";
  } elseif ($newPass !== $confirmPass) {
    $msg = "Passwords do not match.";
    $msgType = "danger";
  } else {
    $hash = password_hash($newPass, PASSWORD_DEFAULT);

    $upd = $conn->prepare("UPDATE admin SET password=? WHERE username=?");
    $upd->bind_param("ss", $hash, $username);
    $upd->execute();

    $del = $conn->prepare("DELETE FROM admin_password_resets WHERE token=?");
    $del->bind_param("s", $token);
    $del->execute();

    header("Location: login.php?reset=success");
    exit();
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>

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

    <?php if ($validToken) { ?>
      <p class="subtitle">Set a new password for <strong><?php echo htmlspecialchars($username); ?></strong></p>

      <?php if ($msg) { ?>
        <div class="alert alert-<?php echo $msgType; ?>"><?php echo htmlspecialchars($msg); ?></div>
      <?php } ?>

      <form method="post">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <input class="form-control mb-3" type="password" name="new_password" placeholder="New Password" minlength="6" required>
        <input class="form-control mb-3" type="password" name="confirm_password" placeholder="Confirm Password" minlength="6" required>
        <button class="btn btn-custom w-100" name="reset_password">Update Password</button>
      </form>
    <?php } else { ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($msg); ?></div>
      <a href="forgot_password.php" class="btn btn-custom w-100">Request New Link</a>
    <?php } ?>

    <a href="login.php" class="back-link">Back to Login</a>
  </div>

  <script src="assets/dark_mode.js"></script>
</body>

</html>