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
// HANDLE ADD COUPON
// ---------------------------------------------
if (isset($_POST['add_coupon'])) {
  $code = strtoupper(trim($_POST['code'] ?? ''));
  $type = trim($_POST['type'] ?? 'percentage');
  $discount = floatval($_POST['discount'] ?? 0.00);
  $min_order_amount = floatval($_POST['min_order_amount'] ?? 0.00);
  $expiry_date = trim($_POST['expiry_date'] ?? '');

  if ($expiry_date === '') {
    $expiry_date = null;
  }

  if ($code === '') {
    $error = "Please enter a coupon code.";
  } elseif ($discount <= 0) {
    $error = "Discount value must be greater than zero.";
  } elseif ($type === 'percentage' && $discount > 100) {
    $error = "Percentage discount cannot exceed 100%.";
  } else {
    // Check duplication
    $check = $conn->prepare("SELECT id FROM coupons WHERE code = ? LIMIT 1");
    $check->bind_param("s", $code);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
      $error = "Coupon code '" . htmlspecialchars($code) . "' already exists.";
    } else {
      $stmt = $conn->prepare("INSERT INTO coupons (code, type, discount, min_order_amount, status, expiry_date) VALUES (?, ?, ?, ?, 1, ?)");
      $stmt->bind_param("ssdds", $code, $type, $discount, $min_order_amount, $expiry_date);
      if ($stmt->execute()) {
        $success = "Coupon '" . htmlspecialchars($code) . "' created successfully!";
      } else {
        $error = "Error creating coupon. Please try again.";
      }
    }
  }
}

// ---------------------------------------------
// HANDLE EDIT COUPON
// ---------------------------------------------
if (isset($_POST['edit_coupon'])) {
  $id = intval($_POST['coupon_id']);
  $code = strtoupper(trim($_POST['code'] ?? ''));
  $type = trim($_POST['type'] ?? 'percentage');
  $discount = floatval($_POST['discount'] ?? 0.00);
  $min_order_amount = floatval($_POST['min_order_amount'] ?? 0.00);
  $expiry_date = trim($_POST['expiry_date'] ?? '');
  $status = isset($_POST['status']) ? intval($_POST['status']) : 1;

  if ($expiry_date === '') {
    $expiry_date = null;
  }

  if ($code === '') {
    $error = "Coupon code cannot be empty.";
  } elseif ($discount <= 0) {
    $error = "Discount value must be greater than zero.";
  } elseif ($type === 'percentage' && $discount > 100) {
    $error = "Percentage discount cannot exceed 100%.";
  } else {
    // Check duplication
    $check = $conn->prepare("SELECT id FROM coupons WHERE code = ? AND id != ? LIMIT 1");
    $check->bind_param("si", $code, $id);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
      $error = "Another coupon with code '" . htmlspecialchars($code) . "' already exists.";
    } else {
      $stmt = $conn->prepare("UPDATE coupons SET code = ?, type = ?, discount = ?, min_order_amount = ?, status = ?, expiry_date = ? WHERE id = ?");
      $stmt->bind_param("ssddisi", $code, $type, $discount, $min_order_amount, $status, $expiry_date, $id);
      if ($stmt->execute()) {
        $success = "Coupon updated successfully!";
      } else {
        $error = "Error updating coupon. Please try again.";
      }
    }
  }
}

// ---------------------------------------------
// HANDLE DELETE COUPON
// ---------------------------------------------
if (isset($_POST['delete_coupon'])) {
  $id = intval($_POST['coupon_id']);

  $stmt = $conn->prepare("DELETE FROM coupons WHERE id = ?");
  $stmt->bind_param("i", $id);
  if ($stmt->execute()) {
    $success = "Coupon deleted successfully.";
  } else {
    $error = "Error deleting coupon. Please try again.";
  }
}

