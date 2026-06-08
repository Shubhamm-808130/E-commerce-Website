<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laddoo Product Page</title>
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

  <!-- Header -->
  <?php include("includes/header.php"); ?>

  <!-- MAIN PRODUCT SECTION -->
  <main class="product-main">

    <!-- LEFT: IMAGE GALLERY -->
    <section class="product-images">
      <div class="main-image">
        <img id="product-image" src="uploads/Product img/Dates img/dates1.jpg" alt="Dates">
      </div>

      <div class="thumbnail-list">
        <img src="uploads/Product img/Dates img/dates1.jpg" onclick="changeImage(this)">
        <img src="uploads/Product img/Dates img/dates2.jpg" onclick="changeImage(this)">
        <img src="uploads/Product img/Dates img/dates3.jpg" onclick="changeImage(this)">
        <img src="uploads/Product img/Dates img/dates4.jpg" onclick="changeImage(this)">
      </div>
    </section>

    <!-- RIGHT: PRODUCT DETAILS -->
    <section class="product-info">
      <h1>Dates (Khajoor) - 1KG</h1>

      <p class="rating">⭐⭐⭐⭐⭐ 4.7 | 320 Ratings</p>

      <p class="price">
        ₹799
        <span class="old-price">₹999</span>
        <span class="discount">20% off</span>
      </p>

      <div class="offers">
        <h3>Available Offers</h3>
        <ul>
          <li>5% cashback on Laddoo Pay Card</li>
          <li>Flat ₹100 off on orders above ₹999</li>
        </ul>
      </div>

      <div class="quantity">
        <button onclick="selectQuantity(this)">250g</button>
        <button onclick="selectQuantity(this)">500g</button>
        <button class="active" onclick="selectQuantity(this)">1kg</button>
        <button onclick="selectQuantity(this)">2kg</button>
      </div>

      <form action="order_now.php" method="POST">
        <input type="hidden" name="product_name" value="Dates (Khajoor) - 1KG">
        <input type="hidden" name="price" value="799">
        <input type="hidden" name="quantity" value="1">

        <button type="submit" class="add-to-cart">Order Now</button>
      </form>
    </section>
  </main>

  <!-- DELIVERY DETAILS -->
  <section class="delivery-section">
    <h2>Delivery Details</h2>

    <div class="pincode-check">
      <input type="text" id="pincode" placeholder="Enter pincode">
      <button onclick="checkPincode()">Check</button>
    </div>

    <p id="delivery-result"></p>

    <p>Delivery by <strong>Tomorrow</strong> | Free Delivery</p>
  </section>

  <!-- PRODUCT SPECIFICATION -->
  <section class="product-spec">
    <h2>Product Specifications</h2>

    <ul>
      <li>Type: Premium Arabian Dates</li>
      <li>Available Weight: 250gm, 500gm, 1Kg & 2Kg</li>
    </ul>
  </section>

  <!-- CUSTOMER REVIEWS -->
  <section class="reviews">
    <h2>Customer Reviews</h2>

    <div class="review-item">
      <strong>Aman:</strong> ⭐⭐⭐⭐⭐ "Very soft and naturally sweet dates!"
    </div>

    <div class="review-item">
      <strong>Neha:</strong> ⭐⭐⭐⭐ "Fresh quality khajoor, worth buying."
    </div>
  </section>

  <!-- SIMILAR PRODUCTS -->
  <div class="similar-products">
    <h3>Similar Products</h3>

    <div class="product-list">

      <div class="product-card" onclick="openProduct('kajukatli_page.php')">
        <img src="Kaju katli img/kaju-katli-is-diamond-shape-indian-sweet-made-using-cashew-sugar-mava-served-plate-moody-surface-selective-focus_466689-4838.avif">
        <p>Kaju Katli 500g</p>
        <span>₹400</span>
      </div>

      <div class="product-card" onclick="openProduct('almond_page.php')">
        <img src="Almond img/fresh-almond-nut-500x500.webp">
        <p>Almonds 500gm</p>
        <span>₹350</span>
      </div>

      <div class="product-card" onclick="openProduct('drygrapes_page.php')">
        <img src="Dry grapes img/dry-grapes-coorg-dryfruits-kishmish-coorg.20240815000342.webp">
        <p>Dry Grapes 250g</p>
        <span>₹250</span>
      </div>

      <div class="product-card" onclick="openProduct('cashew_page.php')">
        <img src="uploads/Product img/Cashew nut img/cashew_1200x1200.webp">
        <p>Cashew Nut 500g</p>
        <span>₹650</span>
      </div>

    </div>
  </div>

  <!-- Footer -->
  <?php include("includes/footer.php"); ?>

  <script>
    // Change image
    function changeImage(element) {
      document.getElementById('product-image').src = element.src;
    }

    // Price mapping
    const priceData = {

      "250g": {
        price: 220,
        oldPrice: 260,
        discount: 15
      },

      "500g": {
        price: 420,
        oldPrice: 500,
        discount: 16
      },

      "1kg": {
        price: 799,
        oldPrice: 999,
        discount: 20
      },

      "2kg": {
        price: 1500,
        oldPrice: 1800,
        discount: 17
      }
    };

    // Quantity selection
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

    function openProduct(url) {
      window.location.href = url;
    }

    // PINCODE CHECK
    function checkPincode() {

      let pincode = document.getElementById("pincode").value;

      let result = document.getElementById("delivery-result");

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

            result.innerHTML = "✅ Delivery available";
            result.style.color = "green";

          } else {

            result.innerHTML = "❌ Not available";
            result.style.color = "red";
          }
        });
    }
  </script>

</body>

</html>