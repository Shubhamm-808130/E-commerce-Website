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
    SELECT cart.id AS cart_id, cart.product_id, cart.quantity,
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
    $row['unit_price'] = (!empty($row['offer_price']) && $row['offer_price'] > 0) ? $row['offer_price'] : $row['price'];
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

// ==========================
// FETCH USER (prefill)
// ==========================
$userStmt = $conn->prepare("SELECT name, mobile, address FROM users WHERE id = ?");
$userStmt->bind_param("i", $user_id);
$userStmt->execute();
$user = $userStmt->get_result()->fetch_assoc();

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

    $pinStmt = $conn->prepare("SELECT id FROM delivery_pincodes WHERE pincode = ? LIMIT 1");
    $pinStmt->bind_param("s", $pincode);
    $pinStmt->execute();
    $pinAvailable = $pinStmt->get_result()->num_rows > 0;

    if (!$pinAvailable) {
      $errorMsg = "Sorry, we don't deliver to pincode {$pincode} yet.";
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
              "INSERT INTO orders (user_id, total_amount, payment_method, payment_status, order_status, address, mobile)
               VALUES (?, ?, ?, 'Pending', 'Pending', ?, ?)"
            );
            $insOrder->bind_param("idsss", $user_id, $orderTotal, $payment, $fullAddress, $mobile);
            $insOrder->execute();
            $order_id = $conn->insert_id;

            // 3) Insert one order_items row per cart item
            $insItem = $conn->prepare(
              "INSERT INTO order_items (order_id, product_id, price, quantity) VALUES (?, ?, ?, ?)"
            );
            foreach ($freshItems as $it) {
              $insItem->bind_param("iidi", $order_id, $it['product_id'], $it['unit_price'], $it['quantity']);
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

            $conn->commit();

            header("Location: order_success.php?order_id=" . $order_id);
            exit;
          } catch (Exception $e) {
            $conn->rollback();
            $errorMsg = "Could not place order: " . $e->getMessage();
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
      align-items: flex-start;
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
            <textarea name="final_address" rows="2" required><?php echo htmlspecialchars($_POST['final_address'] ?? $user['address'] ?? ''); ?></textarea>

            <div class="row-2">
              <div>
                <label>City</label>
                <input type="text" name="city" required value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>">
              </div>
              <div>
                <label>State</label>
                <input type="text" name="state" required value="<?php echo htmlspecialchars($_POST['state'] ?? ''); ?>">
              </div>
            </div>

            <label>Pincode</label>
            <input type="text" name="pincode" id="pincodeInput" required maxlength="6" pattern="\d{6}"
              placeholder="6-digit pincode" value="<?php echo htmlspecialchars($_POST['pincode'] ?? ''); ?>">
            <div id="pincodeMsg" style="font-size:13px; margin-top:5px;"></div>

          </div>

          <h3>Payment Method</h3>

          <div class="payment">
            <input type="radio" id="cod" name="payment_option" checked>
            <label for="cod">COD</label>

            <input type="radio" id="upi" name="payment_option">
            <label for="upi">UPI</label>
          </div>

          <div id="upiSection">
            <p><strong>Scan & Pay</strong></p>
            <img id="qrImg" width="180">
            <p>OR</p>
            <input type="text" id="upiInputDisplay" placeholder="Enter UPI ID">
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

          <div class="price total">
            <span>Total</span>
            <span>₹<?php echo htmlspecialchars($cartTotal); ?></span>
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
        document.getElementById("qrImg").src =
          "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=merchant@upi&pn=Laddoo&am=<?php echo (float) $cartTotal; ?>";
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
            body: "pincode=" + encodeURIComponent(pin)
          })
          .then(res => res.text())
          .then(result => {
            if (result.trim() === "available") {
              pincodeMsg.textContent = "✓ Delivery available at this pincode";
              pincodeMsg.style.color = "#28a745";
              placeOrderBtn.disabled = false;
            } else {
              pincodeMsg.textContent = "✗ Sorry, we don't deliver here yet";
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
  </script>

</body>

</html>