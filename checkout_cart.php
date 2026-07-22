<?php
include_once __DIR__ . '/config/session.php';
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = (int) $_SESSION['user_id'];

// ==========================
// FETCH CART ITEMS (always fresh from DB — never trust hidden form fields)
// ==========================
function getCartItems($conn, $user_id)
{
  $stmt = $conn->prepare("
    SELECT cart.id AS cart_id, cart.product_id, cart.quantity, cart.weight_multiplier,
           products.name, products.price, products.offer_price, products.image, products.stock
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ? AND products.status = 1
  ");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $res = $stmt->get_result();

  $items = [];
  while ($row = $res->fetch_assoc()) {
    $base_price = (!empty($row['offer_price']) && $row['offer_price'] > 0) ? $row['offer_price'] : $row['price'];
    $row['unit_price'] = round($base_price * (float)$row['weight_multiplier'], 2);
    $items[] = $row;
  }
  return $items;
}

$cartItems = getCartItems($conn, $user_id);

if (empty($cartItems)) {
  header("Location: cart.php");
  exit;
}

$cartTotal = 0;
foreach ($cartItems as $it) {
  $cartTotal += $it['unit_price'] * $it['quantity'];
}

$cartSubtotal = $cartTotal;
$discount = 0.0;
$couponCode = '';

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
    $cartTotal = $cartSubtotal - $discount;
  } else {
    unset($_SESSION['coupon']);
  }
}

// ==========================
// FETCH USER (prefill)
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

$errorMsg = "";

