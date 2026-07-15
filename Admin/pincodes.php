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
// HANDLE ADD PINCODE
// ---------------------------------------------
if (isset($_POST['add_pincode'])) {
  $pincode = trim($_POST['pincode'] ?? '');

  // Validation
  if (!preg_match('/^\d{6}$/', $pincode)) {
    $error = "Please enter a valid 6-digit postal code.";
  } else {
    // Check duplication
    $check = $conn->prepare("SELECT id FROM delivery_pincodes WHERE pincode = ? LIMIT 1");
    $check->bind_param("s", $pincode);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
      $error = "Pincode {$pincode} is already present in your delivery service list.";
    } else {
      // Insert
      $stmt = $conn->prepare("INSERT INTO delivery_pincodes (pincode) VALUES (?)");
      $stmt->bind_param("s", $pincode);
      if ($stmt->execute()) {
        $success = "Pincode {$pincode} added successfully to serviceable delivery zones!";
      } else {
        $error = "Error adding pincode. Please try again.";
      }
    }
  }
}

// ---------------------------------------------
// HANDLE DELETE PINCODE
// ---------------------------------------------
if (isset($_POST['delete_pincode'])) {
  $pincode_id = intval($_POST['pincode_id']);

  $stmt = $conn->prepare("DELETE FROM delivery_pincodes WHERE id = ?");
  $stmt->bind_param("i", $pincode_id);
  if ($stmt->execute()) {
    $success = "Pincode deleted successfully from deliverable regions.";
  } else {
    $error = "Error deleting pincode. Please try again.";
  }
}

// ---------------------------------------------
// SEARCH & QUERY PINCODES
// ---------------------------------------------
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
  $stmt = $conn->prepare("SELECT * FROM delivery_pincodes WHERE pincode LIKE ? ORDER BY pincode ASC");
  $searchTerm = "%$search%";
  $stmt->bind_param("s", $searchTerm);
  $stmt->execute();
  $result = $stmt->get_result();
} else {
  $result = $conn->query("SELECT * FROM delivery_pincodes ORDER BY pincode ASC");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Manage Delivery Pincodes</title>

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

    /* Table */
    .table thead {
      background: #0f172a;
      color: white;
    }

    .table tbody tr:hover {
      background: #f8fafc;
      transition: 0.2s;
    }

    /* Scrollable Pincode List height limit */
    .pincode-list-wrapper {
      max-height: 400px;
      overflow-y: auto;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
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
</head>

<body>

  <div class="topbar position-relative">
    
    <!-- Left side: Back Button + Admin Info -->
    <div class="d-flex align-items-center gap-3">
      <a href="dashboard.php" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Back
      </a>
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
    <h5 class="mb-0 position-absolute start-50 translate-middle-x">Delivery Pincodes</h5>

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

    <!-- Dual Pane Grid -->
    <div class="row g-4">

      <!-- Left Pane: Add Pincode Form -->
      <div class="col-md-5">
        <div class="card p-4 h-100">
          <h5><i class="bi bi-geo-alt-fill text-primary me-2"></i>Add Serviceable Pincode</h5>
          <p class="text-muted small">Input and configure new serviceable shipping zones</p>
          
          <form method="POST" class="mt-3">
            <div class="mb-3">
              <label for="pincodeInput" class="form-label fw-bold">Pincode Number</label>
              <input type="text" name="pincode" id="pincodeInput" class="form-control form-control-lg text-center" 
                     placeholder="e.g. 221005" required maxlength="6" pattern="\d{6}" autocomplete="off">
              <div class="form-text small text-muted">Input must be a numeric value of exactly 6 digits (Indian postal PIN code format).</div>
            </div>
            
            <button type="submit" name="add_pincode" class="btn btn-primary btn-lg w-100 mt-2">
              <i class="bi bi-plus-circle me-1"></i> Add Pincode
            </button>
          </form>
        </div>
      </div>

      <!-- Right Pane: Active Pincodes List Table -->
      <div class="col-md-7">
        <div class="card p-4">
          
          <!-- Heading + Search Bar -->
          <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 g-2">
            <div>
              <h5 class="mb-0">Service Area Directory</h5>
              <span class="text-muted small">Currently deliverable locations</span>
            </div>
            
            <div style="max-width: 250px;">
              <form method="GET" class="d-flex">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search pincode..." 
                       value="<?php echo htmlspecialchars($search); ?>" maxlength="6">
                <?php if ($search !== '') { ?>
                  <a href="pincodes.php" class="btn btn-sm btn-outline-secondary ms-1">Clear</a>
                <?php } ?>
              </form>
            </div>
          </div>

          <!-- List Wrapper -->
          <div class="pincode-list-wrapper">
            <table class="table align-middle mb-0">
              <thead>
                <tr>
                  <th style="width: 70px;" class="text-center">#</th>
                  <th>Service Pincode</th>
                  <th style="width: 100px;" class="text-center">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                  $i = 1;
                  while ($row = $result->fetch_assoc()) {
                ?>
                    <tr>
                      <td class="text-center text-muted small"><?php echo $i++; ?></td>
                      <td class="fw-bold fs-5 text-primary">
                        <i class="bi bi-mailbox me-2 text-muted"></i><?php echo htmlspecialchars($row['pincode']); ?>
                      </td>
                      <td class="text-center">
                        <form method="POST" onsubmit="return confirmDelete('<?php echo htmlspecialchars($row['pincode']); ?>')">
                          <input type="hidden" name="pincode_id" value="<?php echo (int)$row['id']; ?>">
                          <button type="submit" name="delete_pincode" class="btn btn-outline-danger btn-sm rounded-circle px-2 py-1">
                            <i class="bi bi-trash3"></i>
                          </button>
                        </form>
                      </td>
                    </tr>
                <?php
                  }
                } else {
                ?>
                  <tr>
                    <td colspan="3" class="text-center py-4 text-muted">
                      <i class="bi bi-geo-fill display-6 d-block mb-3"></i>
                      No delivery zones found.
                    </td>
                  </tr>
                <?php
                }
                ?>
              </tbody>
            </table>
          </div>

        </div>
      </div>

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

    function confirmDelete(pin) {
      return confirm("Are you sure you want to remove pincode " + pin + " from your deliverable service areas?");
    }
  </script>
</body>
</html>
