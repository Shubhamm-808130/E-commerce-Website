<?php
include '../config/db.php';

// FETCH ORDERS WITH USER NAME
$result = $conn->query("
  SELECT o.*, u.name 
  FROM orders o
  LEFT JOIN users u ON o.user_id = u.id
  ORDER BY o.order_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Orders</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: #f1f5f9;
    }

    .topbar {
      background: #fff;
      padding: 15px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
    }

    .table thead {
      background: #0f172a;
      color: #fff;
    }

    .table tbody tr:hover {
      background: #f8fafc;
      transition: 0.2s;
    }

    .container {
      max-width: 1100px;
    }
  </style>
</head>

<body>

  <!-- Topbar -->
  <div class="topbar">
    <a href="dashboard.php" class="btn btn-light">
      <i class="bi bi-arrow-left"></i> Back
    </a>
    <h5 class="mb-0">📦 Orders Management</h5>
  </div>

  <div class="container mt-4">

    <div class="card">
      <div class="card-body">

        <h6 class="mb-3">All Orders</h6>

        <div class="table-responsive">
          <table class="table table-hover align-middle">

            <thead>
              <tr>
                <th>S.no.</th>
                <th>User</th>
                <th>Products</th>
                <th>Address</th> <!-- NEW -->
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>

              <?php $i = 1;
              while ($row = $result->fetch_assoc()) { ?>

                <tr>
                  <td><?= $i++; ?></td>

                  <!-- USER -->
                  <td>
                    <i class="bi bi-person-circle"></i>
                    <?= $row['name'] ?? 'Guest'; ?>
                  </td>

                  <!-- PRODUCTS -->
                  <td>
                    <?php
                    $items = $conn->query(
                      "
                  SELECT oi.*, p.name 
                  FROM order_items oi
                  JOIN products p ON oi.product_id = p.id
                  WHERE oi.order_id = " . $row['order_id']
                    );

                    while ($item = $items->fetch_assoc()) {
                      echo "<div>" . $item['name'] . " (" . $item['quantity'] . ")</div>";
                    }
                    ?>
                  </td>

                  <!-- ADDRESS (NEW) -->
                  <td>
                    <?php
                    $addr = $conn->query(
                      "
                  SELECT * FROM order_addresses 
                  WHERE order_id = " . $row['order_id']
                    );

                    if ($addr->num_rows > 0) {
                      $a = $addr->fetch_assoc();

                      echo "<div><strong>" . $a['name'] . "</strong></div>";
                      echo "<div>" . $a['address'] . "</div>";
                      echo "<div>" . $a['city'] . " - " . $a['pincode'] . "</div>";
                      echo "<div>" . $a['mobile'] . "</div>";
                    } else {
                      echo "<span class='text-muted'>No Address</span>";
                    }
                    ?>
                  </td>

                  <!-- TOTAL -->
                  <td><strong>₹<?= $row['total_amount']; ?></strong></td>

                  <!-- PAYMENT -->
                  <td>
                    <span class="badge bg-info"><?= $row['payment_method']; ?></span><br>
                    <small><?= $row['payment_status']; ?></small>
                  </td>

                  <!-- STATUS -->
                  <td>
                    <select class="form-select form-select-sm status-change" data-id="<?= $row['order_id']; ?>">
                      <?php
                      $statuses = ['Pending', 'Confirmed', 'Shipped', 'Delivered', 'Cancelled'];
                      foreach ($statuses as $s) {
                        $selected = ($row['order_status'] == $s) ? 'selected' : '';
                        echo "<option $selected>$s</option>";
                      }
                      ?>
                    </select>
                  </td>

                  <!-- DATE -->
                  <td><?= date("d M Y", strtotime($row['order_date'])); ?></td>

                  <!-- ACTION -->
                  <td>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="<?= $row['order_id']; ?>">
                      <i class="bi bi-trash"></i>
                    </button>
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
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <script>
    // UPDATE STATUS
    $('.status-change').change(function() {
      let id = $(this).data('id');
      let status = $(this).val();

      $.post('update_order.php', {
        order_id: id,
        status: status
      }, function() {
        alert('Status Updated');
      });
    });

    // DELETE ORDER
    $('.delete-btn').click(function() {
      if (confirm('Delete this order?')) {
        let id = $(this).data('id');

        $.post('delete_order.php', {
          id: id
        }, function() {
          location.reload();
        });
      }
    });
  </script>

</body>

</html>