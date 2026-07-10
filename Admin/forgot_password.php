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

// Make sure the admin table has an email column to send the reset link to.
// (Runs once - harmless if the column already exists.)
$hasEmailCol = $conn->query("SHOW COLUMNS FROM admin LIKE 'email'");
if ($hasEmailCol && $hasEmailCol->num_rows === 0) {
  $conn->query("ALTER TABLE admin ADD COLUMN email VARCHAR(100) DEFAULT NULL");
}

$msg = "";
$msgType = "info";

// Always show this same message, whether or not the username exists -
// this stops an attacker from using this form to discover valid admin usernames.
$genericMsg = "If that account exists and has a recovery email set, a password reset link has been sent to it.";

if (isset($_POST['reset_request'])) {
  $username = trim($_POST['username']);

  if ($username === "") {
    $msg = "Please enter your username.";
    $msgType = "danger";
  } else {
    $stmt = $conn->prepare("SELECT username, email FROM admin WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    // Only generate/send a token if the account exists AND has an email on file.
    // Either way, the response shown to the browser is identical (see $genericMsg above).
    if ($admin && !empty($admin['email'])) {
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

      $emailBody = "Hello " . $username . ",\r\n\r\n"
        . "A password reset was requested for your Laddoo Admin account.\r\n"
        . "Click the link below to set a new password (valid for 1 hour):\r\n\r\n"
        . $resetLink . "\r\n\r\n"
        . "If you did not request this, you can safely ignore this email.";

      // Attempt to actually email the link to the admin's registered address.
      // NOTE: PHP's mail() needs a working SMTP/sendmail setup to actually deliver -
      // XAMPP does not send real email out of the box. For production, use PHPMailer
      // with real SMTP credentials (e.g. Gmail app password, SendGrid, Brevo, etc).
      @mail($admin['email'], "Laddoo Admin - Password Reset", $emailBody);

      // Also write the link to a local file so you can test this flow without real
      // email working. This is a .php file (not .log) with a guard line at the top —
      // if anyone requests it through the browser, PHP executes that line and exits
      // immediately, so NOTHING is ever shown. This works regardless of .htaccess /
      // Apache config. To actually read it, open the file directly in a text editor
      // (Notepad, VS Code) on the server — never through the browser. Delete this
      // file (and this logging block) before deploying live.
      $logFile = __DIR__ . '/reset_link_debug.php';
      if (!file_exists($logFile)) {
        file_put_contents($logFile, "<?php http_response_code(403); exit('Access denied'); ?>" . PHP_EOL);
      }
      $logLine = date("Y-m-d H:i:s") . " | username={$username} | link={$resetLink}" . PHP_EOL;
      file_put_contents($logFile, $logLine, FILE_APPEND | LOCK_EX);
    }

    $msg = $genericMsg;
    $msgType = "success";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>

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

    <form method="post" class="mt-3">
      <input class="form-control mb-3" name="username" placeholder="Admin Username" required
        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
      <button class="btn btn-custom w-100" name="reset_request">Get Reset Link</button>
    </form>

    <a href="login.php" class="back-link">Back to Login</a>
  </div>

  <script src="assets/dark_mode.js"></script>
</body>

</html>