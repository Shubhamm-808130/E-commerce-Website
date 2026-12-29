<?php
require_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/../config/session.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

// ==========================
// TOP CARDS
// ==========================
$p = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc();
$o = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc();
$s = $conn->query("SELECT SUM(quantity) as total FROM order_items")->fetch_assoc();
$c = $conn->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 'Cancelled'")->fetch_assoc();
$r = $conn->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 'Returned'")->fetch_assoc();

// ==========================
// SALES ANALYTICS — last 6 months order count + revenue
// ==========================
$monthLabels = [];
$monthOrderCounts = [];
$monthRevenue = [];

for ($i = 5; $i >= 0; $i--) {
  $monthStart = date('Y-m-01', strtotime("-$i months"));
  $monthEnd   = date('Y-m-t', strtotime("-$i months"));
  $label      = date('M Y', strtotime($monthStart));

  $stmt = $conn->prepare("SELECT COUNT(*) as cnt, COALESCE(SUM(total_amount),0) as revenue FROM orders WHERE order_date BETWEEN ? AND ?");
  $endDateTime = $monthEnd . " 23:59:59";
  $stmt->bind_param("ss", $monthStart, $endDateTime);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();

  $monthLabels[] = $label;
  $monthOrderCounts[] = (int) $row['cnt'];
  $monthRevenue[] = (float) $row['revenue'];
}

// MULTI-LINE CHART DATA: last 6 months trend for Ordered, Cancelled, Delivered, Returned
$trendLabels = [];
$trendOrdered = [];
$trendCancelled = [];
$trendDelivered = [];
$trendReturned = [];

for ($i = 5; $i >= 0; $i--) {
  $monthStart = date('Y-m-01', strtotime("-$i months"));
  $monthEnd   = date('Y-m-t', strtotime("-$i months"));
  $label      = date('M Y', strtotime($monthStart));
  $endDateTime = $monthEnd . " 23:59:59";

  $trendLabels[] = $label;

  // 1) Total Orders placed in this month
  $st1 = $conn->prepare("SELECT COUNT(*) as cnt FROM orders WHERE order_date BETWEEN ? AND ?");
  $st1->bind_param("ss", $monthStart, $endDateTime);
  $st1->execute();
  $trendOrdered[] = (int)$st1->get_result()->fetch_assoc()['cnt'];

  // 2) Delivered orders in this month
  $st2 = $conn->prepare("SELECT COUNT(*) as cnt FROM orders WHERE order_status = 'Delivered' AND order_date BETWEEN ? AND ?");
  $st2->bind_param("ss", $monthStart, $endDateTime);
  $st2->execute();
  $trendDelivered[] = (int)$st2->get_result()->fetch_assoc()['cnt'];

  // 3) Cancelled orders in this month
  $st3 = $conn->prepare("SELECT COUNT(*) as cnt FROM orders WHERE order_status = 'Cancelled' AND order_date BETWEEN ? AND ?");
  $st3->bind_param("ss", $monthStart, $endDateTime);
  $st3->execute();
  $trendCancelled[] = (int)$st3->get_result()->fetch_assoc()['cnt'];

  // 4) Returned orders in this month
  $st4 = $conn->prepare("SELECT COUNT(*) as cnt FROM orders WHERE order_status = 'Returned' AND order_date BETWEEN ? AND ?");
  $st4->bind_param("ss", $monthStart, $endDateTime);
  $st4->execute();
  $trendReturned[] = (int)$st4->get_result()->fetch_assoc()['cnt'];
}

// ==========================
// RECENT ACTIVITY — combine recent orders + recently added/updated products
// ==========================
$activity = [];

$recentOrders = $conn->query("SELECT order_id, total_amount, order_date FROM orders ORDER BY order_date DESC LIMIT 5");
while ($row = $recentOrders->fetch_assoc()) {
  $activity[] = [
    'icon' => '🛒',
    'text' => "New order #" . $row['order_id'] . " placed — ₹" . number_format($row['total_amount'], 2),
    'time' => $row['order_date'],
  ];
}

$recentProducts = $conn->query("SELECT name, created_at, updated_at FROM products ORDER BY created_at DESC LIMIT 5");
while ($row = $recentProducts->fetch_assoc()) {
  $activity[] = [
    'icon' => '📦',
    'text' => "Product \"" . $row['name'] . "\" added",
    'time' => $row['created_at'],
  ];

  // Only show a separate "updated" entry if it was actually edited after creation
  if (strtotime($row['updated_at']) > strtotime($row['created_at']) + 60) {
    $activity[] = [
      'icon' => '✏️',
      'text' => "Product \"" . $row['name'] . "\" updated",
      'time' => $row['updated_at'],
    ];
  }
}

