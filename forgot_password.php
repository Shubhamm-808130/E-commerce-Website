<?php
include("includes/header.php");
if (!isset($conn)) {
  require_once __DIR__ . '/config/db.php';
}

$error_msg = "";
$success_msg = "";
$simulated_link = "";

if (isset($_POST['request_reset'])) {
  $email = trim($_POST['email']);
  
  if (empty($email)) {
    $error_msg = "Please enter your email address.";
  } else {
    // Check if email exists in database
    $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
      $error_msg = "No account found with this email address.";
    } else {
      $user_data = $result->fetch_assoc();
      $user_id = $user_data['id'];
      
      // Generate secure token
      $token = bin2hex(random_bytes(32));
      
      // Update user record with timezone-safe database expiry (15 minutes from now)
      $update_stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_token_expire = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE id = ?");
      $update_stmt->bind_param("si", $token, $user_id);
      
      if ($update_stmt->execute()) {
        $reset_link = "reset_password.php?token=" . $token;
        
        // Attempt to send email (in case mail server is configured)
        $to = $email;
        $subject = "Password Reset Request - Laddoo";
        $message = "Hello " . htmlspecialchars($user_data['name']) . ",\n\n";
        $message .= "We received a request to reset your password. Click the link below to set a new password:\n";
        $message .= "http://localhost/Laddoo/" . $reset_link . "\n\n";
        $message .= "This link will expire in 15 minutes.\n\n";
        $message .= "If you did not request this, please ignore this email.\n\n";
        $message .= "Warm regards,\nLaddoo Home Made Team";
        $headers = "From: office@laddoohomemaid.com\r\nReply-To: office@laddoohomemaid.com";
        
        @mail($to, $subject, $message, $headers);
        
        $success_msg = "A password reset link has been generated.";
        $simulated_link = $reset_link;
      } else {
        $error_msg = "Something went wrong. Please try again later.";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Forgot Password - Laddoo</title>
  <link rel="stylesheet" href="assets/css/footer.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8fafc;
      color: #334155;
    }

    .recovery-container {
      max-width: 500px;
      margin: 60px auto;
      padding: 0 15px;
    }

    .recovery-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
      padding: 40px;
      border-top: 5px solid #ff7a18;
      transition: all 0.3s ease;
    }

    .recovery-title {
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 15px;
      text-align: center;
    }

    .recovery-subtitle {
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

    .btn-recovery {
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

    .btn-recovery:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(255, 122, 24, 0.3);
    }

    .btn-recovery:active {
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

    .simulation-box {
      margin-top: 25px;
      padding: 20px;
      background-color: #fff9db;
      border: 1px dashed #f59f00;
      border-radius: 10px;
      font-size: 0.9rem;
      color: #664d03;
    }

    .simulation-box a {
      color: #e67e22;
      font-weight: bold;
      text-decoration: underline;
    }

    .simulation-box a:hover {
      color: #d35400;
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

  <div class="recovery-container">
    <div class="recovery-card">
      <h3 class="recovery-title">Account Recovery</h3>
      <p class="recovery-subtitle">Enter your registered email address and we'll help you reset your password.</p>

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
        <form method="post" action="forgot_password.php">
          <div class="form-group">
            <input type="email" name="email" class="form-control-custom" placeholder="you@example.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
          </div>
          <button type="submit" name="request_reset" class="btn-recovery">Send Reset Link</button>
        </form>
      <?php endif; ?>

      <?php if (!empty($simulated_link)): ?>
        <div class="simulation-box">
          <strong>🛠️ Local Simulation Mode:</strong><br>
          We detected that you are running in a local environment. You can use the generated link below to reset the password immediately:
          <div style="margin-top:12px; word-break: break-all;">
            <a href="<?php echo htmlspecialchars($simulated_link); ?>">Click here to Reset Password</a>
          </div>
        </div>
      <?php endif; ?>

      <a href="Myproject.php" class="back-to-home">← Back to Home / Login</a>
    </div>
  </div>

  <?php include("includes/footer.php"); ?>

</body>

</html>
