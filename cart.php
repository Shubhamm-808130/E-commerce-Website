<?php
include_once __DIR__ . '/config/session.php';
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// ==========================
// FETCH CART PRODUCTS
// ==========================
$query = "
SELECT
cart.*,
products.name,
products.price,
products.offer_price,
products.image,
products.stock
FROM cart
JOIN products
ON cart.product_id = products.id
WHERE cart.user_id = '$user_id'
";

$result = $conn->query($query);

$cartData = [];
$cart_product_ids = [];

$weightLabels = ['0.25' => '250g', '0.5' => '500g', '1' => '1kg', '2' => '2kg'];
while ($row = $result->fetch_assoc()) {
  $base_price = !empty($row['offer_price']) && $row['offer_price'] > 0
    ? $row['offer_price']
    : $row['price'];

  $multiplier = (float)$row['weight_multiplier'];
  $final_price = round($base_price * $multiplier, 2);
  $original_price = round($row['price'] * $multiplier, 2);

  $weightKey = (string)$multiplier;
  // normalize multiplier key
  if ($multiplier == 1.0) $weightKey = '1';
  if ($multiplier == 2.0) $weightKey = '2';
  $weightLabel = $weightLabels[$weightKey] ?? ($multiplier * 1000 . "g");

  $cartData[] = [
    "product_id" => $row['product_id'],
    "name" => $row['name'],
    "price" => $final_price,
    "original_price" => $original_price,
    "img" => "Admin/uploads/" . $row['image'],
    "qty" => $row['quantity'],
    "stock" => $row['stock'],
    "weight_multiplier" => $multiplier,
    "weight_label" => $weightLabel
  ];
  $cart_product_ids[] = intval($row['product_id']);
}

