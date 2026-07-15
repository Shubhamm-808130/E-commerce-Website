<?php
include_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/db.php';

// Check login
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id <= 0) {
  die("Invalid Order ID.");
}

// Fetch order
$orderStmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
$orderStmt->bind_param("i", $order_id);
$orderStmt->execute();
$order = $orderStmt->get_result()->fetch_assoc();

if (!$order) {
  die("Order not found.");
}

// Check authorization: User must own the order, or it must be admin
if (!isset($_SESSION['admin']) && $order['user_id'] != $_SESSION['user_id']) {
  die("You are not authorized to view this invoice.");
}

// Block invoice until payment is Paid
if (strtolower(trim($order['payment_status'] ?? '')) !== 'paid') {
  die("Invoice is not available because the payment is pending.");
}

// Fetch address
$addrStmt = $conn->prepare("SELECT * FROM order_addresses WHERE order_id = ?");
$addrStmt->bind_param("i", $order_id);
$addrStmt->execute();
$address = $addrStmt->get_result()->fetch_assoc();

// Fetch items
$itemsStmt = $conn->prepare("
  SELECT oi.*, p.name 
  FROM order_items oi
  JOIN products p ON oi.product_id = p.id
  WHERE oi.order_id = ?
");
$itemsStmt->bind_param("i", $order_id);
$itemsStmt->execute();
$items = $itemsStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Invoice - Order #<?php echo $order_id; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .invoice-card {
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      padding: 40px;
      margin: 40px auto;
      max-width: 850px;
    }

    .invoice-header {
      border-bottom: 2px solid #edf2f7;
      padding-bottom: 20px;
      margin-bottom: 30px;
    }

    .company-logo {
      font-size: 28px;
      font-weight: 800;
      color: #ff6f00;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .invoice-title {
      font-size: 32px;
      font-weight: 700;
      color: #0f172a;
    }

    .table thead {
      background: #f8fafc;
    }

    .table th {
      font-weight: 600;
      text-transform: uppercase;
      font-size: 12px;
      color: #64748b;
      letter-spacing: 0.5px;
    }

    .bill-to-title {
      font-weight: 700;
      color: #1e293b;
      margin-bottom: 10px;
      text-transform: uppercase;
      font-size: 13px;
      letter-spacing: 0.5px;
    }

    .bill-to-content {
      color: #475569;
      font-size: 14px;
      line-height: 1.6;
    }

    .print-actions {
      max-width: 850px;
      margin: 0 auto 40px;
      text-align: right;
    }

    /* Print styles */
    @media print {
      body {
        background: #fff;
      }

      .invoice-card {
        box-shadow: none;
        border: none;
        padding: 0;
        margin: 0 auto;
      }

      .print-actions {
        display: none !important;
      }
    }
  </style>
</head>

