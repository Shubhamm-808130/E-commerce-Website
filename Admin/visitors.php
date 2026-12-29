<?php
require_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/../config/session.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

// 1. Fetch Analytics Stats
// Total unique visitor sessions
$uniqueQuery = $conn->query("SELECT COUNT(DISTINCT session_id) as total_unique FROM visitor_logs");
$totalUnique = $uniqueQuery ? $uniqueQuery->fetch_assoc()['total_unique'] : 0;

// Total page views
$viewsQuery = $conn->query("SELECT COUNT(*) as total_views FROM visitor_logs");
$totalViews = $viewsQuery ? $viewsQuery->fetch_assoc()['total_views'] : 0;

// Registered users who visited
$regQuery = $conn->query("SELECT COUNT(DISTINCT user_id) as total_reg FROM visitor_logs WHERE user_id IS NOT NULL");
$totalRegVisited = $regQuery ? $regQuery->fetch_assoc()['total_reg'] : 0;

// Guest sessions
$guestQuery = $conn->query("SELECT COUNT(DISTINCT session_id) as total_guest FROM visitor_logs WHERE user_id IS NULL");
$totalGuestVisited = $guestQuery ? $guestQuery->fetch_assoc()['total_guest'] : 0;


// 2. Fetch User Registration and Activity History (Old & New Users)
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : 'desc';
$orderDir = ($sort === 'asc') ? 'ASC' : 'DESC';

// Pagination for User History
$limit = 15;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

