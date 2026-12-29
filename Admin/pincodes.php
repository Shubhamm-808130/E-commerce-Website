<?php
require_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/../config/session.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

$error = "";
$success = "";

// ---------------------------------------------
// HANDLE SAVE DELIVERY STATES
// ---------------------------------------------
if (isset($_POST['save_states'])) {
  // First, set all states status to 0
  $conn->query("UPDATE allowed_states SET status = 0");

  // Then, set selected states status to 1
  if (isset($_POST['states']) && is_array($_POST['states'])) {
    $stmt = $conn->prepare("UPDATE allowed_states SET status = 1 WHERE id = ?");
    foreach ($_POST['states'] as $state_id) {
      $id = intval($state_id);
      $stmt->bind_param("i", $id);
      $stmt->execute();
    }
  }
  $success = "Delivery states settings updated successfully!";
}

// Query all allowed states
$states_res = $conn->query("SELECT * FROM allowed_states ORDER BY state_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Delivery States</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/dark_mode.css" rel="stylesheet">
  <script src="assets/dark_mode.js"></script>
  <style>
    body {
      background: #f1f5f9;
    }

    /* Header */
    .topbar {
      background: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    /* Card */
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .container {
      max-width: 1200px;
    }

    .state-card {
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .state-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.08) !important;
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
  <!-- Main Content Wrapper -->
  <div class="main" id="main">
  <div class="topbar position-relative">
    <!-- Left side: Back Button + Admin Info -->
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
    <h5 class="mb-0 position-absolute start-50 translate-middle-x">Manage Delivery Areas</h5>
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
  <div class="container mt-4">
    <!-- Alerts -->
    <?php if (!empty($error)) { ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo htmlspecialchars($error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php } ?>
    <?php if (!empty($success)) { ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?php echo htmlspecialchars($success); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php } ?>
    <!-- States Grid Card -->
    <form method="POST">
      <div class="card p-4 mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
          <div>
            <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-map text-primary me-2"></i>Serviceable States & Union Territories</h5>
            <span class="text-muted small">Toggle checkmarks to enable/disable shipping locations nationwide</span>
          </div>
          <div>
            <button type="submit" name="save_states" class="btn btn-primary px-4 py-2 fw-semibold">
              <i class="bi bi-save me-1"></i> Save Delivery Rules
            </button>
          </div>
        </div>
        <div class="row g-3">
          <?php
          if ($states_res && $states_res->num_rows > 0) {
            while ($row = $states_res->fetch_assoc()) {
              $checked = ($row['status'] == 1) ? 'checked' : '';
          ?>
              <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card state-card p-3 bg-light border-0 shadow-none d-flex flex-row align-items-center">
                  <input class="form-check-input ms-0 me-3" type="checkbox" name="states[]" value="<?php echo $row['id']; ?>" id="state_<?php echo $row['id']; ?>" <?php echo $checked; ?> style="width: 1.35rem; height: 1.35rem; cursor: pointer;">
                  <label class="form-check-label fw-bold text-dark text-truncate" for="state_<?php echo $row['id']; ?>" style="cursor: pointer; user-select: none; font-size: 14px;">
                    <?php echo htmlspecialchars($row['state_name']); ?>
                  </label>
                </div>
              </div>
          <?php
            }
          } else {
          ?>
            <div class="col-12 text-center py-4 text-muted">
              <i class="bi bi-exclamation-octagon display-6 d-block mb-3"></i>
              No states found in the system.
            </div>
          <?php
          }
          ?>
        </div>
      </div>
    </form>
  </div>
  </div>
  <script>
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

    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("collapsed");
      document.getElementById("main").classList.toggle("collapsed");
    }
  </script>
</body>
</html>