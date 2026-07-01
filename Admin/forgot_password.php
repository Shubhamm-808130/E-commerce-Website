<?php
session_start();
include("../config/db.php");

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

$msg = "";
$msgType = "info";
$resetLink = "";

if (isset($_POST['reset_request'])) {
  $username = trim($_POST['username']);

  if ($username === "") {
    $msg = "Please enter your username.";
    $msgType = "danger";
  } else {
    $stmt = $conn->prepare("SELECT username FROM admin WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if (!$admin) {
      $msg = "No admin account found with this username.";
      $msgType = "danger";
    } else {
      $token = bin2hex(random_bytes(32));
      $expiresAt = date("Y-m-d H:i:s", time() + 3600);

      $del = $conn->prepare("DELETE FROM admin_password_resets WHERE username=?");
      $del->bind_param("s", $username);
      $del->execute();

      $ins = $conn->prepare("INSERT INTO admin_password_resets (username, token, expires_at) VALUES (?,?,?)");
      $ins->bind_param("sss", $username, $token, $expiresAt);
      $ins->execute();

      $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
      $host = $_SERVER['HTTP_HOST'];
      $basePath = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
      $resetLink = $protocol . '://' . $host . $basePath . '/reset_password.php?token=' . urlencode($token);

      $msg = "Password reset link generated. Link is valid for 1 hour.";
      $msgType = "success";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

    .reset-box {
      background: rgba(255, 255, 255, 0.15);
      border-radius: 10px;
      padding: 12px;
      word-break: break-all;
      font-size: 13px;
      margin-top: 10px;
    }

    .reset-box a {
      color: #fff;
    }
  </style>
</head>

<body>

  <div class="login-card">
    <h3>Forgot Password</h3>
    <p class="subtitle">Enter your admin username to get a reset link.</p>

    <?php if ($msg) { ?>
      <div class="alert alert-<?php echo $msgType; ?>"><?php echo htmlspecialchars($msg); ?></div>
    <?php } ?>

    <?php if ($resetLink) { ?>
      <div class="reset-box">
        <strong>Reset Link:</strong><br>
        <a href="<?php echo htmlspecialchars($resetLink); ?>"><?php echo htmlspecialchars($resetLink); ?></a>
      </div>
    <?php } ?>

    <form method="post" class="mt-3">
      <input class="form-control mb-3" name="username" placeholder="Admin Username" required
        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
      <button class="btn btn-custom w-100" name="reset_request">Get Reset Link</button>
    </form>

    <a href="login.php" class="back-link">Back to Login</a>
  </div>

</body>

</html>
