<?php
include_once __DIR__ . '/config/session.php';
include 'config/db.php';

// If no pending order is in session, redirect back to homepage
if (!isset($_SESSION['pending_order'])) {
  header("Location: Myproject.php");
  exit;
}

// 10-Minute payment expiration timer logic
if (!isset($_SESSION['pending_order']['created_at'])) {
  $_SESSION['pending_order']['created_at'] = time();
}

$elapsed = time() - (int)$_SESSION['pending_order']['created_at'];
$time_limit = 600; // 10 minutes in seconds
$remaining = $time_limit - $elapsed;

if ($remaining <= 0) {
  $redirect_to = ($_SESSION['pending_order']['type'] === 'cart') ? 'cart.php' : 'Myproject.php';
  unset($_SESSION['pending_order']);
  header("Location: " . $redirect_to . "?error=payment_expired");
  exit;
}

$user_id = (int)$_SESSION['user_id'];
$pending = $_SESSION['pending_order'];
$errorMsg = "";
$successMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $utr = trim($_POST['utr'] ?? '');

  if ($utr === '') {
    $errorMsg = "Please enter the 12-digit UPI UTR / Transaction Reference Number.";
  } elseif (!preg_match('/^\d{12}$/', $utr)) {
    $errorMsg = "Please enter a valid 12-digit numeric Transaction Reference Number.";
  } else {
    // -----------------------------------------------------------------
    // VERIFY & PLACE ORDER (Database Transaction Block)
    // -----------------------------------------------------------------
    $conn->begin_transaction();

    try {
      // 1) Prepare details
      $total_amount = (float)$pending['total_amount'];
      $coupon_code = $pending['coupon_code'];
      $discount_amt = (float)$pending['discount_amount'];
      $full_name = $pending['full_name'];
      $mobile = $pending['mobile'];
      $payment_method = 'UPI';
      $address = $pending['address'];
      $city = $pending['city'];
      $state = $pending['state'];
      $pincode = $pending['pincode'];

      // Gather items list
      $items = [];
      if ($pending['type'] === 'cart') {
        $items = $pending['items'];
      } else {
        // Fetch product base price fresh from database
        $prod_id = (int)$pending['product_id'];
        $qty = (int)$pending['quantity'];
        $weight_mult = (float)$pending['weight_multiplier'];

        $stockStmt = $conn->prepare("SELECT price, offer_price, stock FROM products WHERE id = ? AND status = 1");
        $stockStmt->bind_param("i", $prod_id);
        $stockStmt->execute();
        $stockRow = $stockStmt->get_result()->fetch_assoc();

        if (!$stockRow) {
          throw new Exception("Product is no longer available.");
        }
        if ($stockRow['stock'] < $qty) {
          throw new Exception("Only " . $stockRow['stock'] . " item(s) left in stock.");
        }

        $base_price = (!empty($stockRow['offer_price']) && $stockRow['offer_price'] > 0) ? $stockRow['offer_price'] : $stockRow['price'];
        $unit_price = round($base_price * $weight_mult, 2);

        $items[] = [
          'product_id' => $prod_id,
          'quantity' => $qty,
          'unit_price' => $unit_price,
          'weight_multiplier' => $weight_mult
        ];
      }

      // 2) Decrement stock for all items
      foreach ($items as $it) {
        $prod_id = (int)$it['product_id'];
        $qty = (int)$it['quantity'];

        $upd = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
        $upd->bind_param("iii", $qty, $prod_id, $qty);
        $upd->execute();

        if ($upd->affected_rows === 0) {
          throw new Exception("Stock changed, please try again.");
        }
      }

      // 3) Create Order row (payment_status = 'Paid', order_status = 'Confirmed')
      $fullAddress = $address . ", " . $city . ", " . $state . " - " . $pincode;
      $insOrder = $conn->prepare(
        "INSERT INTO orders (user_id, total_amount, payment_method, payment_status, order_status, address, mobile, coupon_code, discount_amount, transaction_id, payment_date)
         VALUES (?, ?, ?, 'Paid', 'Confirmed', ?, ?, ?, ?, ?, NOW())"
      );
      $insOrder->bind_param("idssssds", $user_id, $total_amount, $payment_method, $fullAddress, $mobile, $coupon_code, $discount_amt, $utr);
      $insOrder->execute();
      $order_id = $conn->insert_id;

      // 4) Insert order items
      $insItem = $conn->prepare(
        "INSERT INTO order_items (order_id, product_id, price, quantity, weight_multiplier) VALUES (?, ?, ?, ?, ?)"
      );
      foreach ($items as $it) {
        $insItem->bind_param("iidid", $order_id, $it['product_id'], $it['unit_price'], $it['quantity'], $it['weight_multiplier']);
        $insItem->execute();
      }

      // 5) Insert order address
      $insAddr = $conn->prepare(
        "INSERT INTO order_addresses (order_id, name, mobile, address, city, state, pincode)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
      );
      $insAddr->bind_param("issssss", $order_id, $full_name, $mobile, $address, $city, $state, $pincode);
      $insAddr->execute();

      // 6) Clear Cart
      if ($pending['type'] === 'cart') {
        $clearCart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $clearCart->bind_param("i", $user_id);
        $clearCart->execute();
      } else {
        $prod_id = (int)$pending['product_id'];
        $clearCart = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        $clearCart->bind_param("ii", $user_id, $prod_id);
        $clearCart->execute();
      }

      // Commit transaction
      $conn->commit();

      // If a coupon was used, mark it as used in user_coupons
      if (!empty($coupon_code)) {
        $useStmt = $conn->prepare("UPDATE user_coupons SET is_used = 1 WHERE user_id = ? AND coupon_code = ? AND is_used = 0");
        $useStmt->bind_param("is", $user_id, $coupon_code);
        $useStmt->execute();
      }

      // Clean session variables
      unset($_SESSION['pending_order']);
      unset($_SESSION['coupon']);

      require_once __DIR__ . '/includes/email_helper.php';
      sendOrderConfirmationEmail($order_id);

      header("Location: order_success.php?order_id=" . $order_id);
      exit;
    } catch (Exception $e) {
      $conn->rollback();
      $errorMsg = "Error placing order: " . $e->getMessage();
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UPI Payment Verification</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/header.css">
  <link rel="stylesheet" href="assets/css/footer.css">
  <style>
    body {
      background-color: #f8fafc;
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }

    .payment-container {
      max-width: 650px;
      margin: 40px auto;
    }

    .progress-stepper {
      display: flex;
      justify-content: space-between;
      margin-bottom: 30px;
      position: relative;
    }

    .progress-stepper::before {
      content: '';
      position: absolute;
      top: 15px;
      left: 5%;
      right: 5%;
      height: 2px;
      background: #e2e8f0;
      z-index: 1;
    }

    .step-node {
      position: relative;
      z-index: 2;
      background: #f8fafc;
      padding: 0 10px;
      text-align: center;
    }

    .step-circle {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: #e2e8f0;
      color: #64748b;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 8px;
      font-weight: bold;
      font-size: 14px;
      border: 2px solid #e2e8f0;
    }

    .step-node.active .step-circle {
      background: #ffc107;
      color: #000;
      border-color: #ffca28;
    }

    .step-node.complete .step-circle {
      background: #2ecc71;
      color: #fff;
      border-color: #27ae60;
    }

    .step-label {
      font-size: 12px;
      font-weight: 600;
      color: #64748b;
    }

    .step-node.active .step-label {
      color: #0f172a;
    }

    .payment-card {
      background: #ffffff;
      border-radius: 20px;
      border: none;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
      padding: 30px;
    }

    .qr-box {
      background: #f8fafc;
      border-radius: 15px;
      padding: 20px;
      border: 1px dashed #cbd5e1;
      display: inline-block;
    }

    .instruction-step {
      display: flex;
      gap: 15px;
      align-items: flex-start;
      margin-bottom: 15px;
    }

    .instruction-num {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background: #ffca28;
      color: #000;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      font-size: 12px;
      flex-shrink: 0;
      margin-top: 2px;
    }

    .instruction-text {
      font-size: 14px;
      color: #334155;
    }

    .amount-badge {
      font-size: 24px;
      font-weight: 800;
      color: #1e3a8a;
      background: #eff6ff;
      padding: 10px 20px;
      border-radius: 12px;
      display: inline-block;
    }

    .verify-btn {
      background: linear-gradient(135deg, #ffca28, #ffb300);
      border: none;
      color: #000;
      font-weight: 700;
      padding: 14px;
      border-radius: 10px;
      font-size: 16px;
      transition: all 0.2s;
    }

    .verify-btn:hover {
      background: linear-gradient(135deg, #ffb300, #ffa000);
      transform: translateY(-1px);
    }

    .spinner-border {
      display: none;
    }

    /* Modal dialog styling if user goes back */
    .cancel-link {
      color: #ef4444;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      transition: color 0.2s;
    }

    .cancel-link:hover {
      color: #dc2626;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <?php include("includes/header.php"); ?>
  <div class="container payment-container">
    <!-- Progress Stepper -->
    <div class="progress-stepper">
      <div class="step-node complete">
        <div class="step-circle"><i class="bi bi-check"></i></div>
        <div class="step-label">Checkout Details</div>
      </div>
      <div class="step-node active">
        <div class="step-circle">2</div>
        <div class="step-label">UPI Payment</div>
      </div>
      <div class="step-node">
        <div class="step-circle">3</div>
        <div class="step-label">Order Confirmed</div>
      </div>
    </div>
    <!-- Main Payment Card -->
    <div class="payment-card">
      <div class="text-center mb-4">
        <h4 class="fw-bold mb-1">Scan & Pay via UPI</h4>
        <p class="text-muted small">Please complete the payment to place your order</p>
        <div class="my-3">
          <div class="amount-badge">₹<?php echo number_format((float)$pending['total_amount'], 2); ?></div>
        </div>
        <div class="text-danger fw-bold my-2" style="font-size: 15px;">
          <i class="bi bi-clock-history me-1"></i> Time remaining to pay: <span id="countdownTimer">10:00</span>
        </div>
      </div>
      <!-- Error Alerts -->
      <?php if ($errorMsg !== "") { ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $errorMsg; ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php } ?>
      <div class="row g-4 mt-1">
        <!-- QR Code Column -->
        <div class="col-md-5 text-center">
          <div class="qr-box">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=upi://pay?pa=8081305371@nyes%26pn=Laddoo%26am=<?php echo urlencode(number_format((float)$pending['total_amount'], 2, '.', '')); ?>"
                 alt="UPI Payment QR Code" class="img-fluid" style="width: 180px; height: 180px;">
          </div>
          <div class="mt-2 text-muted small">
            Merchant UPI ID: <strong class="text-dark">8081305371@nyes</strong>
          </div>
        </div>
        <!-- Instructions Column -->
        <div class="col-md-7">
          <h6 class="fw-bold mb-3 text-dark">Steps to complete payment:</h6>
          <div class="instruction-step">
            <div class="instruction-num">1</div>
            <div class="instruction-text">Scan the QR code using GPay, PhonePe, Paytm, or any UPI app.</div>
          </div>
          <div class="instruction-step">
            <div class="instruction-num">2</div>
            <div class="instruction-text">Enter the exact amount <strong>₹<?php echo number_format((float)$pending['total_amount'], 2); ?></strong> and pay.</div>
          </div>
          <div class="instruction-step">
            <div class="instruction-num">3</div>
            <div class="instruction-text">Open the payment history, locate the receipt, and find the <strong>12-digit UPI UTR / Transaction Reference Number</strong>.</div>
          </div>
        </div>
      </div>
      <hr class="my-4">
      <!-- Verification Form -->
      <form action="" method="POST" id="verifyForm">
        <div class="mb-4">
          <label class="form-label fw-bold text-dark mb-1">Enter 12-Digit Transaction ID (UTR)</label>
          <div class="input-group">
            <span class="input-group-text bg-light text-muted"><i class="bi bi-shield-check"></i></span>
            <input type="text" name="utr" id="utrInput" class="form-control form-control-lg"
                   maxlength="12" required placeholder="e.g. 627190858543" style="font-size: 16px; font-weight: 600;">
          </div>
          <div class="form-text text-muted mt-2">
            *Please double-check the UTR digit sequence. Inputting incorrect values will block order dispatch.
          </div>
        </div>
        <div class="d-grid mb-3">
          <button type="submit" class="verify-btn" id="submitBtn">
            <span class="spinner-border spinner-border-sm me-2" role="status"></span>
            <span class="btn-text">Verify & Complete Order</span>
          </button>
        </div>
        <div class="text-center">
          <a href="Myproject.php" class="cancel-link" onclick="return confirm('Cancel this payment? No order details will be saved.')">
            <i class="bi bi-x-circle me-1"></i> Cancel Payment & Return
          </a>
        </div>
      </form>
    </div>
  </div>
  <?php include("includes/footer.php"); ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Validation constraint in frontend
    document.getElementById("verifyForm").addEventListener("submit", function(e) {
      const utrInput = document.getElementById("utrInput");
      const val = utrInput.value.trim();

      if (!/^\d{12}$/.test(val)) {
        e.preventDefault();
        alert("❌ Please enter a valid 12-digit numeric Transaction UTR Number.");
        return;
      }

      // Show spinner, disable buttons to prevent double submissions
      document.getElementById("submitBtn").disabled = true;
      document.querySelector(".spinner-border").style.display = "inline-block";
      document.querySelector(".btn-text").innerText = "Verifying Transaction...";
    });

    // Enforce digit inputs only
    document.getElementById("utrInput").addEventListener("input", function() {
      this.value = this.value.replace(/\D/g, "");
    });

    // 10-Minute Countdown Timer
    let remainingSeconds = <?php echo (int) $remaining; ?>;
    const timerDisplay = document.getElementById("countdownTimer");

    function updateTimer() {
      if (remainingSeconds <= 0) {
        timerDisplay.textContent = "00:00";
        alert("⏰ Payment time limit exceeded (10 minutes). You will be redirected back to try again.");
        window.location.href = "<?php echo ($pending['type'] === 'cart') ? 'cart.php' : 'Myproject.php'; ?>?error=payment_expired";
        return;
      }

      const minutes = String(Math.floor(remainingSeconds / 60)).padStart(2, '0');
      const seconds = String(remainingSeconds % 60).padStart(2, '0');
      timerDisplay.textContent = `${minutes}:${seconds}`;
      remainingSeconds--;

      setTimeout(updateTimer, 1000);
    }

    updateTimer();
  </script>
</body>
</html>