// Sort combined activity feed by time, most recent first
usort($activity, function ($a, $b) {
  return strtotime($b['time']) <=> strtotime($a['time']);
});
$activity = array_slice($activity, 0, 6);

function timeAgo($datetime)
{
  $diff = time() - strtotime($datetime);
  if ($diff < 60) return "just now";
  if ($diff < 3600) return floor($diff / 60) . "m ago";
  if ($diff < 86400) return floor($diff / 3600) . "h ago";
  return floor($diff / 86400) . "d ago";
}

// ==========================
// PERFORMANCE — real metrics
// ==========================

// Orders growth: this month vs last month
$thisMonthStart = date('Y-m-01');
$lastMonthStart = date('Y-m-01', strtotime('-1 month'));
$lastMonthEnd   = date('Y-m-t', strtotime('-1 month'));

$thisMonthCount = $conn->query("SELECT COUNT(*) as cnt FROM orders WHERE order_date >= '$thisMonthStart'")->fetch_assoc()['cnt'];
$lastMonthCount = $conn->query("SELECT COUNT(*) as cnt FROM orders WHERE order_date BETWEEN '$lastMonthStart' AND '$lastMonthEnd 23:59:59'")->fetch_assoc()['cnt'];

if ($lastMonthCount > 0) {
  $ordersGrowth = round((($thisMonthCount - $lastMonthCount) / $lastMonthCount) * 100, 1);
} else {
  $ordersGrowth = $thisMonthCount > 0 ? 100 : 0;
}

