<?php
require_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/../config/session.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

// Handle Delete Inquiry
$delMsg = "";
if (isset($_GET['delete_id'])) {
  $delId = (int)$_GET['delete_id'];
  $delStmt = $conn->prepare("DELETE FROM contact_inquiries WHERE id = ?");
  $delStmt->bind_param("i", $delId);
  if ($delStmt->execute()) {
    $delMsg = "Inquiry deleted successfully.";
  }
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Pagination setup
$limit = 15;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

if ($search !== '') {
  // Fetch total count of filtered records
  $countStmt = $conn->prepare("
    SELECT COUNT(*) as total
    FROM contact_inquiries
    WHERE name LIKE ? OR email LIKE ? OR mobile LIKE ? OR message LIKE ?
  ");
  $searchTerm = "%$search%";
  $countStmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
  $countStmt->execute();
  $totalRows = $countStmt->get_result()->fetch_assoc()['total'];
  $totalPages = ceil($totalRows / $limit);
  if ($totalPages < 1) $totalPages = 1;

  $stmt = $conn->prepare("
    SELECT * FROM contact_inquiries
    WHERE name LIKE ? OR email LIKE ? OR mobile LIKE ? OR message LIKE ?
    ORDER BY created_at DESC
    LIMIT ? OFFSET ?
  ");
  $stmt->bind_param("ssssii", $searchTerm, $searchTerm, $searchTerm, $searchTerm, $limit, $offset);
  $stmt->execute();
  $result = $stmt->get_result();
} else {
  // Fetch total count of all records
  $totalRows = $conn->query("SELECT COUNT(*) as total FROM contact_inquiries")->fetch_assoc()['total'];
  $totalPages = ceil($totalRows / $limit);
  if ($totalPages < 1) $totalPages = 1;

  $stmt = $conn->prepare("
    SELECT * FROM contact_inquiries
    ORDER BY created_at DESC
    LIMIT ? OFFSET ?
  ");
  $stmt->bind_param("ii", $limit, $offset);
  $stmt->execute();
  $result = $stmt->get_result();
}

function getPageUrl($pageNum, $searchVal) {
  return "inquiries.php?page=" . $pageNum . ($searchVal !== '' ? "&search=" . urlencode($searchVal) : '');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Inquiries - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/dark_mode.css" rel="stylesheet">
  <script src="assets/dark_mode.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
    }

    .topbar {
      background: #ffffff;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 15px 30px;
      transition: background 0.3s, color 0.3s;
    }

    .card-box {
      background: #ffffff;
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .table thead {
      background: #0f172a;
      color: white;
    }

    .table tbody tr:hover {
      background: #f8fafc;
      transition: 0.2s;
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
    <h5 class="mb-0 position-absolute start-50 translate-middle-x fw-bold">Customer Inquiries & Messages</h5>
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
  <div class="container my-4">
    <!-- Alerts -->
    <?php if ($delMsg !== "") { ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $delMsg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php } ?>
    <!-- Control Header -->
    <div class="card card-body card-box mb-4">
      <div class="row align-items-center g-3">
        <div class="col-md-4">
          <h5 class="fw-bold mb-0">Total Inquiries: <span class="text-primary"><?php echo $totalRows; ?></span></h5>
        </div>
        <!-- Search bar -->
        <div class="col-md-8">
          <form method="GET" action="inquiries.php" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Search by name, email, mobile, or message..." value="<?php echo htmlspecialchars($search); ?>">
            <?php if ($search !== '') { ?>
              <a href="inquiries.php" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            <?php } ?>
            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
          </form>
        </div>
      </div>
    </div>
    <!-- Table -->
    <div class="card card-box overflow-hidden">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th style="width: 80px;" class="ps-4">ID</th>
              <th style="width: 200px;">Customer Info</th>
              <th>Message Content</th>
              <th style="width: 180px;">Received Date</th>
              <th style="width: 120px;" class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows === 0) { ?>
              <tr>
                <td colspan="5" class="text-center py-5 text-muted">
                  <i class="bi bi-chat-left-dots" style="font-size: 40px;"></i>
                  <p class="mt-2 mb-0">No customer inquiries found.</p>
                </td>
              </tr>
            <?php } else { ?>
              <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                  <td class="ps-4 fw-semibold text-muted">#<?php echo $row['id']; ?></td>
                  <td>
                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['name']); ?></div>
                    <div class="text-muted small"><i class="bi bi-telephone-fill text-secondary me-1"></i> <a href="tel:<?php echo htmlspecialchars($row['mobile']); ?>"><?php echo htmlspecialchars($row['mobile']); ?></a></div>
                    <?php if (!empty($row['email'])) { ?>
                      <div class="text-muted small"><i class="bi bi-envelope-fill text-secondary me-1"></i> <?php echo htmlspecialchars($row['email']); ?></div>
                    <?php } ?>
                  </td>
                  <td>
                    <div style="white-space: pre-wrap; font-size: 13.5px; line-height: 1.6; max-height: 120px; overflow-y: auto;" class="text-dark p-2 bg-light rounded border border-light-subtle"><?php echo htmlspecialchars($row['message']); ?></div>
                  </td>
                  <td>
                    <span class="text-muted small"><i class="bi bi-calendar3 me-1 text-secondary"></i> <?php echo date("d M Y", strtotime($row['created_at'])); ?></span><br>
                    <span class="text-muted small"><i class="bi bi-clock me-1 text-secondary"></i> <?php echo date("h:i A", strtotime($row['created_at'])); ?></span>
                  </td>
                  <td class="text-center">
                    <a href="inquiries.php?delete_id=<?php echo $row['id']; ?><?php echo $search !== '' ? '&search='.urlencode($search) : ''; ?>"
                       class="btn btn-outline-danger btn-sm rounded-pill px-3"
                       onclick="return confirm('Are you sure you want to delete this customer inquiry?')">
                      <i class="bi bi-trash"></i> Delete
                    </a>
                  </td>
                </tr>
              <?php } ?>
            <?php } ?>
          </tbody>
        </table>
      </div>
      <!-- Pagination Footer -->
      <?php if ($totalPages > 1) { ?>
        <nav class="my-4">
          <ul class="pagination justify-content-center">
            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
              <a class="page-link" href="<?php echo getPageUrl($page - 1, $search); ?>">Previous</a>
            </li>
            <?php for ($p = 1; $p <= $totalPages; $p++) { ?>
              <li class="page-item <?php echo $page == $p ? 'active' : ''; ?>">
                <a class="page-link" href="<?php echo getPageUrl($p, $search); ?>"><?php echo $p; ?></a>
              </li>
            <?php } ?>
            <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
              <a class="page-link" href="<?php echo getPageUrl($page + 1, $search); ?>">Next</a>
            </li>
          </ul>
        </nav>
      <?php } ?>
    </div>
  </div>
  </div>
  <script>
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

    // Dark Mode integration (Admin custom cookies check)
    function handleDarkToggle() {
      const nowOn = !window.isAdminDarkMode();
      window.setAdminDarkMode(nowOn);
      document.getElementById("darkToggle").classList.toggle("on", nowOn);
    }
    document.getElementById("darkToggle").classList.toggle("on", window.isAdminDarkMode());

    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("collapsed");
      document.getElementById("main").classList.toggle("collapsed");
    }
  </script>
</body>
</html>