if ($search !== '') {
  $searchTerm = "%$search%";
  $countStmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE name LIKE ? OR email LIKE ? OR mobile LIKE ?");
  $countStmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
  $countStmt->execute();
  $totalUserRows = $countStmt->get_result()->fetch_assoc()['total'];
  $totalUserPages = ceil($totalUserRows / $limit);
  if ($totalUserPages < 1) $totalUserPages = 1;

  $usersQuery = $conn->prepare("
    SELECT u.id, u.name, u.email, u.mobile, u.created_at, u.deleted_at,
           COUNT(vl.id) as page_views,
           MAX(vl.visited_at) as last_visit
    FROM users u
    LEFT JOIN visitor_logs vl ON u.id = vl.user_id
    WHERE u.name LIKE ? OR u.email LIKE ? OR u.mobile LIKE ?
    GROUP BY u.id
    ORDER BY u.created_at $orderDir
    LIMIT ? OFFSET ?
  ");
  $usersQuery->bind_param("sssii", $searchTerm, $searchTerm, $searchTerm, $limit, $offset);
  $usersQuery->execute();
  $usersResult = $usersQuery->get_result();
} else {
  $totalUserRows = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
  $totalUserPages = ceil($totalUserRows / $limit);
  if ($totalUserPages < 1) $totalUserPages = 1;

  $usersResult = $conn->query("
    SELECT u.id, u.name, u.email, u.mobile, u.created_at, u.deleted_at,
           COUNT(vl.id) as page_views,
           MAX(vl.visited_at) as last_visit
    FROM users u
    LEFT JOIN visitor_logs vl ON u.id = vl.user_id
    GROUP BY u.id
    ORDER BY u.created_at $orderDir
    LIMIT $limit OFFSET $offset
  ");
}

function getPageUrl($pageNum, $search, $sort = 'desc') {
  $params = ['page' => $pageNum, 'sort' => $sort];
  if ($search !== '') {
    $params['search'] = $search;
  }
  return '?' . http_build_query($params);
}

// 3. Fetch Recent live traffic (Last 100 entries)
$liveResult = $conn->query("
  SELECT vl.*, u.name as customer_name, u.email as customer_email
  FROM visitor_logs vl
  LEFT JOIN users u ON vl.user_id = u.id
  ORDER BY vl.id DESC
  LIMIT 100
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Visitor Logs & Analytics | Admin Panel</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/dark_mode.css" rel="stylesheet">
  <script src="assets/dark_mode.js"></script>
  <style>
    :root {
      --primary-color: #ff8f00;
      --primary-hover: #e65100;
    }
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Roboto, sans-serif;
    }
    .main-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }
    .kpi-card {
      border: none;
      border-radius: 12px;
      transition: transform 0.2s;
      box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }
    .kpi-card:hover {
      transform: translateY(-3px);
    }
    .badge-status {
      font-size: 11px;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 20px;
    }
    .table-container {
      max-height: 450px;
      overflow-y: auto;
    }
    /* Custom Scrollbars */
    .table-container::-webkit-scrollbar {
      width: 6px;
    }
    .table-container::-webkit-scrollbar-track {
      background: #f1f1f1;
    }
    .table-container::-webkit-scrollbar-thumb {
      background: #c1c1c1;
      border-radius: 3px;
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
    <a href="visitors.php" class="active"><i class="bi bi-activity"></i> <span>Visitors</span></a>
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
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-light" onclick="toggleSidebar()">
          <i class="bi bi-list"></i>
        </button>
        <span class="text-muted small">
          Admin: <strong><?php echo htmlspecialchars(ucfirst($_SESSION['admin'])); ?></strong>
        </span>
      </div>
      <h5 class="mb-0 position-absolute start-50 translate-middle-x">Traffic Analytics & Visitors</h5>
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

    <div class="container-fluid mt-4 px-4">
      <!-- 📈 KPI Analytics Row -->
      <div class="row g-3 mb-4">
        <div class="col-md-3">
          <div class="card p-3 kpi-card bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="mb-1 text-white-50 text-uppercase small fw-bold">Unique Visitors</p>
                <h3 class="mb-0 fw-bold"><?php echo $totalUnique; ?></h3>
              </div>
              <div class="fs-1 text-white-50"><i class="bi bi-people"></i></div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3 kpi-card bg-success text-white">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="mb-1 text-white-50 text-uppercase small fw-bold">Page Views</p>
                <h3 class="mb-0 fw-bold"><?php echo $totalViews; ?></h3>
              </div>
              <div class="fs-1 text-white-50"><i class="bi bi-eye"></i></div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3 kpi-card bg-warning text-white">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="mb-1 text-white-50 text-uppercase small fw-bold">Registered Active</p>
                <h3 class="mb-0 fw-bold"><?php echo $totalRegVisited; ?></h3>
              </div>
              <div class="fs-1 text-white-50"><i class="bi bi-person-check"></i></div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3 kpi-card bg-info text-white">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="mb-1 text-white-50 text-uppercase small fw-bold">Guest Active</p>
                <h3 class="mb-0 fw-bold"><?php echo $totalGuestVisited; ?></h3>
              </div>
              <div class="fs-1 text-white-50"><i class="bi bi-person-workspace"></i></div>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <!-- 👥 Left Side: Registered Users (Registration Time + Activity Tracker) -->
        <div class="col-lg-6">
          <div class="card p-4 main-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
              <div>
                <h5 class="mb-0 fw-bold">Customers Registration & Traffic</h5>
                <p class="text-muted small mb-0">Tracks registration times and total pages visited by registered clients</p>
              </div>
              <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search customer..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-sm btn-primary">Go</button>
                <?php if ($search !== '') { ?>
                  <a href="visitors.php" class="btn btn-sm btn-secondary">Clear</a>
                <?php } ?>
              </form>
            </div>

            <div class="table-responsive">
              <table class="table table-hover align-middle small">
                <thead class="table-light text-secondary">
                  <tr>
                    <th>Customer</th>
                    <th>Registration Date</th>
                    <th>Page Views</th>
                    <th>Last Active</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($usersResult && $usersResult->num_rows > 0) {
                    while ($userRow = $usersResult->fetch_assoc()) {
                      $isDeleted = !empty($userRow['deleted_at']);
                  ?>
                    <tr>
                      <td>
                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($userRow['name']); ?></div>
                        <div class="text-muted" style="font-size: 11px;"><?php echo htmlspecialchars($userRow['email']); ?></div>
                        <?php if ($isDeleted) { ?>
                          <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill mt-1" style="font-size: 9px;">Deleted Account</span>
                        <?php } ?>
                      </td>
                      <td>
                        <i class="bi bi-calendar3 me-1 text-muted"></i>
                        <?php echo date('d M Y, h:i A', strtotime($userRow['created_at'])); ?>
                      </td>
                      <td class="text-center">
                        <span class="badge bg-light text-dark border fw-bold"><?php echo $userRow['page_views']; ?> views</span>
                      </td>
                      <td>
                        <span class="text-muted" style="font-size: 11px;">
                          <?php echo !empty($userRow['last_visit']) ? date('d M, h:i A', strtotime($userRow['last_visit'])) : 'Never'; ?>
                        </span>
                      </td>
                    </tr>
                  <?php
                    }
                  } else {
                  ?>
                    <tr>
                      <td colspan="4" class="text-center py-4 text-muted">No users found.</td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <?php if ($totalUserPages > 1) { ?>
              <nav class="mt-3">
                <ul class="pagination pagination-sm justify-content-center mb-0">
                  <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="<?php echo getPageUrl($page - 1, $search, $sort); ?>">Previous</a>
                  </li>
                  <?php for ($p = 1; $p <= $totalUserPages; $p++) { ?>
                    <li class="page-item <?php echo $page == $p ? 'active' : ''; ?>">
                      <a class="page-link" href="<?php echo getPageUrl($p, $search, $sort); ?>"><?php echo $p; ?></a>
                    </li>
                  <?php } ?>
                  <li class="page-item <?php echo $page >= $totalUserPages ? 'disabled' : ''; ?>">
                    <a class="page-link" href="<?php echo getPageUrl($page + 1, $search, $sort); ?>">Next</a>
                  </li>
                </ul>
              </nav>
            <?php } ?>
          </div>
        </div>

        <!-- 🌐 Right Side: Live Traffic Logs (Last 100 Visits) -->
        <div class="col-lg-6">
          <div class="card p-4 main-card h-100">
            <div class="mb-3">
              <h5 class="mb-0 fw-bold">Live Traffic Feed 📡</h5>
              <p class="text-muted small mb-0">Real-time log of the latest 100 pages visited by users & guests</p>
            </div>

            <div class="table-container">
              <table class="table table-hover align-middle small mb-0">
                <thead class="table-light text-secondary sticky-top">
                  <tr>
                    <th>Visitor Status</th>
                    <th>Page Loaded</th>
                    <th>IP & Device</th>
                    <th>Time</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($liveResult && $liveResult->num_rows > 0) {
                    while ($liveRow = $liveResult->fetch_assoc()) {
                      $isUser = !empty($liveRow['user_id']);
                      $cleanAgent = 'Unknown Browser';
                      $ua = $liveRow['user_agent'];
                      if (stripos($ua, 'firefox') !== false) $cleanAgent = 'Firefox';
                      elseif (stripos($ua, 'chrome') !== false) $cleanAgent = 'Chrome';
                      elseif (stripos($ua, 'safari') !== false) $cleanAgent = 'Safari';
                      elseif (stripos($ua, 'edge') !== false) $cleanAgent = 'Edge';
                      elseif (stripos($ua, 'mobile') !== false) $cleanAgent = 'Mobile Browser';
                  ?>
                    <tr>
                      <td>
                        <?php if ($isUser) { ?>
                          <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                            👤 <?php echo htmlspecialchars($liveRow['customer_name']); ?>
                          </span>
                        <?php } else { ?>
                          <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill">
                            🌐 Guest
                          </span>
                        <?php } ?>
                      </td>
                      <td>
                        <span class="text-dark fw-bold"><?php echo htmlspecialchars(basename($liveRow['page_url'])); ?></span>
                        <div class="text-muted" style="font-size: 10px; word-break: break-all; max-width: 150px;"><?php echo htmlspecialchars($liveRow['page_url']); ?></div>
                      </td>
                      <td>
                        <div style="font-size: 11px;" class="fw-semibold text-dark">
                          <?php echo htmlspecialchars($liveRow['ip_address']); ?>
                          <?php if (!empty($liveRow['latitude']) && !empty($liveRow['longitude'])) { ?>
                            <a href="https://www.google.com/maps?q=<?php echo $liveRow['latitude']; ?>,<?php echo $liveRow['longitude']; ?>" 
                               target="_blank" 
                               title="View Exact GPS Location on Google Maps" 
                               style="text-decoration: none; margin-left: 5px;">
                              📍
                            </a>
                          <?php } ?>
                        </div>
                        <div class="text-muted" style="font-size: 10px;" title="<?php echo htmlspecialchars($liveRow['user_agent']); ?>">
                          <i class="bi bi-laptop me-1"></i><?php echo $cleanAgent; ?>
                        </div>
                      </td>
                      <td>
                        <span class="text-muted" style="font-size: 11px;">
                          <?php echo date('d M, h:i A', strtotime($liveRow['visited_at'])); ?>
                        </span>
                      </td>
                    </tr>
                  <?php
                    }
                  } else {
                  ?>
                    <tr>
                      <td colspan="4" class="text-center py-4 text-muted">No live traffic recorded yet.</td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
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

    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("collapsed");
      document.getElementById("main").classList.toggle("collapsed");
    }
  </script>
</body>
</html>
