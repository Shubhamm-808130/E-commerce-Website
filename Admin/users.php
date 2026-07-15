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
  $countStmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE name LIKE ? OR email LIKE ? OR mobile LIKE ?");
  $searchTerm = "%$search%";
  $countStmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
  $countStmt->execute();
  $totalRows = $countStmt->get_result()->fetch_assoc()['total'];
  $totalPages = ceil($totalRows / $limit);
  if ($totalPages < 1) $totalPages = 1;

  $stmt = $conn->prepare("
    SELECT u.*, COUNT(o.order_id) as total_orders
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id
    WHERE u.name LIKE ? OR u.email LIKE ? OR u.mobile LIKE ?
    GROUP BY u.id
    ORDER BY u.id DESC
    LIMIT ? OFFSET ?
  ");
  $stmt->bind_param("sssii", $searchTerm, $searchTerm, $searchTerm, $limit, $offset);
  $stmt->execute();
  $result = $stmt->get_result();
} else {
  // Fetch total count of all records
  $totalRows = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
  $totalPages = ceil($totalRows / $limit);
  if ($totalPages < 1) $totalPages = 1;

  $result = $conn->query("
    SELECT u.*, COUNT(o.order_id) as total_orders
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id
    GROUP BY u.id
    ORDER BY u.id DESC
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
  <title>Registered Customers</title>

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

    /* Avatar style */
    .customer-avatar {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      object-fit: cover;
      border: 1px solid #ddd;
    }

    .default-avatar-icon {
      font-size: 40px;
      color: #94a3b8;
      line-height: 1;
      display: inline-block;
      vertical-align: middle;
    }

    /* Tooltip styling for address */
    .address-cell {
      max-width: 250px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      cursor: help;
    }

    /* Button hover */
    .btn-action:hover {
      transform: scale(1.05);
      transition: transform 0.2s ease;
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
    <h5 class="mb-0 position-absolute start-50 translate-middle-x">Registered Customers</h5>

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

    <!-- Dashboard Content Card -->
    <div class="card p-4">
      
      <!-- Top Filters bar -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-md-6">
          <h5 class="mb-0">Customers Directory</h5>
          <p class="text-muted mb-0 small">View all registered client accounts and transaction stats</p>
        </div>
        <div class="col-md-6">
          <form method="GET" class="d-flex gap-2">
            <div class="input-group">
              <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
              <input type="text" name="search" class="form-control" placeholder="Search by name, email or phone..." 
                     value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <button type="submit" class="btn btn-primary px-4">Search</button>
            <?php if ($search !== '') { ?>
              <a href="users.php" class="btn btn-outline-secondary">Clear</a>
            <?php } ?>
          </form>
        </div>
      </div>

      <!-- Table View -->
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th style="width: 50px;" class="text-center">#</th>
              <th style="width: 70px;" class="text-center">Avatar</th>
              <th>Customer Name</th>
              <th>Contact Details</th>
              <th>Default Address</th>
              <th class="text-center">Joined Date</th>
              <th class="text-center">Total Orders</th>
              <th style="width: 150px;" class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            if ($result && $result->num_rows > 0) {
              $i = 1;
              while ($row = $result->fetch_assoc()) { 
                $avatarPath = "../uploads/user_image/" . $row['image'];
                $hasAvatar = (!empty($row['image']) && file_exists(__DIR__ . "/" . $avatarPath));
                $joinedDate = date('d M Y', strtotime($row['created_at']));
                $orderCount = (int)$row['total_orders'];
            ?>
                <tr>
                  <!-- Row Index -->
                  <td class="text-center text-muted"><?php echo $i++; ?></td>
                  
                  <!-- Avatar -->
                  <td class="text-center">
                    <?php if ($hasAvatar) { ?>
                      <img src="<?php echo htmlspecialchars($avatarPath); ?>" class="customer-avatar" alt="Avatar">
                    <?php } else { ?>
                      <i class="bi bi-person-circle default-avatar-icon"></i>
                    <?php } ?>
                  </td>
                  
                  <!-- Customer Name -->
                  <td>
                    <div class="fw-bold"><?php echo htmlspecialchars($row['name']); ?></div>
                    <span class="badge bg-secondary small" style="font-size:10px;">ID: <?php echo (int)$row['id']; ?></span>
                  </td>
                  
                  <!-- Contact Details -->
                  <td>
                    <div class="small"><i class="bi bi-envelope-fill me-1 text-muted"></i><?php echo htmlspecialchars($row['email']); ?></div>
                    <div class="small mt-1"><i class="bi bi-telephone-fill me-1 text-muted"></i><?php echo htmlspecialchars($row['mobile'] ?: 'Not Provided'); ?></div>
                  </td>
                  
                  <!-- Default Address -->
                  <td>
                    <?php if (!empty($row['address'])) { ?>
                      <div class="address-cell" title="<?php echo htmlspecialchars($row['address']); ?>">
                        <i class="bi bi-geo-alt-fill me-1 text-muted"></i><?php echo htmlspecialchars($row['address']); ?>
                      </div>
                    <?php } else { ?>
                      <span class="text-muted small italic">No address saved</span>
                    <?php } ?>
                  </td>
                  
                  <!-- Joined Date -->
                  <td class="text-center text-muted small"><?php echo $joinedDate; ?></td>
                  
                  <!-- Total Orders -->
                  <td class="text-center">
                    <span class="badge rounded-pill <?php echo $orderCount > 0 ? 'bg-success' : 'bg-light text-dark'; ?>" style="font-size: 13px;">
                      <?php echo $orderCount; ?> Orders
                    </span>
                  </td>
                  
                  <!-- Action -->
                  <td class="text-center">
                    <a href="orders.php?user_id=<?php echo (int)$row['id']; ?>" class="btn btn-outline-primary btn-sm btn-action w-100">
                      <i class="bi bi-eye"></i> View Orders
                    </a>
                  </td>
                </tr>
            <?php 
              }
            } else {
            ?>
              <tr>
                <td colspan="8" class="text-center py-4 text-muted">
                  <i class="bi bi-people-fill display-6 d-block mb-3"></i>
                  No registered customers found.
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
  </script>
</body>
</html>
