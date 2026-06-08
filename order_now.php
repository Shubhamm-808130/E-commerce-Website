<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
  die("Login required");
}

$user_id = $_SESSION['user_id'];

// ==========================
// GET PRODUCT ID
// ==========================
$product_id = isset($_GET['id']) ? $_GET['id'] : 1;

// ==========================
// FETCH PRODUCT
// ==========================
$product_query = $conn->query("SELECT * FROM products WHERE id='$product_id'");

if ($product_query->num_rows == 0) {
  die("Product not found");
}

$product = $product_query->fetch_assoc();

// ==========================
// FORM SUBMIT
// ==========================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  // SAFE POST VALUES
  $product_id = isset($_POST['product_id']) ? $_POST['product_id'] : 0;

  $product_name = isset($_POST['product_name']) ? $_POST['product_name'] : '';

  $price = isset($_POST['price']) ? $_POST['price'] : 0;

  $quantity = isset($_POST['quantity']) ? $_POST['quantity'] : 1;

  $address = isset($_POST['final_address']) ? $_POST['final_address'] : '';

  $payment = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'COD';

  $upi = isset($_POST['upi_id']) ? $_POST['upi_id'] : '';

  // TOTAL PRICE
  $total = $price * $quantity;

  // ==========================
  // CHECK STOCK
  // ==========================
  $stock_check = $conn->query("SELECT stock FROM products WHERE id='$product_id'");
  $stock_data = $stock_check->fetch_assoc();

  if ($stock_data['stock'] < $quantity) {
    die("Only " . $stock_data['stock'] . " items left in stock");
  }

  // ==========================
  // UPDATE STOCK
  // ==========================
  $conn->query("
    UPDATE products 
    SET stock = stock - $quantity 
    WHERE id='$product_id'
  ");

  // ==========================
  // INSERT ORDER
  // ==========================
  $insert = $conn->query("
    INSERT INTO orders
    (
      product_id,
      product_name,
      price,
      quantity,
      total_price,
      user_address,
      payment_method,
      upi_id,
      user_id
    )
    VALUES
    (
      '$product_id',
      '$product_name',
      '$price',
      '$quantity',
      '$total',
      '$address',
      '$payment',
      '$upi',
      '$user_id'
    )
  ");

  // ==========================
  // SUCCESS
  // ==========================
  if ($insert) {

    header("Location: order_success.php");
    exit;
  } else {

    echo "Database Error : " . $conn->error;
  }
}

// ==========================
// FETCH USER ADDRESS
// ==========================
$sql = "SELECT address FROM users WHERE id='$user_id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

$address = $user['address'];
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
      width: 950px;
      background: white;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }

    .left {
      width: 60%;
      padding: 30px;
    }

    .right {
      width: 40%;
      background: #fafafa;
      padding: 30px;
      border-left: 1px solid #eee;
    }

    .address-box {
      background: #fff3e9;
      padding: 15px;
      border-radius: 12px;
      margin-bottom: 20px;
    }

    .address-header {
      display: flex;
      justify-content: space-between;
      margin-bottom: 8px;
    }

    #savedAddress {
      font-size: 14px;
      line-height: 1.5;
    }

    .edit-btn {
      background: #ff7a18;
      color: white;
      border: none;
      padding: 5px 10px;
      border-radius: 6px;
      cursor: pointer;
    }

    textarea {
      width: 100%;
      margin-top: 10px;
      padding: 10px;
      border-radius: 8px;
      display: none;
      border: 1px solid #ccc;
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

        <form method="POST" id="orderForm">

          <!-- HIDDEN INPUTS -->
          <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

          <input type="hidden" name="product_name" value="<?php echo $product['name']; ?>">

          <input type="hidden" name="price" id="priceInput" value="<?php echo $product['price']; ?>">

          <input type="hidden" name="final_address" id="finalAddress">

          <input type="hidden" name="payment_method" id="finalPayment">

          <input type="hidden" name="upi_id" id="finalUpi">

          <!-- ADDRESS -->
          <div class="address-box">

            <div class="address-header">
              <strong>Delivery Address</strong>

              <button type="button" class="edit-btn" onclick="toggleEdit()">
                Change
              </button>
            </div>

            <p id="savedAddress">
              <?php echo $address; ?>
            </p>

            <textarea id="addressInput"><?php echo $address; ?></textarea>

          </div>

          <!-- QUANTITY -->
          <label>Quantity</label>

          <div class="qty-box">

            <button type="button" onclick="decreaseQty()">−</button>

            <input type="text" id="qty" name="quantity" value="1" readonly>

            <button type="button" onclick="increaseQty()">+</button>

          </div>

          <!-- PAYMENT -->
          <h3>Payment Method</h3>

          <div class="payment">

            <input type="radio" id="cod" checked>
            <label for="cod">COD</label>

            <input type="radio" id="upi">
            <label for="upi">UPI</label>

          </div>

          <!-- UPI -->
          <div id="upiSection">

            <p><strong>Scan & Pay</strong></p>

            <img id="qrImg" width="180">

            <p>OR</p>

            <input type="text"
              id="upiInput"
              placeholder="Enter UPI ID">

          </div>

          <!-- BUTTON -->
          <button type="button"
            class="place-btn"
            onclick="submitOrder()">

            Place Order

          </button>

        </form>

      </div>

      <!-- RIGHT -->
      <div class="right">

        <div class="summary-box">

          <?php
          $image_path = "admin/uploads/" . $product['image'];
          ?>

          <img src="<?php echo $image_path; ?>"
            class="product-img">

          <h3>Order Summary</h3>

          <div class="price">
            <span><?php echo $product['name']; ?></span>
            <span>₹<?php echo $product['price']; ?></span>
          </div>

          <div class="price">
            <span>Qty</span>
            <span id="qtyDisplay">1</span>
          </div>

          <hr>

          <div class="price total">
            <span>Total</span>
            <span id="total">
              ₹<?php echo $product['price']; ?>
            </span>
          </div>

        </div>

      </div>

    </div>

  </div>

  <script>
    let qty = 1;

    let price = <?php echo $product['price']; ?>;

    // ======================
    // QUANTITY
    // ======================
    function increaseQty() {

      qty++;

      updateQty();
    }

    function decreaseQty() {

      if (qty > 1) {

        qty--;

        updateQty();
      }
    }

    function updateQty() {

      document.getElementById("qty").value = qty;

      document.getElementById("qtyDisplay").innerText = qty;

      document.getElementById("total").innerText =
        "₹" + (qty * price);
    }

    // ======================
    // ADDRESS EDIT
    // ======================
    let editing = false;

    function toggleEdit() {

      editing = !editing;

      let input =
        document.getElementById("addressInput");

      let saved =
        document.getElementById("savedAddress");

      if (editing) {

        input.style.display = "block";

      } else {

        input.style.display = "none";

        saved.innerText = input.value;
      }
    }

    // ======================
    // PAYMENT
    // ======================
    const upi =
      document.getElementById("upi");

    const cod =
      document.getElementById("cod");

    const upiSection =
      document.getElementById("upiSection");

    upi.addEventListener("change", () => {

      if (upi.checked) {

        upiSection.style.display = "block";

        document.getElementById("qrImg").src =
          "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=merchant@upi&pn=Laddoo&am=" + (qty * price);
      }
    });

    cod.addEventListener("change", () => {

      if (cod.checked) {

        upiSection.style.display = "none";
      }
    });

    // ======================
    // FINAL SUBMIT
    // ======================
    function prepareOrder() {

      let address =
        document.getElementById("savedAddress").innerText;

      let payment =
        upi.checked ? "UPI" : "COD";

      let upiValue =
        document.getElementById("upiInput").value;

      document.getElementById("finalAddress").value =
        address;

      document.getElementById("finalPayment").value =
        payment;

      document.getElementById("finalUpi").value =
        upiValue;
    }

    function submitOrder() {

      prepareOrder();

      document.getElementById("orderForm").submit();
    }
  </script>

</body>

</html>