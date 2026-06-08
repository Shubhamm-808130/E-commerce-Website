<?php
session_start();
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

while ($row = $result->fetch_assoc()) {

  $final_price = !empty($row['offer_price']) &&
    $row['offer_price'] > 0
    ? $row['offer_price']
    : $row['price'];

  $cartData[] = [

    "product_id" => $row['product_id'],

    "name" => $row['name'],

    "price" => $final_price,

    "original_price" => $row['price'],

    "img" => "admin/uploads/" . $row['image'],

    "qty" => $row['quantity'],

    "stock" => $row['stock']
  ];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

  <title>Your Cart - Laddoo</title>

  <link rel="stylesheet"
    href="assets/css/cartstyle.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: #f8f8f8;
      padding: 20px;
    }

    h2 {
      margin-bottom: 20px;
      color: #222;
    }

    #cart-items.empty {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 300px;
      background: white;
      border-radius: 20px;
      font-size: 20px;
      color: gray;
    }

    .cart-item {
      background: white;
      border-radius: 20px;
      padding: 20px;
      margin-bottom: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      gap: 20px;
    }

    .item-left {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .item-left img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 15px;
      background: #f3f3f3;
    }

    .item-info {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .item-info strong {
      font-size: 20px;
      color: #222;
    }

    .price-box {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .offer-price {
      color: #ff6600;
      font-weight: 600;
      font-size: 18px;
    }

    .old-price {
      text-decoration: line-through;
      color: gray;
      font-size: 14px;
    }

    .stock {
      color: green;
      font-size: 14px;
    }

    .qty-box {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-top: 10px;
    }

    .qty-box button {
      width: 35px;
      height: 35px;
      border: none;
      border-radius: 10px;
      background: #ff6600;
      color: white;
      font-size: 18px;
      cursor: pointer;
    }

    .qty-box span {
      font-size: 18px;
      font-weight: bold;
      width: 30px;
      text-align: center;
    }

    .item-actions {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .buy-btn,
    .remove-btn {
      border: none;
      padding: 12px 18px;
      border-radius: 12px;
      cursor: pointer;
      font-weight: 600;
      color: white;
    }

    .buy-btn {
      background: #28a745;
    }

    .remove-btn {
      background: #dc3545;
    }

    #total-box {
      background: white;
      padding: 20px;
      border-radius: 20px;
      margin-top: 20px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    #total {
      font-size: 24px;
      font-weight: bold;
      color: #222;
      margin-bottom: 15px;
    }

    .main-btn {
      width: 100%;
      padding: 16px;
      border: none;
      border-radius: 14px;
      background: #ff6600;
      color: white;
      font-size: 18px;
      font-weight: bold;
      cursor: pointer;
    }

    .suggestions {
      margin-top: 40px;
    }

    .suggestions h3 {
      margin-bottom: 20px;
    }

    .suggestion-box {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 20px;
    }

    .suggestion-item {
      background: white;
      padding: 15px;
      border-radius: 18px;
      text-align: center;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .suggestion-item img {
      width: 100%;
      height: 160px;
      object-fit: cover;
      border-radius: 12px;
    }

    .suggestion-item p {
      margin-top: 10px;
    }

    @media(max-width:768px) {

      .cart-item {
        flex-direction: column;
        align-items: flex-start;
      }

      .item-left {
        flex-direction: column;
        align-items: flex-start;
      }

      .item-actions {
        width: 100%;
      }

      .buy-btn,
      .remove-btn {
        width: 100%;
      }
    }
  </style>

</head>

<body>

  <h2>Your Cart</h2>

  <div id="cart-items"></div>

  <div id="total-box">

    <h3 id="total"></h3>

    <button id="main-btn"
      class="main-btn">
    </button>

  </div>

  <!-- SUGGESTIONS -->
  <div class="suggestions">

    <h3>Suggested Products</h3>

    <div class="suggestion-box"
      id="suggestions">
    </div>

  </div>

  <script>
    // ==========================
    // CART DATA
    // ==========================
    let cart =
      <?php echo json_encode($cartData); ?>;

    // ==========================
    // LOAD CART
    // ==========================
    function loadCart() {

      let container =
        document.getElementById("cart-items");

      let totalBox =
        document.getElementById("total");

      let mainBtn =
        document.getElementById("main-btn");

      container.innerHTML = "";

      let total = 0;

      // EMPTY CART
      if (cart.length === 0) {

        container.classList.add("empty");

        container.innerHTML =
          "<p>🛒 Cart is Empty</p>";

        totalBox.innerText = "";

        mainBtn.innerText =
          "Continue Shopping";

        mainBtn.onclick = () => {

          window.location.href =
            "Myproject.php";
        };

        return;

      } else {

        container.classList.remove("empty");
      }

      // LOOP ITEMS
      cart.forEach((item) => {

        let qty = item.qty || 1;

        let subtotal =
          item.price * qty;

        total += subtotal;

        container.innerHTML += `

        <div class="cart-item">

          <div class="item-left">

            <img src="${item.img}">

            <div class="item-info">

              <strong>${item.name}</strong>

              <div class="price-box">

                <span class="offer-price">
                  ₹${item.price}
                </span>

                <span class="old-price">
                  ₹${item.original_price}
                </span>

              </div>

              <span class="stock">
                In Stock : ${item.stock}
              </span>

              <div class="qty-box">

                <button onclick="changeQty(${item.product_id}, -1)">
                  -
                </button>

                <span>${qty}</span>

                <button onclick="changeQty(${item.product_id}, 1)">
                  +
                </button>

              </div>

            </div>

          </div>

          <div class="item-actions">

            <button class="buy-btn"
              onclick="buySingle(${item.product_id})">

              Buy Now

            </button>

            <button class="remove-btn"
              onclick="removeItem(${item.product_id})">

              Remove

            </button>

          </div>

        </div>
        `;
      });

      // TOTAL
      totalBox.innerText =
        "Total : ₹" + total;

      // MAIN CHECKOUT BUTTON
      mainBtn.innerText =
        "Proceed To Checkout";

      mainBtn.onclick = () => {

        window.location.href =
          "order_now.php";
      };
    }

    // ==========================
    // UPDATE QUANTITY
    // ==========================
    function changeQty(product_id, change) {

      fetch("update-cart.php", {

          method: "POST",

          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },

          body: `product_id=${product_id}&change=${change}`
        })

        .then(() => location.reload());
    }

    // ==========================
    // REMOVE ITEM
    // ==========================
    function removeItem(product_id) {

      fetch("remove-cart-item.php", {

          method: "POST",

          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },

          body: `product_id=${product_id}`
        })

        .then(() => location.reload());
    }

    // ==========================
    // SINGLE PRODUCT BUY
    // ==========================
    function buySingle(product_id) {

      window.location.href =
        "order_now.php?id=" + product_id;
    }

    // ==========================
    // SUGGESTIONS
    // ==========================
    let products = [

      {
        name: "Kaju Katli",
        price: 500,
        img: "https://via.placeholder.com/150"
      },

      {
        name: "Laddoo",
        price: 300,
        img: "https://via.placeholder.com/150"
      },

      {
        name: "Badam",
        price: 700,
        img: "https://via.placeholder.com/150"
      }
    ];

    function loadSuggestions() {

      let box =
        document.getElementById("suggestions");

      box.innerHTML = "";

      products.forEach((p) => {

        box.innerHTML += `

        <div class="suggestion-item">

          <img src="${p.img}">

          <p>${p.name}</p>

          <p>₹${p.price}</p>

        </div>
        `;
      });
    }

    // ==========================
    // INIT
    // ==========================
    loadCart();

    loadSuggestions();
  </script>

</body>

</html>