// ==========================
// FORM SUBMIT
// ==========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $full_name = trim($_POST['full_name'] ?? $user['name'] ?? '');
  $mobile    = trim($_POST['mobile'] ?? $user['mobile'] ?? '');
  $address   = trim($_POST['final_address'] ?? '');
  $city      = trim($_POST['city'] ?? '');
  $state     = trim($_POST['state'] ?? '');
  $pincode   = trim($_POST['pincode'] ?? '');
  $payment   = ($_POST['payment_method'] ?? 'COD') === 'UPI' ? 'UPI' : 'COD';

  if ($full_name === '' || $mobile === '' || $address === '' || $city === '' || $state === '' || $pincode === '') {
    $errorMsg = "Please fill in all delivery details.";
  } elseif (!preg_match('/^\d{6}$/', $pincode)) {
    $errorMsg = "Please enter a valid 6-digit pincode.";
  } else {

    $stateStmt = $conn->prepare("SELECT id FROM allowed_states WHERE LOWER(TRIM(state_name)) = LOWER(TRIM(?)) AND status = 1 LIMIT 1");
    $stateStmt->bind_param("s", $state);
    $stateStmt->execute();
    $stateAvailable = $stateStmt->get_result()->num_rows > 0;

    if (!$stateAvailable) {
      $errorMsg = "Sorry, we don't deliver to the state ($state) of pincode {$pincode} yet.";
    } else {

      // Re-fetch cart fresh right before placing the order (prices/stock may have changed)
      $freshItems = getCartItems($conn, $user_id);

      if (empty($freshItems)) {
        $errorMsg = "Your cart is empty.";
      } else {

        $stockError = "";
        foreach ($freshItems as $it) {
          if ($it['quantity'] > $it['stock']) {
            $stockError = "Only " . $it['stock'] . " of \"" . $it['name'] . "\" left in stock.";
            break;
          }
        }

        if ($stockError !== "") {
          $errorMsg = $stockError;
        } else {

          $orderTotal = 0;
          foreach ($freshItems as $it) {
            $orderTotal += $it['unit_price'] * $it['quantity'];
          }

          $discount_amt = 0.00;
          $coupon_code = null;

          // Apply coupon discount if set
          if (isset($_SESSION['coupon'])) {
            $cp = $_SESSION['coupon'];
            if ($orderTotal >= (float)$cp['min_order_amount']) {
              $coupon_code = $cp['code'];
              if ($cp['type'] === 'percentage') {
                $discount_amt = ($orderTotal * (float)$cp['discount']) / 100.0;
              } else {
                $discount_amt = (float)$cp['discount'];
              }
              if ($discount_amt > $orderTotal) {
                $discount_amt = $orderTotal;
              }
              $orderTotal -= $discount_amt;
            } else {
              unset($_SESSION['coupon']);
            }
          }

          // If payment is UPI, intercept and redirect to payment page
          if ($payment === 'UPI') {
            $_SESSION['pending_order'] = [
              'type' => 'cart',
              'total_amount' => $orderTotal,
              'coupon_code' => $coupon_code,
              'discount_amount' => $discount_amt,
              'full_name' => $full_name,
              'mobile' => $mobile,
              'address' => $address,
              'city' => $city,
              'state' => $state,
              'pincode' => $pincode,
              'payment_method' => 'UPI',
              'items' => $freshItems
            ];
            header("Location: pay_upi.php");
            exit;
          }

          $conn->begin_transaction();

          try {
            // 1) Decrement stock for every item (atomic, only if enough stock)
            foreach ($freshItems as $it) {
              $upd = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
              $upd->bind_param("iii", $it['quantity'], $it['product_id'], $it['quantity']);
              $upd->execute();

              if ($upd->affected_rows === 0) {
                throw new Exception("Stock changed for \"" . $it['name'] . "\", please review your cart.");
              }
            }

            // 2) Insert ONE order for the whole cart
            $fullAddress = $address . ", " . $city . ", " . $state . " - " . $pincode;
            $insOrder = $conn->prepare(
              "INSERT INTO orders (user_id, total_amount, payment_method, payment_status, order_status, address, mobile, coupon_code, discount_amount)
               VALUES (?, ?, ?, 'Pending', 'Pending', ?, ?, ?, ?)"
            );
            $insOrder->bind_param("idssssd", $user_id, $orderTotal, $payment, $fullAddress, $mobile, $coupon_code, $discount_amt);
            $insOrder->execute();
            $order_id = $conn->insert_id;

            // 3) Insert one order_items row per cart item
            $insItem = $conn->prepare(
              "INSERT INTO order_items (order_id, product_id, price, quantity, weight_multiplier) VALUES (?, ?, ?, ?, ?)"
            );
            foreach ($freshItems as $it) {
              $insItem->bind_param("iidid", $order_id, $it['product_id'], $it['unit_price'], $it['quantity'], $it['weight_multiplier']);
              $insItem->execute();
            }

            // 4) Insert delivery address
            $insAddr = $conn->prepare(
              "INSERT INTO order_addresses (order_id, name, mobile, address, city, state, pincode)
               VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $insAddr->bind_param("issssss", $order_id, $full_name, $mobile, $address, $city, $state, $pincode);
            $insAddr->execute();

            // 5) Clear the cart — these items are now part of a real order
            $clearCart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
            $clearCart->bind_param("i", $user_id);
            $clearCart->execute();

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
      }
    }
  }

  // Refresh cart items shown on the page in case of an error
  $cartItems = getCartItems($conn, $user_id);
  $cartTotal = 0;
  foreach ($cartItems as $it) {
    $cartTotal += $it['unit_price'] * $it['quantity'];
  }
}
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

    button.place-btn:disabled {
      background: #ccc;
      cursor: not-allowed;
    }

    .summary-box {
      background: white;
      padding: 20px;
      border-radius: 15px;
    }

    .cart-line {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 12px;
      padding-bottom: 12px;
      border-bottom: 1px solid #eee;
    }

    .cart-line img {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 8px;
    }

    .cart-line .info {
      flex: 1;
      font-size: 14px;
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

    #upiInputDisplay {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-top: 10px;
      box-sizing: border-box;
    }

    @media (max-width: 768px) {
      .checkout {
        flex-direction: column !important;
      }
      .left, .right {
        width: 100% !important;
      }
      .right {
        border-left: none !important;
        border-top: 1px solid #eee !important;
      }
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="checkout">
      <!-- LEFT -->
      <div class="left">
        <h2>Checkout (<?php echo count($cartItems); ?> item<?php echo count($cartItems) > 1 ? 's' : ''; ?>)</h2>
        <?php if ($errorMsg) { ?>
          <div class="error-box"><?php echo htmlspecialchars($errorMsg); ?></div>
        <?php } ?>
        <form method="POST" id="orderForm">
          <input type="hidden" name="payment_method" id="finalPayment" value="COD">
          <div class="address-box">
            <strong>Delivery Details</strong>
            <label>Full Name</label>
            <input type="text" name="full_name" required
              value="<?php echo htmlspecialchars($_POST['full_name'] ?? $user['name'] ?? ''); ?>">
            <label>Mobile Number</label>
            <input type="text" name="mobile" required
              value="<?php echo htmlspecialchars($_POST['mobile'] ?? $user['mobile'] ?? ''); ?>">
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
             <input type="text" name="pincode" id="pincodeInput" required maxlength="6" pattern="\d{6}"
               placeholder="6-digit pincode" value="<?php echo htmlspecialchars($_POST['pincode'] ?? $prefill_pincode); ?>">
             <div id="pincodeMsg" style="font-size:13px; margin-top:5px;"></div>
          </div>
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
          <h3>Order Summary</h3>
          <?php foreach ($cartItems as $item) { ?>
            <div class="cart-line">
              <img src="Admin/uploads/<?php echo htmlspecialchars($item['image']); ?>">
              <div class="info">
                <?php echo htmlspecialchars($item['name']); ?> &times; <?php echo (int) $item['quantity']; ?>
              </div>
              <div>₹<?php echo htmlspecialchars($item['unit_price'] * $item['quantity']); ?></div>
            </div>
          <?php } ?>
          <div class="price subtotal" style="display: flex; justify-content: space-between; font-size: 14px; color: #475569; margin-top: 15px; margin-bottom: 4px;">
            <span>Subtotal</span>
            <span>₹<?php echo htmlspecialchars($cartSubtotal); ?></span>
          </div>
          <?php if ($discount > 0) { ?>
            <div class="price discount-row" style="display: flex; justify-content: space-between; font-size: 14px; color: #16a34a; margin-bottom: 4px;">
              <span>Discount</span>
              <span>-₹<?php echo htmlspecialchars($discount); ?></span>
            </div>
          <?php } ?>
          <div class="price total">
            <span>Total</span>
            <span>₹<?php echo htmlspecialchars($cartTotal); ?></span>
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
                <span class="text-success">✓ Coupon "<?php echo $couponCode; ?>" applied (Discount: ₹<?php echo number_format($discount, 2); ?>)</span>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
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

      const subtotal = <?php echo (float)$cartSubtotal; ?>;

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