// ==========================
// FETCH SUGGESTED PRODUCTS (FAST STATIC QUERY)
// ==========================
$sugData = [];
$not_in_ids = [84, 85, 86, 88, 98, 120];
if (!empty($cart_product_ids)) {
  $not_in_ids = array_merge($not_in_ids, $cart_product_ids);
}
$not_in_clause = "AND id NOT IN (" . implode(',', $not_in_ids) . ")";
$sug_query = "SELECT * FROM products WHERE status = 1 $not_in_clause LIMIT 4";
$sug_result = $conn->query($sug_query);
if ($sug_result) {
  while ($row = $sug_result->fetch_assoc()) {
    $sugData[] = [
      "product_id" => $row['id'],
      "name" => $row['name'],
      "price" => !empty($row['offer_price']) && $row['offer_price'] > 0 ? $row['offer_price'] : $row['price'],
      "image" => "Admin/uploads/" . $row['image']
    ];
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart — Laddoo</title>
  <!-- Load Inter font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Load footer styles explicitly -->
  <link rel="stylesheet" href="assets/css/footer.css?v=<?php echo time(); ?>">
  <!-- Load unique cart styles -->
  <link rel="stylesheet" href="assets/css/cartstyle.css?v=<?php echo time(); ?>">
</head>
<body class="cart-page-body">
  <?php include("includes/header.php"); ?>
  <div class="cart-header">
    <h2>Your Cart</h2>
  </div>
  <div class="cart-page-grid">
    <!-- Cart Items Container -->
    <div id="cart-items-list-container"></div>
    <!-- Summary Details Card -->
    <div id="summary-card-box" class="summary-card-box"></div>
  </div>
  <!-- SUGGESTIONS -->
  <div class="cart-suggestions-section">
    <h3 id="suggestions-header">Suggested Products</h3>
    <div class="suggestions-grid" id="cart-page-suggestions"></div>
  </div>
  <?php include("includes/footer.php"); ?>
  <script>
    // ==========================
    // DATA DATA
    // ==========================
    let cart = <?php echo json_encode($cartData); ?>;
    let suggestionsData = <?php echo json_encode($sugData); ?>;

    // ==========================
    // RENDER CART DATA
    // ==========================
    function loadCart() {
      let container = document.getElementById("cart-items-list-container");
      let summaryBox = document.getElementById("summary-card-box");

      if (!container || !summaryBox) return;

      container.innerHTML = "";
      let total = 0;

      // EMPTY CART STATE
      if (cart.length === 0) {
        container.classList.add("empty");
        container.innerHTML = `
          <span class="empty-icon">🛍️</span>
          <p>Your shopping cart is empty!</p>
          <button class="checkout-action-btn" onclick="window.location.href='Myproject.php'" style="max-width:250px;margin-top:10px;">
            Continue Shopping
          </button>
        `;
        summaryBox.style.display = "none";
        return;
      } else {
        container.classList.remove("empty");
        summaryBox.style.display = "block";
      }

      // LOOP CART ITEMS
      cart.forEach((item) => {
        let qty = item.qty || 1;
        let subtotal = item.price * qty;
        total += subtotal;

        container.innerHTML += `
          <div class="cart-item-card">
            <div class="item-card-left">
              <img src="${item.img}" alt="${item.name}">
              <div class="item-card-info">
                <strong>${item.name} <span class="text-muted" style="font-size:13px; font-weight:normal;">(${item.weight_label})</span></strong>
                <div class="price-display-box">
                  <span class="cart-offer-price">₹${item.price}</span>
                  ${item.original_price > item.price ? `<span class="cart-old-price">₹${item.original_price}</span>` : ''}
                </div>
                <span class="stock-status">In Stock: ${item.stock}</span>
                <div class="qty-control-box">
                  <button onclick="changeQty(${item.product_id}, ${item.weight_multiplier}, -1)">-</button>
                  <span>${qty}</span>
                  <button onclick="changeQty(${item.product_id}, ${item.weight_multiplier}, 1)">+</button>
                </div>
              </div>
            </div>
            <div class="item-card-actions">
              <button class="item-buy-btn" onclick="buySingle(${item.product_id}, ${item.weight_multiplier})">Buy Now</button>
              <button class="item-remove-btn" onclick="removeItem(${item.product_id}, ${item.weight_multiplier})">Remove</button>
            </div>
          </div>
        `;
      });

      // SUMMARY DETAILS
      summaryBox.innerHTML = `
        <h4>Order Summary</h4>
        <div class="summary-detail-row">
          <span>Subtotal</span>
          <span>₹${total}</span>
        </div>
        <div class="summary-detail-row">
          <span>Delivery Charge</span>
          <span style="color:#2ecc71; font-weight:600;">FREE</span>
        </div>
        <div class="summary-detail-row grand-total-row">
          <span>Total Amount</span>
          <span class="total-amount-val">₹${total}</span>
        </div>
        <button class="checkout-action-btn" onclick="proceedToCheckout()">
          Proceed To Checkout ➔
        </button>
      `;
    }

    // ==========================
    // API OPERATIONS
    // ==========================
    function changeQty(product_id, weightMultiplier, change) {
      fetch("update-cart.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `product_id=${product_id}&weight_multiplier=${weightMultiplier}&change=${change}`
      })
      .then(() => location.reload());
    }

    // ==========================
    // REMOVE ITEM
    // ==========================
    function removeItem(product_id, weightMultiplier) {
      fetch("remove-cart-item.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `product_id=${product_id}&weight_multiplier=${weightMultiplier}`
      })
      .then(() => location.reload());
    }

    function buySingle(product_id, weightMultiplier) {
      window.location.href = `order_now.php?id=${product_id}&weight=${weightMultiplier}`;
    }

    function proceedToCheckout() {
      window.location.href = "checkout_cart.php";
    }

    function addToCart(product_id) {
      fetch("add-to-cart.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "product_id=" + product_id
      })
      .then(() => location.reload());
    }

    // ==========================
    // RENDER SUGGESTED PRODUCTS
    // ==========================
    function loadSuggestions() {
      let box = document.getElementById("cart-page-suggestions");
      if (!box) return;
      box.innerHTML = "";

      if (suggestionsData.length === 0) {
        document.querySelector(".cart-suggestions-section").style.display = "none";
        return;
      }

      suggestionsData.forEach((p) => {
        box.innerHTML += `
          <div class="sug-product-item">
            <img src="${p.image}" alt="${p.name}">
            <p class="sug-title">${p.name}</p>
            <p class="sug-price-val">₹${p.price}</p>
            <button class="sug-add-to-cart-btn" onclick="addToCart(${p.product_id})">
              <span>🛒</span> Add to Cart
            </button>
          </div>
        `;
      });
    }

    // ==========================
    // LAZY LOAD AI RECOMMENDATIONS
    // ==========================
    function loadAISuggestions() {
      if (cart.length === 0) return;

      fetch("ai_cart_suggest.php")
        .then(res => res.json())
        .then(data => {
          if (data.corrected && data.products.length > 0) {
            suggestionsData = data.products;
            const header = document.getElementById("suggestions-header");
            if (header) {
              header.innerHTML = "🎁 AI Recommended Pairs";
            }
            loadSuggestions();
          }
        })
        .catch(() => {});
    }

    // ==========================
    // CONSTRUCTOR RUN
    // ==========================
    loadCart();
    loadSuggestions();
    loadAISuggestions();
  </script>
</body>
</html>