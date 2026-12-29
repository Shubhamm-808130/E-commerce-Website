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
// HANDLE ADD CATEGORY
// ---------------------------------------------
if (isset($_POST['add_category'])) {
  $name = trim($_POST['name'] ?? '');

  if ($name === '') {
    $error = "Please enter a category name.";
  } else {
    $check = $conn->prepare("SELECT category_id FROM categories WHERE name = ? LIMIT 1");
    $check->bind_param("s", $name);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
      $error = "Category '" . htmlspecialchars($name) . "' already exists.";
    } else {
      $stmt = $conn->prepare("INSERT INTO categories (name, status) VALUES (?, 1)");
      $stmt->bind_param("s", $name);
      if ($stmt->execute()) {
        $success = "Category '" . htmlspecialchars($name) . "' added successfully!";
      } else {
        $error = "Error adding category. Please try again.";
      }
    }
  }
}

// ---------------------------------------------
// HANDLE EDIT CATEGORY
// ---------------------------------------------
if (isset($_POST['edit_category'])) {
  $id = intval($_POST['category_id']);
  $name = trim($_POST['name'] ?? '');
  $status = isset($_POST['status']) ? intval($_POST['status']) : 1;

  if ($name === '') {
    $error = "Category name cannot be empty.";
  } else {
    $check = $conn->prepare("SELECT category_id FROM categories WHERE name = ? AND category_id != ? LIMIT 1");
    $check->bind_param("si", $name, $id);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
      $error = "Another category named '" . htmlspecialchars($name) . "' already exists.";
    } else {
      $stmt = $conn->prepare("UPDATE categories SET name = ?, status = ? WHERE category_id = ?");
      $stmt->bind_param("sii", $name, $status, $id);
      if ($stmt->execute()) {
        $success = "Category updated successfully!";
      } else {
        $error = "Error updating category. Please try again.";
      }
    }
  }
}

// ---------------------------------------------
// HANDLE DELETE CATEGORY
// ---------------------------------------------
if (isset($_POST['delete_category'])) {
  $id = intval($_POST['category_id']);

  // Make sure no products are using this category
  $check = $conn->prepare("SELECT id FROM products WHERE category_id = ? LIMIT 1");
  $check->bind_param("i", $id);
  $check->execute();
  $res = $check->get_result();

  if ($res->num_rows > 0) {
    $error = "Cannot delete category. There are products associated with it.";
  } else {
    $stmt = $conn->prepare("DELETE FROM categories WHERE category_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
      $success = "Category deleted successfully.";
    } else {
      $error = "Error deleting category. Please try again.";
    }
  }
}

// Fetch categories (A-Z)
$result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Product Categories</title>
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
      max-width: 1000px;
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
    <h5 class="mb-0 position-absolute start-50 translate-middle-x">Category Management</h5>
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
              <input type="text" id="searchInput" class="form-control" placeholder="Search category...">
            </div>
          </div>
          <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="bi bi-plus-circle me-1"></i> Add Category
          </button>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle" id="categoryTable">
            <thead>
              <tr>
                <th style="width: 80px;">S.no.</th>
                <th>Category Name</th>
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
                  <td class="fw-semibold"><?php echo htmlspecialchars($row['name']); ?></td>
                  <td>
                    <?php if ($row['status'] == 1) { ?>
                      <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">Active</span>
                    <?php } else { ?>
                      <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3">Inactive</span>
                    <?php } ?>
                  </td>
                  <td>
                    <button class="btn btn-sm btn-warning btn-action me-1"
                            onclick="openEditModal(<?php echo $row['category_id']; ?>, '<?php echo htmlspecialchars(addslashes($row['name'])); ?>', <?php echo $row['status']; ?>)">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <form action="" method="POST" class="d-inline" onsubmit="return confirm('Delete category? this cannot be undone.')">
                      <input type="hidden" name="category_id" value="<?php echo $row['category_id']; ?>">
                      <button type="submit" name="delete_category" class="btn btn-sm btn-danger btn-action">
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
                  <td colspan="4" class="text-center text-muted py-4">No categories found.</td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <!-- Add Category Modal -->
  <div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="" method="POST">
          <div class="modal-header">
            <h5 class="modal-title">Add New Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Category Name</label>
              <input type="text" name="name" class="form-control" required placeholder="e.g. Sweets">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- Edit Category Modal -->
  <div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="" method="POST">
          <div class="modal-header">
            <h5 class="modal-title">Edit Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="category_id" id="edit_category_id">
            <div class="mb-3">
              <label class="form-label">Category Name</label>
              <input type="text" name="name" id="edit_category_name" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Status</label>
              <select name="status" id="edit_category_status" class="form-select">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="edit_category" class="btn btn-primary">Save Changes</button>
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
      let rows = document.querySelectorAll("#categoryTable tbody tr");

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
    const editModal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
    function openEditModal(id, name, status) {
      document.getElementById('edit_category_id').value = id;
      document.getElementById('edit_category_name').value = name;
      document.getElementById('edit_category_status').value = status;
      editModal.show();
    }

    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("collapsed");
      document.getElementById("main").classList.toggle("collapsed");
    }
  </script>
</body>
</html>