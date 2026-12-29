<?php
require_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/../config/session.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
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
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    JOIN products p ON r.product_id = p.id
    WHERE u.name LIKE ? OR p.name LIKE ? OR r.review_text LIKE ?
  ");
  $searchTerm = "%$search%";
  $countStmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
  $countStmt->execute();
  $totalRows = $countStmt->get_result()->fetch_assoc()['total'];
  $totalPages = ceil($totalRows / $limit);
  if ($totalPages < 1) $totalPages = 1;

  $stmt = $conn->prepare("
    SELECT r.*, u.name as user_name, u.email as user_email, p.name as product_name, p.image as product_image
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    JOIN products p ON r.product_id = p.id
    WHERE u.name LIKE ? OR p.name LIKE ? OR r.review_text LIKE ?
    ORDER BY r.created_at DESC
    LIMIT ? OFFSET ?
  ");
  $stmt->bind_param("sssii", $searchTerm, $searchTerm, $searchTerm, $limit, $offset);
  $stmt->execute();
  $result = $stmt->get_result();
} else {
  // Fetch total count of all records
  $totalRows = $conn->query("SELECT COUNT(*) as total FROM reviews")->fetch_assoc()['total'];
  $totalPages = ceil($totalRows / $limit);
  if ($totalPages < 1) $totalPages = 1;

  $result = $conn->query("
    SELECT r.*, u.name as user_name, u.email as user_email, p.name as product_name, p.image as product_image
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    JOIN products p ON r.product_id = p.id
    ORDER BY r.created_at DESC
    LIMIT $limit OFFSET $offset
  ");
}

function getPageUrl($pageNum, $search) {
  $params = ['page' => $pageNum];
  if ($search !== '') {
    $params['search'] = $search;
  }
  return '?' . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Ratings & Reviews</title>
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

    .product-thumbnail {
      width: 40px;
      height: 40px;
      border-radius: 6px;
      object-fit: cover;
    }

    .star-display {
      color: #ffc107;
      font-size: 16px;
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
    <h5 class="mb-0 position-absolute start-50 translate-middle-x">Ratings & Reviews Moderation</h5>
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
  <!-- Content Container -->
  <div class="container my-5">
    <div class="card p-4">
      <div class="d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-3 mb-4">
        <h4 class="mb-0 text-slate-800 fw-bold">Customer Reviews (<?php echo $result->num_rows; ?>)</h4>
        <form action="reviews.php" method="GET" class="d-flex gap-2" style="max-width: 400px; width: 100%;">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0">
              <i class="bi bi-search text-muted"></i>
            </span>
            <input type="text" name="search" class="form-control border-start-0" placeholder="Search by customer, product, or content..." value="<?php echo htmlspecialchars($search); ?>">
          </div>
          <button type="submit" class="btn btn-primary px-3">Search</button>
          <?php if ($search !== '') { ?>
            <a href="reviews.php" class="btn btn-outline-secondary">Clear</a>
          <?php } ?>
        </form>
      </div>
      <div class="table-responsive" style="border-radius: 10px; overflow: hidden;">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th scope="col" style="width: 250px;">Product</th>
              <th scope="col" style="width: 200px;">Customer</th>
              <th scope="col" style="width: 120px;">Rating</th>
              <th scope="col">Review Content</th>
              <th scope="col" style="width: 150px;">Date Added</th>
              <th scope="col" style="width: 100px;" class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                $stars = str_repeat('★', (int)$row['rating']) . str_repeat('☆', 5 - (int)$row['rating']);
            ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <img src="uploads/<?php echo htmlspecialchars($row['product_image']); ?>" class="product-thumbnail" alt="Product">
                      <span class="fw-semibold text-slate-700" style="font-size: 14px;"><?php echo htmlspecialchars($row['product_name']); ?></span>
                    </div>
                  </td>
                  <td>
                    <div class="d-flex flex-column">
                      <span class="fw-semibold text-slate-800"><?php echo htmlspecialchars($row['user_name']); ?></span>
                      <span class="text-muted small" style="font-size: 11px;"><?php echo htmlspecialchars($row['user_email']); ?></span>
                    </div>
                  </td>
                  <td>
                    <span class="star-display"><?php echo $stars; ?></span>
                  </td>
                  <td>
                    <div class="text-slate-600" style="font-size: 13px; max-width: 400px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; word-break: break-word;" title="<?php echo htmlspecialchars($row['review_text']); ?>">
                      <?php echo htmlspecialchars($row['review_text']); ?>
                    </div>
                  </td>
                  <td class="text-muted small">
                    <?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?>
                  </td>
                  <td class="text-center">
                    <a href="delete_review.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this customer review?');">
                      <i class="bi bi-trash"></i> Delete
                    </a>
                  </td>
                </tr>
            <?php
              }
            } else {
            ?>
              <tr>
                <td colspan="6" class="text-center py-5 text-muted">
                  <i class="bi bi-chat-square-text fs-1 d-block mb-2 text-secondary"></i>
                  No reviews found matching the search criteria.
                </td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
      </div>
      <!-- Pagination Controls -->
      <?php if ($totalPages > 1) { ?>
        <nav class="mt-3">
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

    // Dark Mode Toggle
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