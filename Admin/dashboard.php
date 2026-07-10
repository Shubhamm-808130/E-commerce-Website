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

    /* Sidebar */
    .sidebar {
      width: 250px;
      height: 100vh;
      background: #0f172a;
      position: fixed;
      transition: .3s;
      padding-top: 20px;
    }

    .sidebar.hide {
      margin-left: -250px;
    }

    .sidebar a {
      display: block;
      color: #cbd5e1;
      padding: 12px 20px;
      text-decoration: none;
    }

    .sidebar a:hover {
      background: #1e293b;
      color: white;
    }

    /* Main */
    .main {
      margin-left: 250px;
      transition: .3s;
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

    /* Extra Premium */
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    h5 {
      font-weight: 600;
    }
  </style>
</head>

<body>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <h4 class="text-center text-white mb-4">Welcome Admin</h4>

    <a href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="products.php"><i class="bi bi-box"></i> Products</a>
    <a href="orders.php"><i class="bi bi-cart"></i> Orders</a>
    <a href="admin_profile.php"><i class="bi bi-person-circle"></i> My Profile</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>

  <!-- Main -->
  <div class="main" id="main">

    <!-- Topbar -->
    <div class="topbar">
      <button class="btn btn-light" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
      </button>
      <h5 class="mb-0">Dashboard</h5>

      <div class="dark-toggle-wrap">
        <i class="bi bi-sun"></i>
        <div class="dark-toggle" id="darkToggle" onclick="handleDarkToggle()">
          <div class="knob"></div>
        </div>
        <i class="bi bi-moon-stars"></i>
      </div>
    </div>

    <div class="container mt-4">

      <!-- Cards -->
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card-box blue">
            <h6>Total Products</h6>
            <h2><?php echo $p['total']; ?></h2>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-box green">
            <h6>Total Orders</h6>
            <h2><?php echo $o['total']; ?></h2>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-box orange">
            <h6>Total Sold</h6>
            <h2><?php echo $s['total'] ?? 0; ?></h2>
          </div>
        </div>
      </div>

      <!-- Chart -->
      <div class="card mt-4">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <h5>Sales Analytics</h5>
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

      <!-- Productivity Section -->
      <div class="row mt-4">

        <div class="col-md-6">
          <div class="card">
            <div class="card-body">
              <h5>Recent Activity</h5>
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

        <div class="col-md-6">
          <div class="card">
            <div class="card-body">
              <h5>Performance</h5>
              <p>
                📈 Orders Growth (vs last month):
                <strong class="<?php echo $ordersGrowth >= 0 ? 'text-success' : 'text-danger'; ?>">
                  <?php echo ($ordersGrowth >= 0 ? '+' : '') . $ordersGrowth; ?>%
                </strong>
              </p>
              <p>🔥 Best Selling Product: <strong><?php echo htmlspecialchars($bestProduct); ?></strong></p>
              <p>⚡ Average Order Value: <strong>₹<?php echo number_format($avgOrderValue, 2); ?></strong></p>
            </div>
          </div>
        </div>

      </div>

      <!-- Insights -->
      <div class="card mt-4">
        <div class="card-body">
          <h5>Quick Insights</h5>
          <ul class="mb-0">
            <li>
              📦 <?php echo $lowStockCount; ?> product<?php echo $lowStockCount == 1 ? '' : 's'; ?> running low on stock
              <?php if (!empty($lowStockNames)) { ?>
                — <?php echo htmlspecialchars(implode(', ', $lowStockNames)); ?>
              <?php } ?>
            </li>
            <li>🕒 <?php echo $pendingOrdersCount; ?> order<?php echo $pendingOrdersCount == 1 ? '' : 's'; ?> currently pending — needs action</li>
            <li>
              🔥 Top-selling category:
              <strong><?php echo $topCategory ? htmlspecialchars($topCategory) : 'No sales yet'; ?></strong>
            </li>
          </ul>
        </div>
      </div>

    </div>
  </div>

  <script>
    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("hide");
      document.getElementById("main").classList.toggle("full");
    }

    // ======================
    // DARK MODE TOGGLE (applies site-wide via localStorage — see assets/dark-mode.js)
    // ======================
    function handleDarkToggle() {
      const nowOn = !window.isAdminDarkMode();
      window.setAdminDarkMode(nowOn);
      document.getElementById("darkToggle").classList.toggle("on", nowOn);
    }

    document.getElementById("darkToggle").classList.toggle("on", window.isAdminDarkMode());

    // Chart — switchable between Pie (overview) and Bar (6-month revenue trend)
    const salesChartCtx = document.getElementById('salesChart');
    let salesChart;

    const pieConfig = {
      type: 'pie',
      data: {
        labels: ['Products', 'Orders', 'Items Sold'],
        datasets: [{
          data: [
            <?php echo $p['total']; ?>,
            <?php echo $o['total']; ?>,
            <?php echo $s['total'] ?? 0; ?>
          ],
          backgroundColor: ['#3b82f6', '#10b981', '#f59e0b']
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom'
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
            beginAtZero: true
          }
        }
      }
    };

    function switchChart(type) {
      if (salesChart) {
        salesChart.destroy();
      }
      salesChart = new Chart(salesChartCtx, type === 'pie' ? pieConfig : barConfig);

      document.getElementById('btnPieChart').classList.toggle('active', type === 'pie');
      document.getElementById('btnBarChart').classList.toggle('active', type === 'bar');
    }

    // Default view: Pie chart
    switchChart('pie');
  </script>

</body>

</html>