// Best-selling product (by quantity sold across all orders)
$bestProductRow = $conn->query("
  SELECT p.name, SUM(oi.quantity) as qty_sold
  FROM order_items oi
  JOIN products p ON oi.product_id = p.id
  GROUP BY oi.product_id
  ORDER BY qty_sold DESC
  LIMIT 1
")->fetch_assoc();
$bestProduct = $bestProductRow['name'] ?? 'No sales yet';

// Average order value
$avgOrderRow = $conn->query("SELECT COALESCE(AVG(total_amount),0) as avg_val FROM orders")->fetch_assoc();
$avgOrderValue = round($avgOrderRow['avg_val'], 2);

// ==========================
// QUICK INSIGHTS — real, actionable data
// ==========================
$lowStockRow = $conn->query("SELECT COUNT(*) as cnt FROM products WHERE stock < 10 AND status = 1")->fetch_assoc();
$lowStockCount = (int) $lowStockRow['cnt'];

$lowStockNames = [];
$lowStockList = $conn->query("SELECT name, stock FROM products WHERE stock < 10 AND status = 1 ORDER BY stock ASC LIMIT 3");
while ($row = $lowStockList->fetch_assoc()) {
  $lowStockNames[] = $row['name'] . " (" . $row['stock'] . " left)";
}

$pendingOrdersRow = $conn->query("SELECT COUNT(*) as cnt FROM orders WHERE order_status = 'Pending'")->fetch_assoc();
$pendingOrdersCount = (int) $pendingOrdersRow['cnt'];

$topCategoryRow = $conn->query("
  SELECT c.name, SUM(oi.quantity) as qty_sold
  FROM order_items oi
  JOIN products p ON oi.product_id = p.id
  JOIN categories c ON p.category_id = c.category_id
  GROUP BY p.category_id
  ORDER BY qty_sold DESC
  LIMIT 1
")->fetch_assoc();
$topCategory = $topCategoryRow['name'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/dark_mode.css" rel="stylesheet">
  <script src="assets/dark_mode.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      background: #f1f5f9;
    }

    .main.full {
      margin-left: 0;
    }

    /* Topbar */
    .topbar {
      background: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    /* Cards */
    .card-box {
      border-radius: 12px;
      padding: 20px;
      color: white;
      transition: .3s;
    }

    .card-box:hover {
      transform: translateY(-5px);
    }

    .blue {
      background: linear-gradient(135deg, #3b82f6, #2563eb);
    }

    .green {
      background: linear-gradient(135deg, #10b981, #059669);
    }

    .orange {
      background: linear-gradient(135deg, #f59e0b, #d97706);
    }

    .red {
      background: linear-gradient(135deg, #ef4444, #dc3545);
    }

    .darkorange {
      background: linear-gradient(135deg, #fd7e14, #e8590c);
    }

    .dashboard-link-card {
      text-decoration: none;
      color: inherit;
      display: block;
    }

    .card-box {
      border-radius: 12px;
      padding: 20px;
      color: white;
      transition: .3s;
    }

    /* Extra Premium */
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    h5 {
      font-weight: 600;
    }

    @keyframes pulse-glowing {
      0% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.7);
      }

      70% {
        transform: scale(1);
        box-shadow: 0 0 0 5px rgba(25, 135, 84, 0);
      }

      100% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(25, 135, 84, 0);
      }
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
    <!-- Topbar -->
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
      <h5 class="mb-0 position-absolute start-50 translate-middle-x">Dashboard</h5>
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
      <!-- Cards -->
      <div class="row g-4">
        <div class="col-md col-6">
          <div class="card-box blue">
            <h6>Total Products</h6>
            <h2><?php echo $p['total']; ?></h2>
          </div>
        </div>
        <div class="col-md col-6">
          <div class="card-box green">
            <h6>Total Orders</h6>
            <h2><?php echo $o['total']; ?></h2>
          </div>
        </div>
        <div class="col-md col-6">
          <div class="card-box orange">
            <h6>Items Sold</h6>
            <h2><?php echo $s['total'] ?? 0; ?></h2>
          </div>
        </div>
        <div class="col-md col-6">
          <div class="card-box red">
            <h6>Cancelled Orders</h6>
            <h2><?php echo $c['total']; ?></h2>
          </div>
        </div>
        <div class="col-md col-6">
          <div class="card-box darkorange">
            <h6>Returned Orders</h6>
            <h2><?php echo $r['total']; ?></h2>
          </div>
        </div>
      </div>
      <!-- Charts Grid Row -->
      <div class="row mt-4 g-4">
        <!-- Left: Sales Analytics Pie/Bar Chart -->
        <div class="col-lg-6">
          <div class="card h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Sales Analytics</h5>
                <div class="btn-group btn-group-sm" role="group">
                  <button type="button" class="btn btn-outline-primary active" id="btnPieChart" onclick="switchChart('pie')">Pie</button>
                  <button type="button" class="btn btn-outline-primary" id="btnBarChart" onclick="switchChart('bar')">Bar (6mo revenue)</button>
                </div>
              </div>
              <div style="height: 280px;">
                <canvas id="salesChart"></canvas>
              </div>
            </div>
          </div>
        </div>
        <!-- Right: Status Trends Multi-Line Chart -->
        <div class="col-lg-6">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title mb-3">Order Status Trends (Last 6 Months)</h5>
              <div style="height: 280px;">
                <canvas id="trendChart"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Productivity Section -->
      <div class="row mt-4 g-4">
        <!-- Left: Recent Activity -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title fw-bold mb-3"><i class="bi bi-clock-history text-primary me-1"></i>Recent Activity</h5>
              <?php if (empty($activity)) { ?>
                <p class="text-muted mb-0">No recent activity yet.</p>
              <?php } else { ?>
                <ul class="list-unstyled mb-0">
                  <?php foreach ($activity as $item) { ?>
                    <li class="mb-2">
                      <?php echo $item['icon']; ?>
                      <?php echo htmlspecialchars($item['text']); ?>
                      <span class="text-muted small">— <?php echo timeAgo($item['time']); ?></span>
                    </li>
                  <?php } ?>
                </ul>
              <?php } ?>
            </div>
          </div>
        </div>
        <!-- Right: Quick Insights -->
        <div class="col-md-6">
          <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title fw-bold mb-3"><i class="bi bi-lightning-charge text-warning me-1"></i>Quick Insights</h5>
              <ul class="list-group list-group-flush mb-0">
                <li class="list-group-item bg-transparent px-0 py-3">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <span class="fs-5">📈</span>
                      <strong>Total Units Sold</strong>
                      <div class="text-muted small">Lifetime sales volume in units</div>
                    </div>
                    <span class="badge bg-success rounded-pill fs-6"><?php echo (int)$s['total']; ?></span>
                  </div>
                </li>
                <li class="list-group-item bg-transparent px-0 py-3">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <span class="fs-5">🕒</span>
                      <strong>Pending Orders</strong>
                      <div class="text-muted small">Awaiting confirmations</div>
                    </div>
                    <span class="badge bg-warning text-dark rounded-pill fs-6"><?php echo $pendingOrdersCount; ?></span>
                  </div>
                </li>
                <li class="list-group-item bg-transparent px-0 py-3">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <span class="fs-5">🔥</span>
                      <strong>Top-Selling Category</strong>
                      <div class="text-muted small">Highest category sales volume</div>
                    </div>
                    <span class="fw-bold text-primary"><?php echo $topCategory ? htmlspecialchars($topCategory) : 'No sales yet'; ?></span>
                  </div>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <!-- Insights Grid Row -->
      <div class="row mt-4 mb-4 g-4">
        <!-- Left: Performance + Low Stock Restock Alerts -->
        <div class="col-lg-6 d-flex flex-column gap-4">
          <!-- Card 1: Performance -->
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title fw-bold mb-3"><i class="bi bi-graph-up text-info me-1"></i>Performance</h5>
              <p class="mb-3">
                📈 Orders Growth (vs last month):
                <strong class="<?php echo $ordersGrowth >= 0 ? 'text-success' : 'text-danger'; ?>">
                  <?php echo ($ordersGrowth >= 0 ? '+' : '') . $ordersGrowth; ?>%
                </strong>
              </p>
              <p class="mb-3">🔥 Best Selling Product: <strong><?php echo htmlspecialchars($bestProduct); ?></strong></p>
              <p class="mb-0">⚡ Average Order Value: <strong>₹<?php echo number_format($avgOrderValue, 2); ?></strong></p>
            </div>
          </div>
          
          <!-- Card 2: Low Stock Restock Alerts -->
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title fw-bold mb-3"><i class="bi bi-exclamation-triangle text-danger me-1"></i>Low Stock Restock Alerts</h5>
              <div class="table-responsive" style="max-height: 200px; overflow-y: auto;">
                <table class="table table-sm table-hover align-middle mb-0">
                  <thead>
                    <tr>
                      <th>Product</th>
                      <th class="text-center">Stock Left</th>
                      <th class="text-end">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $restockList = $conn->query("SELECT id, name, stock FROM products WHERE stock < 10 AND status = 1 ORDER BY stock ASC");
                    if ($restockList && $restockList->num_rows > 0) {
                      while ($prod = $restockList->fetch_assoc()) {
                        $stockVal = (int)$prod['stock'];
                        $badgeClass = $stockVal == 0 ? 'bg-danger' : ($stockVal <= 3 ? 'bg-warning text-dark' : 'bg-secondary');
                    ?>
                        <tr>
                          <td class="fw-semibold"><?php echo htmlspecialchars($prod['name']); ?></td>
                          <td class="text-center">
                            <span class="badge <?php echo $badgeClass; ?> px-2 py-1">
                              <?php echo $stockVal; ?> left
                            </span>
                          </td>
                          <td class="text-end">
                            <a href="edit_product.php?id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size: 11px; font-weight: 600;">
                              <i class="bi bi-pencil-square"></i> Restock
                            </a>
                          </td>
                        </tr>
                    <?php
                      }
                    } else {
                      echo "<tr><td colspan='3' class='text-center text-muted py-3'>All products are sufficiently stocked.</td></tr>";
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Sales & Stock -->
        <div class="col-lg-6">
          <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title fw-bold mb-3"><i class="bi bi-graph-up-arrow text-success me-1"></i>Sales & Stock</h5>
              <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                <table class="table table-sm table-hover align-middle mb-0">
                  <thead>
                    <tr>
                      <th>Product</th>
                      <th class="text-center">Units Sold</th>
                      <th class="text-center">Stock Left</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $salesStockQuery = "
                      SELECT p.id, p.name, p.stock, COALESCE(SUM(oi.quantity), 0) as total_sold
                      FROM products p
                      LEFT JOIN order_items oi ON p.id = oi.product_id
                      GROUP BY p.id
                      ORDER BY total_sold DESC, p.name ASC
                    ";
                    $salesStockList = $conn->query($salesStockQuery);
                    if ($salesStockList && $salesStockList->num_rows > 0) {
                      while ($prod = $salesStockList->fetch_assoc()) {
                        $stockVal = (int)$prod['stock'];
                        $soldVal = (int)$prod['total_sold'];
                        $stockBadge = $stockVal == 0 ? 'bg-danger' : ($stockVal < 10 ? 'bg-warning text-dark' : 'bg-success');
                    ?>
                        <tr>
                          <td class="fw-semibold"><?php echo htmlspecialchars($prod['name']); ?></td>
                          <td class="text-center fw-bold text-success"><?php echo $soldVal; ?> sold</td>
                          <td class="text-center">
                            <span class="badge <?php echo $stockBadge; ?> px-2 py-1">
                              <?php echo $stockVal; ?> remaining
                            </span>
                          </td>
                        </tr>
                    <?php
                      }
                    } else {
                      echo "<tr><td colspan='3' class='text-center text-muted py-3'>No products found.</td></tr>";
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("collapsed");
      document.getElementById("main").classList.toggle("collapsed");
    }

    // ======================
    // DARK MODE TOGGLE (applies site-wide via localStorage — see assets/dark-mode.js)
    // ======================
    function handleDarkToggle() {
      const nowOn = !window.isAdminDarkMode();
      window.setAdminDarkMode(nowOn);
      document.getElementById("darkToggle").classList.toggle("on", nowOn);

      // Redraw active chart to refresh colors
      const activeType = document.getElementById('btnPieChart').classList.contains('active') ? 'pie' : 'bar';
      switchChart(activeType);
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

    // Chart — switchable between Pie (overview) and Bar (6-month revenue trend)
    const salesChartCtx = document.getElementById('salesChart');
    let salesChart;

    const pieConfig = {
      type: 'pie',
      data: {
        labels: ['Products', 'Orders', 'Items Sold', 'Cancelled Orders', 'Returned Orders'],
        datasets: [{
          data: [
            <?php echo $p['total']; ?>,
            <?php echo $o['total']; ?>,
            <?php echo $s['total'] ?? 0; ?>,
            <?php echo $c['total']; ?>,
            <?php echo $r['total']; ?>
          ],
          backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#fd7e14']
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              color: '#334155',
              font: {
                family: 'Poppins',
                size: 12,
                weight: '500'
              }
            }
          }
        }
      }
    };

    const barConfig = {
      type: 'bar',
      data: {
        labels: <?php echo json_encode($monthLabels); ?>,
        datasets: [{
          label: 'Revenue (₹)',
          data: <?php echo json_encode($monthRevenue); ?>,
          backgroundColor: '#3b82f6',
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: {
              color: '#e2e8f0'
            },
            ticks: {
              color: '#64748b'
            }
          },
          x: {
            grid: {
              display: false
            },
            ticks: {
              color: '#64748b'
            }
          }
        }
      }
    };

    function switchChart(type) {
      if (salesChart) {
        salesChart.destroy();
      }

      const isDark = window.isAdminDarkMode();

      if (type === 'pie') {
        pieConfig.options.plugins.legend.labels.color = isDark ? '#f8fafc' : '#334155';
        salesChart = new Chart(salesChartCtx, pieConfig);
      } else {
        barConfig.options.scales.y.grid.color = isDark ? '#334155' : '#e2e8f0';
        barConfig.options.scales.y.ticks.color = isDark ? '#94a3b8' : '#64748b';
        barConfig.options.scales.x.ticks.color = isDark ? '#94a3b8' : '#64748b';
        salesChart = new Chart(salesChartCtx, barConfig);
      }

      document.getElementById('btnPieChart').classList.toggle('active', type === 'pie');
      document.getElementById('btnBarChart').classList.toggle('active', type === 'bar');
    }

    // Default view: Pie chart
    switchChart('pie');

    // Status Trends Multi-Line Chart
    const trendChartCtx = document.getElementById('trendChart');
    const trendChart = new Chart(trendChartCtx, {
      type: 'line',
      data: {
        labels: <?php echo json_encode($trendLabels); ?>,
        datasets: [{
            label: 'Ordered',
            data: <?php echo json_encode($trendOrdered); ?>,
            borderColor: '#10b981', // green
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            tension: 0.3,
            fill: true
          },
          {
            label: 'Delivered',
            data: <?php echo json_encode($trendDelivered); ?>,
            borderColor: '#3b82f6', // blue
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.3,
            fill: true
          },
          {
            label: 'Cancelled',
            data: <?php echo json_encode($trendCancelled); ?>,
            borderColor: '#ef4444', // red
            backgroundColor: 'rgba(239, 68, 68, 0.1)',
            tension: 0.3,
            fill: true
          },
          {
            label: 'Returned',
            data: <?php echo json_encode($trendReturned); ?>,
            borderColor: '#fd7e14', // orange
            backgroundColor: 'rgba(253, 126, 20, 0.1)',
            tension: 0.3,
            fill: true
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom'
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 1
            }
          }
        }
      }
    });
  </script>
</body>
</html>