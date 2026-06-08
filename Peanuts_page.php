<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peanuts Product Page</title>

  <link rel="stylesheet" href="assets/css/footer.css">

  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      margin: 0;
      padding: 0;
    }

    /* PRODUCT MAIN */
    .product-main {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      align-items: flex-start;
      background: #fff;
      margin: 20px;
      padding: 20px;
      border-radius: 8px;
    }

    /* IMAGES */
    .product-images {
      flex: 1 1 350px;
      display: flex;
      flex-direction: column;
      align-items: center;
      max-width: 600px;
    }

    .main-image img {
      width: 300px;
      height: 300px;
      object-fit: cover;
      border-radius: 8px;
    }

    .thumbnail-list {
      display: flex;
      gap: 10px;
      margin-top: 10px;
    }

    .thumbnail-list img {
      width: 70px;
      height: 70px;
      object-fit: cover;
      cursor: pointer;
    }

    /* PRODUCT INFO */
    .product-info {
      flex: 1 1 300px;
    }

    .price {
      font-size: 22px;
      font-weight: bold;
      color: green;
    }

    .old-price {
      text-decoration: line-through;
      color: #888;
    }

    .discount {
      color: red;
      margin-left: 5px;
    }

    /* BUTTONS */
    .quantity button {
      margin-right: 10px;
      padding: 5px 15px;
    }

    .quantity .active {
      background: orange;
      color: #fff;
    }

    .add-to-cart {
      background: orange;
      color: white;
      padding: 10px;
      border: none;
      margin-top: 10px;
      cursor: pointer;
    }

    /* SECTIONS */
    section {
      background: #fff;
      margin: 20px;
      padding: 20px;
      border-radius: 8px;
    }

    /* SIMILAR PRODUCTS */
    .similar-products {
      margin-top: 30px;
    }

    .product-list {
      display: flex;
      gap: 80px;
      flex-wrap: wrap;
    }

    .product-card {
      width: 180px;
      border: 1px solid #ddd;
      padding: 10px;
      border-radius: 8px;
      text-align: center;
      cursor: pointer;
      transition: box-shadow 0.3s ease;
    }

    .product-card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
    }

    .product-card:hover {
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }
  </style>
</head>

