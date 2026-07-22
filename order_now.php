<?php
include_once __DIR__ . '/config/session.php';
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = (int) $_SESSION['user_id'];

// ==========================
// GET PRODUCT ID (from URL, safe)
// ==========================
$product_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($product_id <= 0) {
  header("Location: Myproject.php");
  exit;
}

// ==========================
// FETCH PRODUCT (prepared statement)
// ==========================
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND status = 1");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product_result = $stmt->get_result();

if ($product_result->num_rows == 0) {
  die("Product not found");
}

$product = $product_result->fetch_assoc();

// ==========================
// WEIGHT / SIZE MULTIPLIER (no DB change — derived from base 1kg price)
// ==========================
$allowedMultipliers = [0.25, 0.5, 1.0, 2.0];
$weightLabels = ['0.25' => '250g', '0.5' => '500g', '1' => '1kg', '2' => '2kg']; // string keys — float keys get truncated to int in PHP

// Multiplier can arrive via URL (?weight=0.5) or via the hidden form field on POST
$rawWeight = $_POST['weight_multiplier'] ?? $_GET['weight'] ?? 1;
$weight_multiplier = (float) $rawWeight;

if (!in_array($weight_multiplier, $allowedMultipliers, true)) {
  $weight_multiplier = 1.0;
}

$weightLabel = $weightLabels[(string) $weight_multiplier] ?? '1kg';

// Effective base price (offer price if set, else normal price) — always from DB, never trust client
$base_unit_price = (!empty($product['offer_price']) && $product['offer_price'] > 0)
  ? $product['offer_price']
  : $product['price'];

// Final per-unit price after applying the weight multiplier
$unit_price = round($base_unit_price * $weight_multiplier, 2);

// ==========================
// FETCH USER (for prefill + mobile)
// ==========================
$userStmt = $conn->prepare("SELECT name, mobile, address FROM users WHERE id = ?");
$userStmt->bind_param("i", $user_id);
$userStmt->execute();
$user = $userStmt->get_result()->fetch_assoc();

$prefill_address = $user['address'] ?? '';
$prefill_city = '';
$prefill_state = '';
$prefill_pincode = '';

$addrStmt = $conn->prepare("SELECT house_no, road_name, city, state, pincode, landmark FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC LIMIT 1");
$addrStmt->bind_param("i", $user_id);
$addrStmt->execute();
$addrRow = $addrStmt->get_result()->fetch_assoc();

if ($addrRow) {
  $addrParts = [];
  if (!empty($addrRow['house_no'])) $addrParts[] = $addrRow['house_no'];
  if (!empty($addrRow['road_name'])) $addrParts[] = $addrRow['road_name'];
  if (!empty($addrRow['landmark'])) $addrParts[] = "Landmark: " . $addrRow['landmark'];

  $prefill_address = implode(", ", $addrParts);
  $prefill_city = $addrRow['city'];
  $prefill_state = $addrRow['state'];
  $prefill_pincode = $addrRow['pincode'];
}

// ==========================
// PREFILL QUANTITY FROM CART
// (Buy Now adds this product to the cart first, so checkout should
// start with whatever quantity is currently sitting in the cart)
// ==========================
$initial_qty = 1;
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  $cartQtyStmt = $conn->prepare("SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?");
  $cartQtyStmt->bind_param("ii", $user_id, $product_id);
  $cartQtyStmt->execute();
  $cartRow = $cartQtyStmt->get_result()->fetch_assoc();
  if ($cartRow && (int) $cartRow['quantity'] > 0) {
    $initial_qty = (int) $cartRow['quantity'];
  }
}

// ==========================
// COUPON CALCULATIONS FOR DIRECT BUY NOW
// ==========================
$discount = 0.0;
$couponCode = '';
$cartSubtotal = $unit_price * $initial_qty;
$finalTotal = $cartSubtotal;

if (isset($_SESSION['coupon'])) {
  $cp = $_SESSION['coupon'];
  if ($cartSubtotal >= (float)$cp['min_order_amount']) {
    $couponCode = $cp['code'];
    if ($cp['type'] === 'percentage') {
      $discount = ($cartSubtotal * (float)$cp['discount']) / 100.0;
    } else {
      $discount = (float)$cp['discount'];
    }
    if ($discount > $cartSubtotal) {
      $discount = $cartSubtotal;
    }
    $finalTotal = $cartSubtotal - $discount;
  } else {
    unset($_SESSION['coupon']);
  }
}

