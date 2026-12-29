<?php
include_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

$currentUsername = $_SESSION['admin'];

$stmt = $conn->prepare("SELECT id, username, email FROM admin WHERE username = ?");
$stmt->bind_param("s", $currentUsername);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();

if (!$admin) {
  session_destroy();
  header("Location: login.php");
  exit();
}

$msg = "";
$msgType = "info";

$pwdMsg = "";
$pwdMsgType = "info";

// ==========================
// UPDATE PROFILE (username / email)
// ==========================
if (isset($_POST['update_profile'])) {

  $newUsername = trim($_POST['username']);
  $newEmail    = trim($_POST['email']);

  if ($newUsername === "") {
    $msg = "Username cannot be empty.";
    $msgType = "danger";
  } elseif ($newEmail !== "" && !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
    $msg = "Please enter a valid email address.";
    $msgType = "danger";
  } else {

    $check = $conn->prepare("SELECT id FROM admin WHERE username = ? AND id != ?");
    $check->bind_param("si", $newUsername, $admin['id']);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
      $msg = "That username is already taken.";
      $msgType = "danger";
    } else {
      $update = $conn->prepare("UPDATE admin SET username = ?, email = ? WHERE id = ?");
      $update->bind_param("ssi", $newUsername, $newEmail, $admin['id']);
      $update->execute();

      $_SESSION['admin'] = $newUsername;
      $admin['username'] = $newUsername;
      $admin['email'] = $newEmail;

      $msg = "Profile updated successfully.";
      $msgType = "success";
    }
  }
}

// ==========================
// CHANGE PASSWORD
// ==========================
if (isset($_POST['change_password'])) {

  $old_pass = $_POST['old_password'];
  $new_pass = $_POST['new_password'];

  $pStmt = $conn->prepare("SELECT password FROM admin WHERE id = ?");
  $pStmt->bind_param("i", $admin['id']);
  $pStmt->execute();
  $row = $pStmt->get_result()->fetch_assoc();

  if ($row && password_verify($old_pass, $row['password'])) {

    $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);

    $updPass = $conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
    $updPass->bind_param("si", $new_hash, $admin['id']);
    $updPass->execute();

    $pwdMsg = "Password changed successfully";
    $pwdMsgType = "success";
  } else {
    $pwdMsg = "Old password is incorrect";
    $pwdMsgType = "danger";
  }
}