// Fetch coupons
$result = $conn->query("SELECT * FROM coupons ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Promo Coupons</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/dark_mode.css" rel="stylesheet">
  <script src="assets/dark_mode.js"></script>
  <style>
    body {
      background: #f1f5f9;
    }

    .topbar {
      background: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .container {
      max-width: 1100px;
    }

    .table thead {
      background: #0f172a;
      color: white;
    }

    .table tbody tr:hover {
      background: #f8fafc;
      transition: 0.2s;
    }

    .btn-action:hover {
      transform: scale(1.05);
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
  <!-- Topbar -->
  <div class="topbar position-relative">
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
    <h5 class="mb-0 position-absolute start-50 translate-middle-x">Coupon Management</h5>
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
    <!-- Messages -->
    <?php if ($error !== "") { ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php } ?>
    <?php if ($success !== "") { ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php } ?>
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3 gap-3">
          <div class="flex-grow-1" style="max-width: 400px;">
            <div class="input-group">
              <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
              <input type="text" id="searchInput" class="form-control" placeholder="Search coupon...">
            </div>
          </div>
          <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#addCouponModal">
            <i class="bi bi-plus-circle me-1"></i> Add Coupon
          </button>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle" id="couponTable">
            <thead>
              <tr>
                <th style="width: 80px;">S.no.</th>
                <th>Coupon Code</th>
                <th>Discount Details</th>
                <th>Min. Order Value</th>
                <th>Expiry Date</th>
                <th>Status</th>
                <th style="width: 150px;">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 1;
              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
              ?>
                <tr>
                  <td><?php echo $i++; ?></td>
                  <td class="fw-bold text-primary"><?php echo htmlspecialchars($row['code']); ?></td>
                  <td>
                    <?php
                    if ($row['type'] === 'percentage') {
                      echo htmlspecialchars($row['discount']) . "% Off";
                    } else {
                      echo "₹" . htmlspecialchars($row['discount']) . " Off";
                    }
                    ?>
                  </td>
                  <td>₹<?php echo number_format($row['min_order_amount'], 2); ?></td>
                  <td>
                    <?php
                    if ($row['expiry_date'] !== null) {
                      echo date('d M Y', strtotime($row['expiry_date']));
                    } else {
                      echo '<span class="text-muted small">No Expiry</span>';
                    }
                    ?>
                  </td>
                  <td>
                    <?php if ($row['status'] == 1) { ?>
                      <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">Active</span>
                    <?php } else { ?>
                      <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3">Inactive</span>
                    <?php } ?>
                  </td>
                  <td>
                    <button class="btn btn-sm btn-warning btn-action me-1"
                            onclick="openEditModal(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars(addslashes($row['code'])); ?>', '<?php echo $row['type']; ?>', <?php echo $row['discount']; ?>, <?php echo $row['min_order_amount']; ?>, '<?php echo $row['expiry_date']; ?>', <?php echo $row['status']; ?>)">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <form action="" method="POST" class="d-inline" onsubmit="return confirm('Delete coupon? this cannot be undone.')">
                      <input type="hidden" name="coupon_id" value="<?php echo $row['id']; ?>">
                      <button type="submit" name="delete_coupon" class="btn btn-sm btn-danger btn-action">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php
                }
              } else {
              ?>
                <tr>
                  <td colspan="7" class="text-center text-muted py-4">No coupons found.</td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <!-- Add Coupon Modal -->
  <div class="modal fade" id="addCouponModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="" method="POST">
          <div class="modal-header">
            <h5 class="modal-title">Add New Promo Coupon</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Coupon Code</label>
              <input type="text" name="code" class="form-control" required placeholder="e.g. FESTIVE20" style="text-transform: uppercase;">
            </div>
            <div class="mb-3">
              <label class="form-label">Discount Type</label>
              <select name="type" class="form-select">
                <option value="percentage">Percentage (%)</option>
                <option value="flat">Flat Price (₹)</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Discount Value</label>
              <input type="number" step="0.01" name="discount" class="form-control" required placeholder="e.g. 10 or 150">
            </div>
            <div class="mb-3">
              <label class="form-label">Minimum Order Value (₹)</label>
              <input type="number" step="0.01" name="min_order_amount" class="form-control" value="0.00" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Expiry Date (Optional)</label>
              <input type="date" name="expiry_date" class="form-control">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="add_coupon" class="btn btn-primary">Create Coupon</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- Edit Coupon Modal -->
  <div class="modal fade" id="editCouponModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="" method="POST">
          <div class="modal-header">
            <h5 class="modal-title">Edit Promo Coupon</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="coupon_id" id="edit_coupon_id">
            <div class="mb-3">
              <label class="form-label">Coupon Code</label>
              <input type="text" name="code" id="edit_coupon_code" class="form-control" required style="text-transform: uppercase;">
            </div>
            <div class="mb-3">
              <label class="form-label">Discount Type</label>
              <select name="type" id="edit_coupon_type" class="form-select">
                <option value="percentage">Percentage (%)</option>
                <option value="flat">Flat Price (₹)</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Discount Value</label>
              <input type="number" step="0.01" name="discount" id="edit_coupon_discount" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Minimum Order Value (₹)</label>
              <input type="number" step="0.01" name="min_order_amount" id="edit_coupon_min_amount" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Expiry Date (Optional)</label>
              <input type="date" name="expiry_date" id="edit_coupon_expiry" class="form-control">
            </div>
            <div class="mb-3">
              <label class="form-label">Status</label>
              <select name="status" id="edit_coupon_status" class="form-select">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="edit_coupon" class="btn btn-primary">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </div>
  <script>
    // Search filter
    document.getElementById("searchInput").addEventListener("keyup", function() {
      let value = this.value.toLowerCase();
      let rows = document.querySelectorAll("#couponTable tbody tr");

      rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
      });
    });

    // Dark mode
    function handleDarkToggle() {
      const nowOn = !window.isAdminDarkMode();
      window.setAdminDarkMode(nowOn);
      document.getElementById("darkToggle").classList.toggle("on", nowOn);
    }
    document.getElementById("darkToggle").classList.toggle("on", window.isAdminDarkMode());

    // Clock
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

    // Modal Helpers
    const editModal = new bootstrap.Modal(document.getElementById('editCouponModal'));
    function openEditModal(id, code, type, discount, min_amount, expiry, status) {
      document.getElementById('edit_coupon_id').value = id;
      document.getElementById('edit_coupon_code').value = code;
      document.getElementById('edit_coupon_type').value = type;
      document.getElementById('edit_coupon_discount').value = discount;
      document.getElementById('edit_coupon_min_amount').value = min_amount;
      document.getElementById('edit_coupon_expiry').value = expiry ? expiry : '';
      document.getElementById('edit_coupon_status').value = status;
      editModal.show();
    }

    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("collapsed");
      document.getElementById("main").classList.toggle("collapsed");
    }
  </script>
</body>
</html>