<body>

  <div class="container">
    
    <!-- Print Actions -->
    <div class="print-actions mt-4">
      <button onclick="window.print()" class="btn btn-primary px-4 py-2 shadow-sm">
        <i class="bi bi-printer me-2"></i> Print / Save as PDF
      </button>
      <a href="javascript:window.close()" class="btn btn-light border px-4 py-2 ms-2 shadow-sm">
        <i class="bi bi-x-circle me-1"></i> Close Window
      </a>
    </div>

    <!-- Invoice Sheet -->
    <div class="invoice-card">
      
      <!-- Top header -->
      <div class="invoice-header d-flex justify-content-between align-items-center flex-wrap g-3">
        <div>
          <div class="company-logo"><i class="bi bi-box2-heart text-warning me-1"></i>Laddoo Shop</div>
          <p class="text-muted small mb-0">Premium Indian Sweets & Dry Fruits</p>
        </div>
        <div class="text-end">
          <div class="invoice-title">INVOICE</div>
          <span class="text-muted small">Invoice No: #INV-<?php echo str_pad($order_id, 6, "0", STR_PAD_LEFT); ?></span>
        </div>
      </div>

      <!-- Details row -->
      <div class="row mb-4 g-3">
        <div class="col-sm-6">
          <div class="bill-to-title">Bill To:</div>
          <div class="bill-to-content">
            <?php if ($address) { ?>
              <strong><?php echo htmlspecialchars($address['name']); ?></strong><br>
              <?php echo htmlspecialchars($address['address']); ?><br>
              <?php echo htmlspecialchars($address['city'] . ", " . $address['state'] . " - " . $address['pincode']); ?><br>
              <i class="bi bi-telephone text-muted small me-1"></i> <?php echo htmlspecialchars($address['mobile']); ?>
            <?php } else { ?>
              <span class="text-muted">No address provided.</span>
            <?php } ?>
          </div>
        </div>
        <div class="col-sm-6 text-sm-end">
          <div class="bill-to-title">Invoice Details:</div>
          <div class="bill-to-content">
            <strong>Order ID:</strong> #<?php echo $order_id; ?><br>
            <strong>Order Date &amp; Time:</strong> <?php echo date('d M Y h:i A', strtotime($order['order_date'])); ?><br>
            <strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method']); ?><br>
            <strong>Payment Status:</strong> <?php echo htmlspecialchars($order['payment_status']); ?><br>
            <?php if (!empty($order['payment_date'])) { ?>
              <strong>Payment Date &amp; Time:</strong> <?php echo date('d M Y h:i A', strtotime($order['payment_date'])); ?><br>
            <?php } ?>
            <strong>Order Status:</strong> 
            <span class="badge <?php echo strtolower($order['order_status']) === 'delivered' ? 'bg-success' : 'bg-secondary'; ?>">
              <?php echo htmlspecialchars($order['order_status']); ?>
            </span>
          </div>
        </div>
      </div>

      <!-- Items Table -->
      <div class="table-responsive mb-4">
        <table class="table align-middle">
          <thead>
            <tr>
              <th style="width: 50px;" class="text-center">#</th>
              <th>Product Details</th>
              <th class="text-end" style="width: 120px;">Unit Price</th>
              <th class="text-center" style="width: 100px;">Qty</th>
              <th class="text-end" style="width: 150px;">Total</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $weightLabels = ['0.25' => '250g', '0.5' => '500g', '1' => '1kg', '2' => '2kg'];
            if ($items && $items->num_rows > 0) {
              $idx = 1;
              while ($row = $items->fetch_assoc()) {
                $lineTotal = $row['price'] * $row['quantity'];
                
                $multiplier = (float)($row['weight_multiplier'] ?? 1.00);
                $weightKey = (string)$multiplier;
                if ($multiplier == 1.0) $weightKey = '1';
                if ($multiplier == 2.0) $weightKey = '2';
                $weightLabel = $weightLabels[$weightKey] ?? ($multiplier * 1000 . "g");
            ?>
                <tr>
                  <td class="text-center text-muted"><?php echo $idx++; ?></td>
                  <td class="fw-semibold text-dark">
                    <?php echo htmlspecialchars($row['name']); ?>
                    <span class="text-muted fw-normal" style="font-size: 13px;">(<?php echo htmlspecialchars($weightLabel); ?>)</span>
                  </td>
                  <td class="text-end">₹<?php echo number_format($row['price'], 2); ?></td>
                  <td class="text-center"><?php echo (int)$row['quantity']; ?></td>
                  <td class="text-end fw-bold">₹<?php echo number_format($lineTotal, 2); ?></td>
                </tr>
            <?php
              }
            }
            ?>
          </tbody>
        </table>
      </div>

      <!-- Summary row -->
      <div class="row justify-content-end mt-4">
        <div class="col-sm-5">
          <table class="table table-sm table-borderless">
            <tbody>
              <?php 
              $discount = (float)($order['discount_amount'] ?? 0.00);
              $grandTotal = (float)$order['total_amount'];
              $subtotalBeforeDiscount = $grandTotal + $discount;
              ?>
              <tr>
                <td class="text-muted">Subtotal:</td>
                <td class="text-end fw-semibold">₹<?php echo number_format($subtotalBeforeDiscount, 2); ?></td>
              </tr>
              <?php if ($discount > 0 && !empty($order['coupon_code'])) { ?>
                <tr>
                  <td class="text-muted">Discount (<?php echo htmlspecialchars($order['coupon_code']); ?>):</td>
                  <td class="text-end text-danger fw-semibold">-₹<?php echo number_format($discount, 2); ?></td>
                </tr>
              <?php } ?>
              <tr>
                <td class="text-muted">Shipping Fee:</td>
                <td class="text-end text-success fw-semibold">FREE</td>
              </tr>
              <tr class="border-top">
                <td class="fw-bold fs-5 text-dark">Grand Total:</td>
                <td class="text-end fw-bold fs-5 text-primary">₹<?php echo number_format($grandTotal, 2); ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Footer -->
      <div class="text-center mt-5 pt-4 border-top text-muted small">
        <p class="mb-0 fw-semibold">Thank you for your purchase from Laddoo Shop!</p>
        <p class="mb-0 small">If you have any questions about this invoice, please contact support.</p>
      </div>

    </div>

  </div>

</body>
</html>
