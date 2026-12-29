<?php
require_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/../config/session.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

// ✅ Sorted A → Z
$result = $conn->query("
  SELECT products.*, categories.name AS category_name
  FROM products
  LEFT JOIN categories
  ON products.category_id = categories.category_id
  ORDER BY products.name ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Products</title>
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

    /* ✅ Container width increase */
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

    /* Stock badge */
    .badge-low {
      background: #ef4444;
    }

    .badge-ok {
      background: #10b981;
    }

    /* Button hover */
    .btn-action:hover {
      transform: scale(1.05);
    }

    /* ✅ Prevent action overlap */
    td:last-child {
      white-space: nowrap;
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
    <h5 class="mb-0 position-absolute start-50 translate-middle-x">Product Management</h5>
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
    <div class="card">
      <div class="card-body">
        <!-- Search & Add Product Row -->
        <div class="d-flex justify-content-between align-items-center mb-3 gap-3">
          <div class="flex-grow-1" style="max-width: 400px;">
            <div class="input-group">
              <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
              <input type="text" id="searchInput" class="form-control" placeholder="Search product...">
            </div>
          </div>
          <a href="add_product.php" class="btn btn-primary px-4">
            <i class="bi bi-plus-circle me-1"></i> Add Product
          </a>
        </div>
        <!-- Table -->
        <div class="table-responsive">
          <table class="table table-hover align-middle" id="productTable">
            <thead>
              <tr>
                <th>S.no.</th>
                <th>Image</th>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Offer Price</th> <!-- ✅ ADDED -->
                <th>Stock</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1;
              while ($row = $result->fetch_assoc()) { ?>
                <tr>
                  <td><?php echo $i++; ?></td>
                  <!-- Image -->
                  <td>
                    <img src="../Admin/uploads/<?php echo $row['image']; ?>" width="50" height="50" style="object-fit:cover; border-radius:8px;">
                  </td>
                  <td>
                    <strong><?php echo $row['name']; ?></strong>
                  </td>
                  <td>
                    <?php echo $row['category_name']; ?>
                  </td>
                  <td>
                    ₹<?php echo $row['price']; ?>
                  </td>
                  <!-- ✅ Offer Price -->
                  <td>
                    ₹<?php echo $row['offer_price']; ?>
                  </td>
                  <td>
                    <?php if ($row['stock'] < 5) { ?>
                      <span class="badge badge-low">Low (<?php echo $row['stock']; ?>)</span>
                    <?php } else { ?>
                      <span class="badge badge-ok"><?php echo $row['stock']; ?> Available</span>
                    <?php } ?>
                  </td>
                  <td>
                    <a href="edit_product.php?id=<?php echo $row['id']; ?>"
                      class="btn btn-sm btn-warning btn-action me-1">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <a href="delete_product.php?id=<?php echo $row['id']; ?>"
                      class="btn btn-sm btn-danger btn-action"
                      onclick="return confirm('Delete this product?')">
                      <i class="bi bi-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  </div>
  <!-- JS -->
  <script>
    // Search filter
    document.getElementById("searchInput").addEventListener("keyup", function() {
      let value = this.value.toLowerCase();
      let rows = document.querySelectorAll("#productTable tbody tr");

      rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
      });
    });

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

    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("collapsed");
      document.getElementById("main").classList.toggle("collapsed");
    }
  </script>
</body>
</html>