<?php
require_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/config/session.php';

$msg = "";

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
  $msg = "Your account has been deleted by the administration.";
}

if (isset($_POST['login'])) {
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  // Check if deleted_at exists in users table to prevent crash on unmigrated DB
  $hasDeletedAt = false;
  $checkCol = $conn->query("SHOW COLUMNS FROM users LIKE 'deleted_at'");
  if ($checkCol && $checkCol->num_rows > 0) {
    $hasDeletedAt = true;
  }

  if ($hasDeletedAt) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND deleted_at IS NULL");
  } else {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
  }
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
      if (isset($user['is_verified']) && (int)$user['is_verified'] === 0) {
        $msg = "Your account is not activated. Please <a href='verify_register.php?email=" . urlencode($email) . "&status=sent' style='color:#ff7a18; font-weight:600;'>verify your email</a> first.";
      } else {
        $old_sess_id = session_id();
        unset($_SESSION['user_id']);
        unset($_SESSION['user_name']);
        unset($_SESSION['recently_viewed']);
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        // Link previous guest visitor logs under this session to the logged-in user
        $updateLogs = $conn->prepare("UPDATE visitor_logs SET user_id = ? WHERE session_id = ? AND user_id IS NULL");
        if ($updateLogs) {
          $updateLogs->bind_param("is", $user['id'], $old_sess_id);
          $updateLogs->execute();
          $updateLogs->close();
        }

        header("Location: Myproject.php");
        exit();
      }
    } else {
      $msg = "Invalid Email or Password";
    }
  } else {
    $msg = "Invalid Email or Password";
  }
}

include("includes/header.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Login - Laddoo</title>
  <link rel="stylesheet" href="assets/css/footer.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8fafc;
      color: #334155;
    }

    .login-container {
      max-width: 500px;
      margin: 60px auto;
      padding: 0 15px;
    }

    .login-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
      padding: 40px;
      border-top: 5px solid #ff7a18;
      transition: all 0.3s ease;
    }

    .login-title {
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 10px;
      text-align: center;
    }

    .login-subtitle {
      font-size: 0.95rem;
      color: #64748b;
      margin-bottom: 25px;
      text-align: center;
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

    .btn-login {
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

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(255, 122, 24, 0.3);
    }

    .btn-login:active {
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

    .forgot-password-link {
      display: block;
      text-align: right;
      font-size: 0.88rem;
      color: #ff7a18;
      text-decoration: none;
      margin-bottom: 20px;
      transition: color 0.2s ease;
    }

    .forgot-password-link:hover {
      color: #e65100;
      text-decoration: underline;
    }

    .signup-text {
      text-align: center;
      margin-top: 25px;
      font-size: 0.9rem;
      color: #64748b;
    }

    .signup-text a {
      color: #ff7a18;
      font-weight: 600;
      text-decoration: none;
    }

    .signup-text a:hover {
      color: #e65100;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-card">
      <h3 class="login-title">User Login</h3>
      <p class="login-subtitle">Access your account to order sweet treats & dry fruits.</p>
      <?php if (!empty($msg)): ?>
        <div class="alert alert-danger">
          ⚠️ <?php echo htmlspecialchars($msg); ?>
        </div>
      <?php endif; ?>
      <form method="post" action="login.php">
        <div class="form-group">
          <input type="email" name="email" class="form-control-custom" placeholder="Email Address" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>
        <div class="form-group" style="margin-bottom: 10px;">
          <input type="password" name="password" class="form-control-custom" placeholder="Password" required>
        </div>
        <a href="forgot_password.php" class="forgot-password-link">Forgot Password?</a>
        <button type="submit" name="login" class="btn-login">Login</button>
      </form>
      <p class="signup-text">Don't have an account? <a href="Myproject.php">Sign Up Here</a></p>
    </div>
  </div>
  <?php include("includes/footer.php"); ?>
</body>
</html>