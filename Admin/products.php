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
  </style>

</head>

<body>

  <!-- Topbar -->
  <div class="topbar">

    <!-- ✅ Back Button -->
    <a href="dashboard.php" class="btn btn-light">
      <i class="bi bi-arrow-left"></i> Back
    </a>

    <h5>📦 Product Management</h5>

    <div class="d-flex align-items-center gap-3">
      <div class="dark-toggle-wrap">
        <i class="bi bi-sun"></i>
        <div class="dark-toggle" id="darkToggle" onclick="handleDarkToggle()">
          <div class="knob"></div>
        </div>
        <i class="bi bi-moon-stars"></i>
      </div>

      <a href="add_product.php" class="btn btn-primary">
        <i class="bi bi-plus"></i> Add Product
      </a>
    </div>

  </div>

  <div class="container mt-4">

    <div class="card">
      <div class="card-body">

        <!-- Search -->
        <div class="mb-3">
          <input type="text" id="searchInput" class="form-control" placeholder="🔍 Search product...">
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
  </script>

</body>

</html>