// Initials for the avatar (e.g. "shubham" -> "SH")
$initials = strtoupper(substr($admin['username'], 0, 2));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile - Admin</title>
  <!-- Apply saved dark-mode preference before first paint -->
  <script>
    document.documentElement.classList.toggle('dark-mode', localStorage.getItem('admin_dark_mode') === 'true');
  </script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/dark_mode.css" rel="stylesheet">
  <script src="assets/dark_mode.js"></script>
  <style>
    body {
      background: #f1f5f9;
    }

    /* Sidebar (same as dashboard, for consistent navigation) */
    .sidebar {
      width: 250px;
      height: 100vh;
      background: #0f172a;
      position: fixed;
      transition: .3s;
      padding-top: 20px;
    }

    .sidebar.hide {
      margin-left: -250px;
    }

    .sidebar a {
      display: block;
      color: #cbd5e1;
      padding: 12px 20px;
      text-decoration: none;
      transition: .2s;
    }

    .sidebar a:hover {
      background: #1e293b;
      color: white;
      padding-left: 26px;
    }

    .sidebar a.active {
      background: #1e293b;
      color: #fff;
      border-left: 3px solid #3b82f6;
    }

    .main {
      margin-left: 250px;
      transition: .3s;
    }

    .main.full {
      margin-left: 0;
    }

    .topbar {
      background: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    /* Profile banner */
    .profile-banner {
      background: linear-gradient(135deg, #3b82f6, #8b5cf6);
      border-radius: 16px;
      padding: 40px 30px;
      color: white;
      position: relative;
      overflow: hidden;
      margin-bottom: -55px;
    }

    .profile-banner::before {
      content: "";
      position: absolute;
      width: 220px;
      height: 220px;
      background: rgba(255, 255, 255, 0.12);
      border-radius: 50%;
      top: -80px;
      right: -60px;
    }

    .profile-banner::after {
      content: "";
      position: absolute;
      width: 140px;
      height: 140px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      bottom: -60px;
      right: 80px;
    }

    .avatar-circle {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.2);
      border: 3px solid rgba(255, 255, 255, 0.6);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 32px;
      font-weight: 700;
      backdrop-filter: blur(4px);
    }

    /* Cards */
    .profile-card {
      position: relative;
      border: none;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
      transition: transform .25s, box-shadow .25s;
    }

    .profile-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 14px 30px rgba(0, 0, 0, 0.12);
    }

    .section-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      color: white;
    }

    .icon-blue {
      background: linear-gradient(135deg, #3b82f6, #2563eb);
    }

    .icon-orange {
      background: linear-gradient(135deg, #f59e0b, #d97706);
    }

    .form-control:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 0 .2rem rgba(59, 130, 246, .15);
    }

    .btn-gradient-blue {
      background: linear-gradient(135deg, #3b82f6, #2563eb);
      color: white;
      border: none;
      transition: .2s;
    }

    .btn-gradient-blue:hover {
      filter: brightness(1.08);
      color: white;
    }

    .btn-gradient-orange {
      background: linear-gradient(135deg, #f59e0b, #d97706);
      color: white;
      border: none;
      transition: .2s;
    }

    .btn-gradient-orange:hover {
      filter: brightness(1.08);
      color: white;
    }

    .toggle-eye {
      cursor: pointer;
      color: #6b7280;
    }

    .strength-bar {
      height: 5px;
      border-radius: 3px;
      background: #e5e7eb;
      overflow: hidden;
      margin-top: 6px;
    }

    .strength-fill {
      height: 100%;
      width: 0%;
      transition: width .25s, background .25s;
    }

    .fade-alert {
      animation: fadeSlide .3s ease;
    }

    @keyframes fadeSlide {
      from {
        opacity: 0;
        transform: translateY(-6px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    @keyframes pulse-glowing {
      0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.7); }
      70% { transform: scale(1); box-shadow: 0 0 0 5px rgba(25, 135, 84, 0); }
      100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(25, 135, 84, 0); }
    }
    .animate-pulse {
      animation: pulse-glowing 2s infinite;
    }
  </style>
  <link href="assets/layout.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <h4 class="text-center text-white mb-4">Welcome Admin</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
    <a href="products.php"><i class="bi bi-box"></i> <span>Products</span></a>
    <a href="categories.php"><i class="bi bi-tag"></i> <span>Categories</span></a>
    <a href="coupons.php"><i class="bi bi-ticket-perforated"></i> <span>Coupons</span></a>
    <a href="orders.php"><i class="bi bi-cart"></i> <span>Orders</span></a>
    <a href="users.php"><i class="bi bi-people"></i> <span>Customers</span></a>
    <a href="visitors.php"><i class="bi bi-activity"></i> <span>Visitors</span></a>
    <a href="pincodes.php"><i class="bi bi-geo-alt"></i> <span>Pincodes</span></a>
    <a href="reviews.php"><i class="bi bi-star"></i> <span>Reviews</span></a>
    <a href="inquiries.php"><i class="bi bi-chat-right-text"></i> <span>Inquiries</span></a>
    <a href="admin_profile.php"><i class="bi bi-person-circle"></i> <span>My Profile</span></a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> <span>Logout</span></a>
    <div class="sidebar-footer">
      <span>Laddoo Store</span>
    </div>
  </div>
  <!-- Main -->
  <div class="main" id="main">
    <div class="topbar position-relative">
      <!-- Left side: Toggle button + Admin Info -->
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-light" onclick="toggleSidebar()">
          <i class="bi bi-list"></i>
        </button>
        <span class="text-muted small">
          <i class="bi bi-person-badge text-primary me-1"></i>
          Admin: <strong><?php echo htmlspecialchars(ucfirst($_SESSION['admin'])); ?></strong>
          <span class="ms-2 px-2 py-1 bg-success-subtle text-success border border-success-subtle rounded-pill" style="font-size: 11px; font-weight: 500;">
            <span class="d-inline-block bg-success rounded-circle me-1 animate-pulse" style="width: 7px; height: 7px; vertical-align: middle;"></span>
            Active
          </span>
        </span>
      </div>
      <!-- Center: Title -->
      <h5 class="mb-0 position-absolute start-50 translate-middle-x">My Profile</h5>
      <!-- Right side: Dark Mode + Clock -->
      <div class="d-flex align-items-center gap-3">
        <div class="dark-toggle-wrap">
          <i class="bi bi-sun"></i>
          <div class="dark-toggle" id="darkToggle" onclick="handleDarkToggle()">
            <div class="knob"></div>
          </div>
          <i class="bi bi-moon-stars"></i>
        </div>
        <span class="fw-semibold text-muted border-start ps-3 d-none d-md-inline-block" id="topbarClock" style="font-size: 14px;">
          <i class="bi bi-clock me-1 text-primary"></i> --:--:-- --
        </span>
      </div>
    </div>
    <div class="container py-4" style="max-width: 700px;">
      <!-- Banner -->
      <div class="profile-banner d-flex align-items-center gap-3">
        <div class="avatar-circle"><?php echo htmlspecialchars($initials); ?></div>
        <div>
          <h4 class="mb-0"><?php echo htmlspecialchars($admin['username']); ?></h4>
          <div class="opacity-75"><?php echo htmlspecialchars($admin['email'] ?: 'No email set'); ?></div>
          <span class="badge bg-light text-dark mt-1"><i class="bi bi-shield-check"></i> Administrator</span>
        </div>
      </div>
      <div style="height: 55px;"></div>
      <!-- ACCOUNT DETAILS -->
      <div class="card profile-card p-4 mb-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="section-icon icon-blue"><i class="bi bi-person-lines-fill"></i></div>
          <div>
            <h5 class="mb-0">Account Details</h5>
            <small class="text-muted">Update your username and email</small>
          </div>
        </div>
        <?php if ($msg) { ?>
          <div class="alert alert-<?php echo $msgType; ?> fade-alert py-2"><?php echo htmlspecialchars($msg); ?></div>
        <?php } ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label fw-semibold">Username</label>
            <div class="input-group">
              <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
              <input type="text" name="username" class="form-control"
                value="<?php echo htmlspecialchars($admin['username']); ?>" required>
            </div>
          </div>
          <div class="mb-4">
            <label class="form-label fw-semibold">Email</label>
            <div class="input-group">
              <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
              <input type="email" name="email" class="form-control"
                value="<?php echo htmlspecialchars($admin['email'] ?? ''); ?>" placeholder="you@example.com">
            </div>
          </div>
          <button type="submit" name="update_profile" class="btn btn-gradient-blue w-100 py-2 fw-semibold">
            <i class="bi bi-check2-circle"></i> Save Changes
          </button>
        </form>
      </div>
      <!-- CHANGE PASSWORD -->
      <div class="card profile-card p-4 mb-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="section-icon icon-orange"><i class="bi bi-key-fill"></i></div>
          <div>
            <h5 class="mb-0">Security</h5>
            <small class="text-muted">Change your account password</small>
          </div>
        </div>
        <?php if ($pwdMsg) { ?>
          <div class="alert alert-<?php echo $pwdMsgType; ?> fade-alert py-2"><?php echo htmlspecialchars($pwdMsg); ?></div>
        <?php } ?>
        <form method="post" id="pwdForm">
          <div class="mb-3">
            <label class="form-label fw-semibold">Old Password</label>
            <div class="input-group">
              <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
              <input type="password" name="old_password" id="oldPassword" class="form-control" required>
              <span class="input-group-text bg-white toggle-eye" onclick="toggleVisibility('oldPassword', this)">
                <i class="bi bi-eye"></i>
              </span>
            </div>
          </div>
          <div class="mb-1">
            <label class="form-label fw-semibold">New Password</label>
            <div class="input-group">
              <span class="input-group-text bg-white"><i class="bi bi-lock-fill"></i></span>
              <input type="password" name="new_password" id="newPassword" class="form-control" required minlength="6"
                oninput="checkStrength(this.value)">
              <span class="input-group-text bg-white toggle-eye" onclick="toggleVisibility('newPassword', this)">
                <i class="bi bi-eye"></i>
              </span>
            </div>
            <div class="strength-bar">
              <div class="strength-fill" id="strengthFill"></div>
            </div>
            <small class="text-muted" id="strengthLabel">At least 6 characters</small>
          </div>
          <div style="height: 12px;"></div>
          <button type="submit" name="change_password" class="btn btn-gradient-orange w-100 py-2 fw-semibold">
            <i class="bi bi-shield-lock"></i> Change Password
          </button>
        </form>
      </div>
    </div>
  </div>
  <script>
    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("collapsed");
      document.getElementById("main").classList.toggle("collapsed");
    }

    function toggleVisibility(id, iconWrap) {
      const input = document.getElementById(id);
      const icon = iconWrap.querySelector("i");
      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
      } else {
        input.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
      }
    }

    function checkStrength(value) {
      const fill = document.getElementById("strengthFill");
      const label = document.getElementById("strengthLabel");

      let score = 0;
      if (value.length >= 6) score++;
      if (value.length >= 10) score++;
      if (/[A-Z]/.test(value) && /[0-9]/.test(value)) score++;
      if (/[^A-Za-z0-9]/.test(value)) score++;

      const levels = [{
          width: "20%",
          color: "#ef4444",
          text: "Too short"
        },
        {
          width: "40%",
          color: "#f59e0b",
          text: "Weak"
        },
        {
          width: "70%",
          color: "#eab308",
          text: "Okay"
        },
        {
          width: "100%",
          color: "#22c55e",
          text: "Strong"
        },
      ];

      const level = value.length === 0 ? {
        width: "0%",
        color: "#e5e7eb",
        text: "At least 6 characters"
      } : levels[Math.min(score, 3)];

      fill.style.width = level.width;
      fill.style.background = level.color;
      label.textContent = level.text;
    }

    // Dark mode toggle (applies site-wide via localStorage — see assets/dark-mode.js)
    function handleDarkToggle() {
      const nowOn = !window.isAdminDarkMode();
      window.setAdminDarkMode(nowOn);
      document.getElementById("darkToggle").classList.toggle("on", nowOn);
    }
    document.getElementById("darkToggle").classList.toggle("on", window.isAdminDarkMode());

    function updateClock() {
      const clockEl = document.getElementById('topbarClock');
      if (!clockEl) return;
      const now = new Date();
      let hours = now.getHours();
      const minutes = String(now.getMinutes()).padStart(2, '0');
      const seconds = String(now.getSeconds()).padStart(2, '0');
      const ampm = hours >= 12 ? 'PM' : 'AM';
      hours = hours % 12;
      hours = hours ? hours : 12;
      const hourStr = String(hours).padStart(2, '0');
      clockEl.innerHTML = `<i class="bi bi-clock me-1 text-primary"></i> ${hourStr}:${minutes}:${seconds} ${ampm}`;
    }
    setInterval(updateClock, 1000);
    updateClock();
  </script>
</body>
</html>