<body>

  <!-- HEADER -->
  <?php include("includes/header.php"); ?>

  <!-- MAIN PRODUCT -->
  <main class="product-main">

    <!-- LEFT SIDE IMAGES -->
    <section class="product-images">

      <div class="main-image">
        <img id="product-image"
          src="uploads/Product img/Peanuts img/peanuts1.jpg"
          alt="Peanuts">
      </div>

      <div class="thumbnail-list">

        <img src="uploads/Product img/Peanuts img/peanuts1.jpg"
          onclick="changeImage(this)">

        <img src="uploads/Product img/Peanuts img/peanuts2.jpg"
          onclick="changeImage(this)">

        <img src="uploads/Product img/Peanuts img/peanuts3.jpg"
          onclick="changeImage(this)">

        <img src="uploads/Product img/Peanuts img/peanuts4.jpg"
          onclick="changeImage(this)">

      </div>

    </section>

    <!-- RIGHT SIDE PRODUCT INFO -->
    <section class="product-info">

      <h1>Peanuts - 1KG</h1>

      <p class="rating">
        ⭐⭐⭐⭐ 4.4 | 250 Ratings
      </p>

      <p class="price">
        ₹299
        <span class="old-price">₹399</span>
        <span class="discount">25% off</span>
      </p>

      <!-- OFFERS -->
      <div class="offers">

        <h3>Available Offers</h3>

        <ul>
          <li>5% cashback on Laddoo Pay Card</li>
          <li>Flat ₹50 off on orders above ₹499</li>
          <li>Free Delivery on prepaid orders</li>
        </ul>

      </div>

      <!-- QUANTITY -->
      <div class="quantity">

        <button onclick="selectQuantity(this)">
          250g
        </button>

        <button onclick="selectQuantity(this)">
          500g
        </button>

        <button class="active" onclick="selectQuantity(this)">
          1kg
        </button>

        <button onclick="selectQuantity(this)">
          2kg
        </button>

      </div>

      <!-- ORDER BUTTON -->
      <form action="order_now.php" method="POST">

        <input type="hidden"
          name="product_name"
          value="Peanuts - 1KG">

        <input type="hidden"
          name="price"
          value="299">

        <input type="hidden"
          name="quantity"
          value="1">

        <button type="submit" class="add-to-cart">
          Order Now
        </button>

      </form>

    </section>

  </main>

  <!-- DELIVERY -->
  <section class="delivery-section">

    <h2>Delivery Details</h2>

    <div class="pincode-check">

      <input type="text"
        id="pincode"
        placeholder="Enter pincode">

      <button onclick="checkPincode()">
        Check
      </button>

    </div>

    <p id="delivery-result"></p>

    <p>
      Delivery by <strong>Tomorrow</strong> |
      Free Delivery
    </p>

  </section>

  <!-- PRODUCT SPECIFICATION -->
  <section class="product-spec">

    <h2>Product Specifications</h2>

    <ul>
      <li>Type: Premium Raw Peanuts</li>
      <li>Fresh & Crunchy Quality</li>
      <li>Available Weight: 250gm, 500gm, 1Kg & 2Kg</li>
    </ul>

  </section>

  <!-- CUSTOMER REVIEWS -->
  <section class="reviews">

    <h2>Customer Reviews</h2>

    <div class="review-item">
      <strong>Ramesh:</strong>
      ⭐⭐⭐⭐⭐ "Very crunchy and fresh peanuts."
    </div>

    <div class="review-item">
      <strong>Pooja:</strong>
      ⭐⭐⭐⭐ "Best quality at affordable price."
    </div>

  </section>

  <!-- SIMILAR PRODUCTS -->
  <div class="similar-products">

    <h3>Similar Products</h3>

    <div class="product-list">

      <div class="product-card"
        onclick="openProduct('kishmis_page.php')">

        <img src="uploads/Product img/Kishmis img/kishmis1.jpg">

        <p>Kishmis 500g</p>

        <span>₹350</span>

      </div>

      <div class="product-card"
        onclick="openProduct('cashew_page.php')">

        <img src="uploads/Product img/Cashew nut img/cashew_1200x1200.webp">

        <p>Cashew Nut 500g</p>

        <span>₹650</span>

      </div>

      <div class="product-card"
        onclick="openProduct('almond_page.php')">

        <img src="Almond img/fresh-almond-nut-500x500.webp">

        <p>Almond 500g</p>

        <span>₹350</span>

      </div>

      <div class="product-card"
        onclick="openProduct('anjeer_page.php')">

        <img src="uploads/Product img/Anjeer img/anjeer1.jpg">

        <p>Anjeer 500g</p>

        <span>₹620</span>

      </div>

    </div>

  </div>

  <!-- FOOTER -->
  <?php include("includes/footer.php"); ?>

  <script>
    // CHANGE IMAGE
    function changeImage(element) {

      document.getElementById('product-image').src = element.src;

    }

    // PRICE DATA
    const priceData = {

      "250g": {
        price: 80,
        oldPrice: 120,
        discount: 33
      },

      "500g": {
        price: 150,
        oldPrice: 220,
        discount: 31
      },

      "1kg": {
        price: 299,
        oldPrice: 399,
        discount: 25
      },

      "2kg": {
        price: 550,
        oldPrice: 700,
        discount: 21
      }

    };

    // SELECT QUANTITY
    function selectQuantity(button) {

      document.querySelectorAll('.quantity button')
        .forEach(btn => btn.classList.remove('active'));

      button.classList.add('active');

      let weight = button.innerText.trim();

      if (priceData[weight]) {

        document.querySelector('.price').innerHTML =
          `₹${priceData[weight].price}
                    <span class="old-price">₹${priceData[weight].oldPrice}</span>
                    <span class="discount">${priceData[weight].discount}% off</span>`;
      }

    }

    // OPEN PRODUCT
    function openProduct(url) {

      window.location.href = url;

    }

    // PINCODE CHECK
    function checkPincode() {

      let pincode =
        document.getElementById("pincode").value;

      let result =
        document.getElementById("delivery-result");

      fetch("check_pincode.php", {

          method: "POST",

          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },

          body: "pincode=" + pincode
        })

        .then(res => res.text())

        .then(data => {

          if (data === "available") {

            result.innerHTML =
              "✅ Delivery available";

            result.style.color = "green";

          } else {

            result.innerHTML =
              "❌ Not available";

            result.style.color = "red";
          }

        });

    }
  </script>

</body>

</html>