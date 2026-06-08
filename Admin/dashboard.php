<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

// Data Fetch
$p = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc();
$o = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc();
$s = $conn->query("SELECT SUM(quantity) as total FROM order_items")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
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
    <a href="change_password.php"><i class="bi bi-key"></i> Change Password</a>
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
          <h5>Sales Analytics</h5>
          <canvas id="salesChart"></canvas>
        </div>
      </div>

      <!-- Productivity Section -->
      <div class="row mt-4">

        <div class="col-md-6">
          <div class="card">
            <div class="card-body">
              <h5>Recent Activity</h5>
              <ul>
                <li>🛒 New order placed</li>
                <li>📦 Product added</li>
                <li>✏️ Stock updated</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card">
            <div class="card-body">
              <h5>Performance</h5>
              <p>📈 Orders Growth: +12%</p>
              <p>🔥 Best Product: Laddoo</p>
              <p>⚡ Conversion Rate: 3.2%</p>
            </div>
          </div>
        </div>

      </div>

      <!-- Insights -->
      <div class="card mt-4">
        <div class="card-body">
          <h5>Quick Insights</h5>
          <ul>
            <li>🛒 Orders increasing → Manage stock</li>
            <li>📦 Low inventory → Add products</li>
            <li>🔥 High sales → Promote top items</li>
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

    // Chart
    new Chart(document.getElementById('salesChart'), {
      type: 'doughnut',
      data: {
        labels: ['Products', 'Orders', 'Sold'],
        datasets: [{
          data: [
            <?php echo $p['total']; ?>,
            <?php echo $o['total']; ?>,
            <?php echo $s['total'] ?? 0; ?>
          ]
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'bottom'
          }
        }
      }
    });
  </script>

</body>

</html>