$errorMsg = "";

// ==========================
// FORM SUBMIT
// ==========================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  // Quantity — sanitize, minimum 1
  $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;
  if ($quantity < 1) {
    $quantity = 1;
  }

  // Delivery details
  $full_name   = trim($_POST['full_name'] ?? $user['name'] ?? '');
  $mobile      = trim($_POST['mobile'] ?? $user['mobile'] ?? '');
  $address     = trim($_POST['final_address'] ?? '');
  $city        = trim($_POST['city'] ?? '');
  $state       = trim($_POST['state'] ?? '');
  $pincode     = trim($_POST['pincode'] ?? '');
  $payment     = ($_POST['payment_method'] ?? 'COD') === 'UPI' ? 'UPI' : 'COD';
  $upi_id      = trim($_POST['upi_id'] ?? '');

  if ($full_name === '' || $mobile === '' || $address === '' || $city === '' || $state === '' || $pincode === '') {
    $errorMsg = "Please fill in all delivery details.";
  } elseif (!preg_match('/^\d{6}$/', $pincode)) {
    $errorMsg = "Please enter a valid 6-digit pincode.";
  } else {

    // Delivery availability check — never trust the client-side check alone
    $stateStmt = $conn->prepare("SELECT id FROM allowed_states WHERE LOWER(TRIM(state_name)) = LOWER(TRIM(?)) AND status = 1 LIMIT 1");
    $stateStmt->bind_param("s", $state);
    $stateStmt->execute();
    $stateAvailable = $stateStmt->get_result()->num_rows > 0;

    if (!$stateAvailable) {
      $errorMsg = "Sorry, we don't deliver to the state ($state) of pincode {$pincode} yet.";
    } else {

      // Re-check stock right before placing order (fresh read)
      $stockStmt = $conn->prepare("SELECT price, offer_price, stock FROM products WHERE id = ? AND status = 1");
      $stockStmt->bind_param("i", $product_id);
      $stockStmt->execute();
      $stockRow = $stockStmt->get_result()->fetch_assoc();

      if (!$stockRow) {
        $errorMsg = "Product is no longer available.";
      } elseif ($stockRow['stock'] < $quantity) {
        $errorMsg = "Only " . $stockRow['stock'] . " item(s) left in stock.";
      } else {

        // Price is ALWAYS recalculated from DB — client can never change it
        $server_base_price = (!empty($stockRow['offer_price']) && $stockRow['offer_price'] > 0)
          ? $stockRow['offer_price']
          : $stockRow['price'];

        // Apply the same validated weight multiplier from earlier
        $server_unit_price = round($server_base_price * $weight_multiplier, 2);

        $total_amount = $server_unit_price * $quantity;

        $discount_amt = 0.00;
        $coupon_code = null;

        // Apply coupon discount if set
        if (isset($_SESSION['coupon'])) {
          $cp = $_SESSION['coupon'];
          if ($total_amount >= (float)$cp['min_order_amount']) {
            $coupon_code = $cp['code'];
            if ($cp['type'] === 'percentage') {
              $discount_amt = ($total_amount * (float)$cp['discount']) / 100.0;
            } else {
              $discount_amt = (float)$cp['discount'];
            }
            if ($discount_amt > $total_amount) {
              $discount_amt = $total_amount;
            }
            $total_amount -= $discount_amt;
          } else {
            unset($_SESSION['coupon']);
          }
        }

        // If payment is UPI, intercept and redirect to payment page
        if ($payment === 'UPI') {
          $_SESSION['pending_order'] = [
            'type' => 'single',
            'product_id' => $product_id,
            'quantity' => $quantity,
            'weight_multiplier' => $weight_multiplier,
            'total_amount' => $total_amount,
            'coupon_code' => $coupon_code,
            'discount_amount' => $discount_amt,
            'full_name' => $full_name,
            'mobile' => $mobile,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'pincode' => $pincode,
            'payment_method' => 'UPI'
          ];
          header("Location: pay_upi.php");
          exit;
        }

        // ==========================
        // TRANSACTION: stock -> orders -> order_items -> order_addresses
        // ==========================
        $conn->begin_transaction();

        try {
          // 1) Decrement stock (atomic, only if enough stock)
          $upd = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
          $upd->bind_param("iii", $quantity, $product_id, $quantity);
          $upd->execute();

          if ($upd->affected_rows === 0) {
            throw new Exception("Stock changed, please try again.");
          }

          // 2) Insert into orders
          $insOrder = $conn->prepare(
            "INSERT INTO orders (user_id, total_amount, payment_method, payment_status, order_status, address, mobile, coupon_code, discount_amount)
           VALUES (?, ?, ?, 'Pending', 'Pending', ?, ?, ?, ?)"
          );
          $fullAddress = $address . ", " . $city . ", " . $state . " - " . $pincode;
          $insOrder->bind_param("idssssd", $user_id, $total_amount, $payment, $fullAddress, $mobile, $coupon_code, $discount_amt);
          $insOrder->execute();
          $order_id = $conn->insert_id;

          // 3) Insert into order_items
          $insItem = $conn->prepare(
            "INSERT INTO order_items (order_id, product_id, price, quantity, weight_multiplier) VALUES (?, ?, ?, ?, ?)"
          );
          $insItem->bind_param("iidid", $order_id, $product_id, $server_unit_price, $quantity, $weight_multiplier);
          $insItem->execute();

          // 4) Insert into order_addresses
          $insAddr = $conn->prepare(
            "INSERT INTO order_addresses (order_id, name, mobile, address, city, state, pincode)
           VALUES (?, ?, ?, ?, ?, ?, ?)"
          );
          $insAddr->bind_param("issssss", $order_id, $full_name, $mobile, $address, $city, $state, $pincode);
          $insAddr->execute();

          // Clear this specific item from the cart if it exists there
          $clearCartItem = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
          $clearCartItem->bind_param("ii", $user_id, $product_id);
          $clearCartItem->execute();

          // If a coupon was used, mark it as used in user_coupons
          if (!empty($coupon_code)) {
            $useStmt = $conn->prepare("UPDATE user_coupons SET is_used = 1 WHERE user_id = ? AND coupon_code = ? AND is_used = 0");
            $useStmt->bind_param("is", $user_id, $coupon_code);
            $useStmt->execute();
          }

          // Clear applied coupon from session
          unset($_SESSION['coupon']);

          $conn->commit();

          require_once __DIR__ . '/includes/email_helper.php';
          sendOrderConfirmationEmail($order_id);

          header("Location: order_success.php?order_id=" . $order_id);
          exit;
        } catch (Throwable $e) {
          $conn->rollback();
          $errorMsg = "Could not place order: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine();
        }
      }
    } // closes pincode-availability else block
  }
}

