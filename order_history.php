<?php
include_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/db.php';

// Check login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// Fetch orders
$orderStmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_id DESC");
$orderStmt->bind_param("i", $user_id);
$orderStmt->execute();
$order_result = $orderStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>My Order History - Laddoo Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
      min-height: 100vh;
      padding: 30px 10px;
    }

    .container {
      max-width: 800px;
      margin: 0 auto;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      padding: 30px;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      border-bottom: 2px solid #f1f5f9;
      padding-bottom: 15px;
    }

    .back-btn {
      font-size: 15px;
      text-decoration: none;
      background: #ffca28;
      padding: 10px 18px;
      border-radius: 8px;
      color: #000;
      font-weight: bold;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: background 0.2s;
    }

    .back-btn:hover {
      background: #ffc107;
    }

    .page-title {
      margin: 0;
      color: #0f172a;
      font-size: 24px;
      font-weight: bold;
    }

    .orders-list {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .order-card {
      background: #f8fafc;
      border: 1px solid #edf2f7;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .order-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
      flex-wrap: wrap;
      gap: 10px;
    }

    .order-id {
      margin: 0;
      font-size: 18px;
      font-weight: bold;
      color: #1e293b;
    }

    .badge {
      padding: 5px 12px;
      border-radius: 6px;
      color: #fff;
      font-size: 13px;
      font-weight: 600;
      text-transform: capitalize;
    }

    .badge.pending,
    .badge.ordered {
      background: #ff9800;
    }

    .badge.confirmed {
      background: #9c27b0;
    }

    .badge.shipped {
      background: #2196f3;
    }

    .badge.delivered {
      background: #4caf50;
    }

    .badge.cancelled {
      background: #dc3545;
    }

    .badge.returned {
      background: #fd7e14;
    }

    .order-items-list {
      margin: 12px 0;
      font-size: 14px;
      color: #475569;
      background: #fff;
      border-radius: 8px;
      border: 1px solid #e2e8f0;
      padding: 10px 15px;
    }

    .order-item-row {
      display: flex;
      align-items: center;
      gap: 15px;
      padding: 10px 0;
      border-bottom: 1px solid #f1f5f9;
    }

    .order-item-row img {
      width: 55px;
      height: 55px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid #e2e8f0;
    }

    .order-item-details {
      flex: 1;
      color: #334155;
    }

    .order-item-row:last-child {
      border-bottom: none;
    }

    .order-meta {
      display: flex;
      justify-content: space-between;
      font-size: 14px;
      color: #64748b;
      margin-top: 10px;
      flex-wrap: wrap;
      gap: 10px;
    }

    .tracking {
      display: flex;
      gap: 10px;
      margin-top: 15px;
    }

    .step {
      flex: 1;
      text-align: center;
      padding: 8px;
      border-radius: 6px;
      background: #e2e8f0;
      color: #64748b;
      font-size: 13px;
      font-weight: bold;
    }

    .step.active {
      background: #4caf50;
      color: #fff;
    }

    .action-row {
      display: flex;
      gap: 12px;
      margin-top: 15px;
      flex-wrap: wrap;
    }

    .cancel-btn {
      background: #dc3545;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      font-weight: bold;
      transition: background 0.2s;
    }

    .cancel-btn:hover {
      background: #c82333;
    }

    .invoice-btn {
      background: #0284c7;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      text-decoration: none;
      font-weight: bold;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: background 0.2s;
    }

    .invoice-btn:hover {
      background: #0369a1;
      color: white;
    }

    .return-btn {
      background: #fd7e14;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      font-weight: bold;
      transition: background 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .return-btn:hover {
      background: #e8590c;
    }
  </style>
</head>

<body>

  <div class="container">

    <div class="top-bar">
      <h2 class="page-title"><i class="bi bi-journal-text me-2 text-warning"></i>My Order History</h2>
      <a href="dashboard.php" class="back-btn">
        <i class="bi bi-arrow-left"></i> Back to Profile
      </a>
    </div>

    <div class="orders-list">

      <?php if ($order_result && mysqli_num_rows($order_result) > 0) { ?>

        <?php while ($order = mysqli_fetch_assoc($order_result)) { ?>

          <?php
          $status = strtolower(trim($order['order_status'] ?? 'pending'));

          // Fetch items belonging to this order
          $itemStmt = $conn->prepare("
            SELECT oi.quantity, oi.price, oi.weight_multiplier, p.name, p.image
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
          ");
          $itemStmt->bind_param("i", $order['order_id']);
          $itemStmt->execute();
          $orderItems = $itemStmt->get_result();

          // User can cancel order while status is Pending, Confirmed, or Shipped (i.e. not Delivered, Cancelled, or Returned)
          $canCancel = ($status === 'pending' || $status === 'confirmed' || $status === 'shipped');
          ?>

          <div class="order-card">

            <div class="order-header">
              <h3 class="order-id">Order #<?php echo (int) $order['order_id']; ?></h3>
              <span class="badge <?php echo htmlspecialchars($status); ?>">
                <?php echo ucfirst($status); ?>
              </span>
            </div>

            <!-- Items list wrapper -->
            <div class="order-items-list">
              <?php
              $weightLabels = ['0.25' => '250g', '0.5' => '500g', '1' => '1kg', '2' => '2kg'];
              while ($item = $orderItems->fetch_assoc()) { 
                $img_path = "Admin/uploads/" . $item['image'];
                
                $multiplier = (float)($item['weight_multiplier'] ?? 1.00);
                $weightKey = (string)$multiplier;
                if ($multiplier == 1.0) $weightKey = '1';
                if ($multiplier == 2.0) $weightKey = '2';
                $weightLabel = $weightLabels[$weightKey] ?? ($multiplier * 1000 . "g");
              ?>
                <div class="order-item-row">
                  <img src="<?php echo htmlspecialchars($img_path); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                  <div class="order-item-details">
                    <span class="fw-semibold text-dark"><?php echo htmlspecialchars($item['name']); ?></span>
                    <span class="text-muted small"> (<?php echo htmlspecialchars($weightLabel); ?>)</span><br>
                    <small class="text-muted">
                      Qty: <?php echo (int) $item['quantity']; ?> &times; ₹<?php echo number_format($item['price'], 2); ?>
                    </small>
                  </div>
                </div>
              <?php } ?>
            </div>

            <div class="order-meta">
              <span><strong>Total Amount:</strong> ₹<?php echo number_format($order['total_amount'], 2); ?></span>
              <span><strong>Order Date:</strong> <?php echo date("d M Y h:i A", strtotime($order['order_date'])); ?></span>
            </div>

            <!-- Tracking stages -->
            <div class="tracking">
              <div class="step <?php if ($status != 'cancelled') echo 'active'; ?>">Ordered</div>
              <div class="step <?php if (in_array($status, ['shipped', 'delivered', 'returned'], true)) echo 'active'; ?>">Shipped</div>
              <div class="step <?php if (in_array($status, ['delivered', 'returned'], true)) echo 'active'; ?>">Delivered</div>
            </div>

            <div class="action-row">
              <!-- Cancel button -->
              <?php if ($canCancel) { ?>
                <button type="button" class="cancel-btn" onclick="cancelOrder(<?php echo (int) $order['order_id']; ?>, this)">
                  <i class="bi bi-x-circle me-1"></i> Cancel Order
                </button>
              <?php } ?>

              <!-- Download Invoice button (only available if delivered and paid) -->
              <?php 
              $isPaid = (strtolower(trim($order['payment_status'] ?? '')) === 'paid');
              if ($status === 'delivered' && $isPaid) { 
              ?>
                <a href="invoice.php?order_id=<?php echo (int) $order['order_id']; ?>" class="invoice-btn" target="_blank">
                  <i class="bi bi-file-earmark-pdf-fill"></i> Download Invoice
                </a>
              <?php } ?>

              <!-- Return Order button (only available if delivered and within 7 days) -->
              <?php
              $orderTime = strtotime($order['order_date']);
              $daysSinceOrder = (time() - $orderTime) / 86400;
              $canReturn = ($status === 'delivered' && $daysSinceOrder <= 7);
              if ($canReturn) {
              ?>
                <button type="button" class="return-btn" onclick="returnOrder(<?php echo (int) $order['order_id']; ?>, this)">
                  <i class="bi bi-arrow-counterclockwise text-white me-1"></i> Return Order
                </button>
              <?php } ?>
            </div>

          </div>

        <?php } ?>

      <?php } else { ?>
        <div style="text-align: center; padding: 40px; color: #64748b;">
          <i class="bi bi-cart-x" style="font-size: 64px;"></i>
          <p style="margin-top: 15px; font-size: 18px; font-weight: bold;">No orders found 😢</p>
          <p class="small text-muted">You haven't placed any orders yet.</p>
        </div>
      <?php } ?>

    </div>

  </div>

  <script>
    // CANCEL ORDER
    function cancelOrder(orderId, btn) {
      if (!confirm("Are you sure you want to cancel this order?")) {
        return;
      }

      btn.disabled = true;
      btn.innerText = "Cancelling...";

      fetch("cancel_order.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },
          body: "order_id=" + encodeURIComponent(orderId)
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            location.reload();
          } else {
            alert(data.message || "Could not cancel order.");
            btn.disabled = false;
            btn.innerHTML = "<i class='bi bi-x-circle me-1'></i> Cancel Order";
          }
        })
        .catch(() => {
          alert("Something went wrong. Please try again.");
          btn.disabled = false;
          btn.innerHTML = "<i class='bi bi-x-circle me-1'></i> Cancel Order";
        });
    }

    // RETURN ORDER
    function returnOrder(orderId, btn) {
      if (!confirm("Are you sure you want to return this order?")) {
        return;
      }

      btn.disabled = true;
      btn.innerText = "Registering return...";

      fetch("return_order.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },
          body: "order_id=" + encodeURIComponent(orderId)
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            location.reload();
          } else {
            alert(data.message || "Could not return order.");
            btn.disabled = false;
            btn.innerHTML = "<i class='bi bi-arrow-counterclockwise text-white me-1'></i> Return Order";
          }
        })
        .catch(() => {
          alert("Something went wrong. Please try again.");
          btn.disabled = false;
          btn.innerHTML = "<i class='bi bi-arrow-counterclockwise text-white me-1'></i> Return Order";
        });
    }
  </script>

</body>
</html>