$image_path = "Admin/uploads/" . $product['image'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout - Laddoo</title>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ffecd2, #fcb69f);
    }

    .wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    .checkout {
      display: flex;
      flex-wrap: wrap;
      width: 950px;
      max-width: 100%;
      background: white;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }

    .left {
      width: 60%;
      padding: 30px;
      box-sizing: border-box;
    }

    .right {
      width: 40%;
      background: #fafafa;
      padding: 30px;
      border-left: 1px solid #eee;
      box-sizing: border-box;
    }

    .error-box {
      background: #ffe0e0;
      color: #b30000;
      padding: 10px 15px;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .address-box {
      background: #fff3e9;
      padding: 15px;
      border-radius: 12px;
      margin-bottom: 20px;
    }

    .address-box label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      margin: 10px 0 4px;
    }

    .address-box input,
    .address-box textarea {
      width: 100%;
      padding: 8px 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      box-sizing: border-box;
      font-family: inherit;
    }

    .row-2 {
      display: flex;
      gap: 10px;
    }

    .row-2>div {
      flex: 1;
    }

    .qty-box {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 20px;
    }

    .qty-box button {
      width: 35px;
      height: 35px;
      border: none;
      background: #ff7a18;
      color: white;
      font-size: 18px;
      border-radius: 8px;
      cursor: pointer;
    }

    .qty-box input {
      width: 50px;
      text-align: center;
      border: 1px solid #ddd;
      border-radius: 8px;
      height: 35px;
    }

    .payment {
      display: flex;
      gap: 10px;
    }

    .payment label {
      flex: 1;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid #ddd;
      text-align: center;
      cursor: pointer;
    }

    input[type="radio"] {
      display: none;
    }

    input[type="radio"]:checked+label {
      background: #ff7a18;
      color: white;
    }

    button.place-btn {
      width: 100%;
      padding: 14px;
      margin-top: 15px;
      background: #ff7a18;
      color: white;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      font-size: 16px;
    }

    .summary-box {
      background: white;
      padding: 20px;
      border-radius: 15px;
    }

    .price {
      display: flex;
      justify-content: space-between;
      margin-bottom: 12px;
    }

    .total {
      font-weight: bold;
      font-size: 18px;
    }

    #upiSection {
      display: none;
      margin-top: 15px;
      text-align: center;
    }

    #upiInput {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-top: 10px;
      box-sizing: border-box;
    }

    .product-img {
      width: 100%;
      border-radius: 15px;
      margin-bottom: 15px;
      height: 220px;
      object-fit: cover;
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="checkout">
      <!-- LEFT -->
      <div class="left">
        <h2>Checkout</h2>
        <?php if ($errorMsg) { ?>
          <div class="error-box"><?php echo htmlspecialchars($errorMsg); ?></div>
        <?php } ?>
        <form method="POST" id="orderForm">
          <input type="hidden" name="payment_method" id="finalPayment" value="COD">
          <input type="hidden" name="weight_multiplier" value="<?php echo htmlspecialchars($weight_multiplier); ?>">
          <!-- DELIVERY DETAILS -->
          <div class="address-box">
            <strong>Delivery Details</strong>
            <label>Full Name</label>
            <input type="text" name="full_name" required
              value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>">
            <label>Mobile Number</label>
            <input type="text" name="mobile" required
              value="<?php echo htmlspecialchars($user['mobile'] ?? ''); ?>">
             <label>Address</label>
             <textarea name="final_address" rows="2" required><?php echo htmlspecialchars($_POST['final_address'] ?? $prefill_address); ?></textarea>
             <div class="row-2">
               <div>
                 <label>City</label>
                 <input type="text" name="city" id="cityInput" required value="<?php echo htmlspecialchars($_POST['city'] ?? $prefill_city); ?>">
               </div>
               <div>
                 <label>State</label>
                 <input type="text" name="state" id="stateInput" required value="<?php echo htmlspecialchars($_POST['state'] ?? $prefill_state); ?>">
               </div>
             </div>
             <label>Pincode</label>
             <input type="text" name="pincode" id="pincodeInput" required maxlength="6" pattern="\d{6}" placeholder="6-digit pincode" value="<?php echo htmlspecialchars($_POST['pincode'] ?? $prefill_pincode); ?>">
             <div id="pincodeMsg" style="font-size:13px; margin-top:5px;"></div>
          </div>
          <!-- QUANTITY -->
          <label>Quantity</label>
          <div class="qty-box">
            <button type="button" onclick="decreaseQty()">−</button>
            <input type="text" id="qty" name="quantity" value="<?php echo (int) $initial_qty; ?>" readonly>
            <button type="button" onclick="increaseQty()">+</button>
          </div>
          <!-- PAYMENT -->
          <h3>Payment Method</h3>
          <div class="payment">
            <input type="radio" id="cod" name="payment_option" checked>
            <label for="cod">COD</label>
            <input type="radio" id="upi" name="payment_option">
            <label for="upi">UPI</label>
          </div>
          <div id="upiSection" style="display: none; padding: 12px; background: #eff6ff; border-radius: 8px; border: 1px solid #bfdbfe; margin-top: 15px; font-size: 14px; color: #1e3a8a; font-weight: 500;">
            <i class="bi bi-info-circle-fill me-1"></i> You will be redirected to our secure UPI payment verification page after clicking Place Order.
          </div>
          <button type="submit" class="place-btn" id="placeOrderBtn" disabled>Place Order</button>
        </form>
      </div>
      <!-- RIGHT -->
      <div class="right">
        <div class="summary-box">
          <img src="<?php echo htmlspecialchars($image_path); ?>" class="product-img">
          <h3>Order Summary</h3>
          <div class="price">
            <span><?php echo htmlspecialchars($product['name']); ?> (<?php echo htmlspecialchars($weightLabel); ?>)</span>
            <span>₹<?php echo htmlspecialchars($unit_price); ?></span>
          </div>
          <div class="price" style="margin-bottom: 4px;">
            <span>Qty</span>
            <span id="qtyDisplay"><?php echo (int) $initial_qty; ?></span>
          </div>
          <div class="price subtotal" style="display: flex; justify-content: space-between; font-size: 14px; color: #475569; margin-top: 15px; margin-bottom: 4px;">
            <span>Subtotal</span>
            <span>₹<span id="subtotalVal"><?php echo htmlspecialchars($cartSubtotal); ?></span></span>
          </div>
          <div class="price discount-row" style="display: <?php echo $discount > 0 ? 'flex' : 'none'; ?>; justify-content: space-between; font-size: 14px; color: #16a34a; margin-bottom: 4px;" id="discountRow">
            <span>Discount</span>
            <span>-₹<span id="discountVal"><?php echo htmlspecialchars($discount); ?></span></span>
          </div>
          <hr>
          <div class="price total">
            <span>Total</span>
            <span id="total">₹<?php echo htmlspecialchars($finalTotal); ?></span>
          </div>
          <!-- Promo Code Section -->
          <div class="promo-section mt-3 pt-3 border-top" style="border-top: 1px solid #e2e8f0;">
            <label class="form-label fw-semibold small mb-1" style="font-size:12px; color:#475569;">Have a coupon code?</label>
            <div class="input-group input-group-sm">
              <input type="text" id="couponCodeInput" class="form-control" placeholder="Enter coupon (e.g. DIWALI10)" value="<?php echo htmlspecialchars($couponCode); ?>" <?php echo $couponCode ? 'disabled' : ''; ?> style="font-size: 13px;">
              <?php if ($couponCode) { ?>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeCoupon()">Remove</button>
              <?php } else { ?>
                <button type="button" class="btn btn-warning btn-sm fw-bold text-dark" onclick="applyCoupon()">Apply</button>
              <?php } ?>
            </div>
            <div id="couponMessage" class="small mt-1" style="font-weight: 500; font-size: 12px;">
              <?php if ($couponCode) { ?>
                <span class="text-success" id="couponStatusMsg">✓ Coupon "<?php echo $couponCode; ?>" applied</span>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
    let qty = <?php echo (int) $initial_qty; ?>;
    let price = <?php echo (float) $unit_price; ?>;
    const productId = <?php echo (int) $product['id']; ?>;
    const maxStock = <?php echo (int) $product['stock']; ?>;

    function increaseQty() {
      if (qty >= maxStock) {
        alert("Only " + maxStock + " item(s) available in stock.");
        return;
      }
      qty++;
      updateQty();
      syncCartQuantity(1);
    }

    function decreaseQty() {
      if (qty > 1) {
        qty--;
        updateQty();
        syncCartQuantity(-1);
      }
    }

    const activeCoupon = <?php echo isset($_SESSION['coupon']) ? json_encode($_SESSION['coupon']) : 'null'; ?>;

    function updateQty() {
      document.getElementById("qty").value = qty;
      document.getElementById("qtyDisplay").innerText = qty;

      const subtotal = qty * price;
      document.getElementById("subtotalVal").innerText = subtotal;

      let discount = 0.0;
      if (activeCoupon) {
        if (subtotal >= activeCoupon.min_order_amount) {
          if (activeCoupon.type === 'percentage') {
            discount = (subtotal * activeCoupon.discount) / 100.0;
          } else {
            discount = activeCoupon.discount;
          }
          if (discount > subtotal) {
            discount = subtotal;
          }
          document.getElementById("discountRow").style.display = "flex";
          document.getElementById("discountVal").innerText = discount.toFixed(2);
        } else {
          document.getElementById("discountRow").style.display = "none";
        }
      }

      const finalTotal = subtotal - discount;
      document.getElementById("total").innerText = "₹" + finalTotal.toFixed(2);

      const upiQR = document.getElementById("qrImg");
      if (upiQR && upi.checked) {
        upiQR.src = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=merchant@upi&pn=Laddoo&am=" + finalTotal.toFixed(2);
      }
    }

    // Keep the cart in sync with whatever quantity is chosen on this checkout page —
    // so if the person leaves without placing the order, the cart reflects their latest choice.
    function syncCartQuantity(change) {
      fetch("update-cart.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `product_id=${productId}&change=${change}`
      }).catch(() => {
        // Non-critical — the order itself still uses the quantity shown on this page
      });
    }

    const upi = document.getElementById("upi");
    const cod = document.getElementById("cod");
    const upiSection = document.getElementById("upiSection");

    upi.addEventListener("change", () => {
      if (upi.checked) {
        upiSection.style.display = "block";
        document.getElementById("finalPayment").value = "UPI";
      }
    });

    cod.addEventListener("change", () => {
      if (cod.checked) {
        upiSection.style.display = "none";
        document.getElementById("finalPayment").value = "COD";
      }
    });

    // ======================
    // LIVE PINCODE CHECK
    // ======================
    const pincodeInput = document.getElementById("pincodeInput");
    const pincodeMsg = document.getElementById("pincodeMsg");
    const placeOrderBtn = document.getElementById("placeOrderBtn");

    let pincodeDebounce = null;

    pincodeInput.addEventListener("input", function() {
      const pin = this.value.trim();

      placeOrderBtn.disabled = true;
      clearTimeout(pincodeDebounce);

      if (!/^\d{6}$/.test(pin)) {
        pincodeMsg.textContent = pin.length > 0 ? "Enter a valid 6-digit pincode" : "";
        pincodeMsg.style.color = "#b30000";
        return;
      }

      pincodeMsg.textContent = "Checking availability...";
      pincodeMsg.style.color = "#888";

      pincodeDebounce = setTimeout(() => {
        fetch("check_pincode.php", {
            method: "POST",
            headers: {
              "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "pincode=" + encodeURIComponent(pin) + "&json=1"
          })
          .then(res => res.json())
          .then(data => {
            if (data.status === "available") {
              pincodeMsg.textContent = data.message || "✓ Delivery available at this pincode";
              pincodeMsg.style.color = "#28a745";
              placeOrderBtn.disabled = false;

              // Autofill city and state
              if (data.city) document.getElementById("cityInput").value = data.city;
              if (data.state) document.getElementById("stateInput").value = data.state;
            } else {
              pincodeMsg.textContent = data.message || "✗ Sorry, we don't deliver here yet";
              pincodeMsg.style.color = "#b30000";
              placeOrderBtn.disabled = true;
            }
          })
          .catch(() => {
            pincodeMsg.textContent = "Could not verify pincode. Please try again.";
            pincodeMsg.style.color = "#b30000";
          });
      }, 400);
    });

    if (pincodeInput.value.trim() !== "") {
      pincodeInput.dispatchEvent(new Event("input"));
    }

    // ======================
    // COUPON CODE ACTIONS
    // ======================
    function applyCoupon() {
      const codeInput = document.getElementById("couponCodeInput");
      const msgEl = document.getElementById("couponMessage");
      const code = codeInput.value.trim();

      const subtotal = qty * price;

      if (code === "") {
        msgEl.innerHTML = "<span class='text-danger'>⚠️ Please enter a coupon code.</span>";
        return;
      }

      fetch("apply_coupon.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `code=${encodeURIComponent(code)}&subtotal=${subtotal}`
      })
      .then(res => res.json())
      .then(data => {
        if (data.status === "success") {
          window.location.reload();
        } else {
          msgEl.innerHTML = `<span class='text-danger'>❌ ${data.message}</span>`;
        }
      })
      .catch(err => {
        msgEl.innerHTML = "<span class='text-danger'>❌ Error applying coupon. Please try again.</span>";
      });
    }

    function removeCoupon() {
      fetch("apply_coupon.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "action=remove"
      })
      .then(res => res.json())
      .then(data => {
        if (data.status === "success") {
          window.location.reload();
        }
      });
    }
  </script>
</body>
</html>