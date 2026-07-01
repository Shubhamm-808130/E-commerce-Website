<?php include("includes/header.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Explore Dry Fruits</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/footer.css">

  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }

    /* HERO SECTION */
    .hero {
      height: 300px;
      background: linear-gradient(135deg, #ff9a00, #ffcc70);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      text-align: center;
      animation: fadeIn 1s ease-in-out;
    }

    .hero h1 {
      font-size: 42px;
      font-weight: bold;
    }

    /* PRODUCT GRID */
    .container-box {
      padding: 40px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
    }

    /* CARD */
    .card-box {
      background: #fff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      transition: all 0.4s ease;
      position: relative;
      cursor: pointer;
    }

    /* HOVER EFFECT */
    .card-box:hover {
      transform: translateY(-10px) scale(1.03);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    /* IMAGE */
    .card-box img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      transition: transform 0.4s ease;
    }

    /* IMAGE ZOOM */
    .card-box:hover img {
      transform: scale(1.08);
    }

    /* CONTENT */
    .card-content {
      padding: 15px;
      text-align: center;
    }

    .card-content h5 {
      font-weight: bold;
    }

    /* PRICE */
    .price {
      color: green;
      font-weight: bold;
      transition: 0.3s;
    }

    .card-box:hover .price {
      color: #ff6f00;
    }

    /* BUTTONS (FIXED - ALWAYS VISIBLE) */
    .btn-group {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-top: 10px;
    }

    /* BUY BUTTON (RECTANGLE) */
    .buy-btn {
      background: #ff6f00;
      color: #fff;
      border: none;
      padding: 6px 12px;
      border-radius: 6px;
      /* FIXED SHAPE */
      transition: 0.3s;
    }

    /* BUY HOVER */
    .buy-btn:hover {
      background: #e65100;
      transform: scale(1.05);
    }

    /* CART BUTTON (RECTANGLE) */
    .cart-btn {
      background: #000;
      color: #fff;
      border: none;
      padding: 6px 10px;
      border-radius: 6px;
      /* FIXED SHAPE */
      transition: 0.3s;
    }

    .cart-btn:hover {
      background: #333;
      transform: scale(1.1);
    }

    /* FADE ANIMATION */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* CARD LOAD */
    .card-box {
      animation: fadeIn 0.8s ease forwards;
    }
  </style>
</head>

<body>

  <!-- HERO -->
  <div class="hero">
    <div>
      <h1>Explore Premium Dry Fruits</h1>
      <p>Healthy • Fresh • Organic</p>
    </div>
  </div>

  <!-- PRODUCTS -->
  <div class="container-box">

    <!-- PRODUCT -->
    <div class="card-box">
      <img src="uploads/Product img/Cashew nut img/cashew-nut-1721908585_cae793e1e7af853da439.webp">
      <div class="card-content">
        <h5>Cashew 500gm</h5>
        <p class="price">₹600</p>
        <div class="btn-group">
          <a href="cashew_page.php"><button class="buy-btn">Buy</button></a>
          <button class="cart-btn" data-name="Cashew" data-price="600">🛒</button>
        </div>
      </div>
    </div>

    <!-- PRODUCT -->
    <div class="card-box">
      <img src="uploads/Product img/Almond img/fresh-almond-nut-500x500.webp">
      <div class="card-content">
        <h5>Almond 500gm</h5>
        <p class="price">₹325</p>
        <div class="btn-group">
          <a href="almond_page.php"><button class="buy-btn">Buy</button></a>
          <button class="cart-btn" data-name="Almond" data-price="325">🛒</button>
        </div>
      </div>
    </div>

    <!-- EXTRA PRODUCTS -->
    <div class="card-box">
      <img src="uploads/Product img/Dates/dates-Fruit-Bowl-516816730-770x533-1_jpg.avif">
      <div class="card-content">
        <h5>Dates (Khajoor)</h5>
        <p class="price">₹250</p>
        <div class="btn-group">
          <a href="dates_page.php"><button class="buy-btn">Buy</button></a>
          <button class="cart-btn" data-name="Dates" data-price="250">🛒</button>
        </div>
      </div>
    </div>

    <div class="card-box">
      <img src="uploads/Product img/Mixed Dryfruits/pngtree-mixed-nuts-on-a-wooden-bowl-plate-png-image_10615263.png">
      <div class="card-content">
        <h5>Mixed Dry Fruits</h5>
        <p class="price">₹799</p>
        <div class="btn-group">
          <a href="MixedDryFruits_page.php"><button class="buy-btn">Buy</button></a>
          <button class="cart-btn" data-name="Mixed Dry Fruits" data-price="799">🛒</button>
        </div>
      </div>
    </div>

    <div class="card-box">
      <img src="uploads\Product img\Dry grapes img\dry-grapes-coorg-dryfruits-kishmish-coorg.20240815000342.webp">
      <div class="card-content">
        <h5>Dry Grapes(Kishmish)</h5>
        <p class="price">₹200</p>
        <div class="btn-group">
          <a href="drygrapes_page.php"><button class="buy-btn">Buy</button></a>
          <button class="cart-btn" data-name="Dry Grapes" data-price="200">🛒</button>
        </div>
      </div>
    </div>

    <!-- NEW PRODUCTS START -->

    <div class="card-box">
      <img src="uploads/Product img/Pista img/Pista.jpg">
      <div class="card-content">
        <h5>Pista Premium</h5>
        <p class="price">₹420</p>
        <div class="btn-group">
          <a href="pista_page.php"><button class="buy-btn">Buy</button></a>
          <button class="cart-btn" data-name="Pista Premium" data-price="420">🛒</button>
        </div>
      </div>
    </div>

    <div class="card-box">
      <img src="uploads/Product img/Walnut img/Walnut-lead-1.jpg">
      <div class="card-content">
        <h5>Walnut (Akhrot)</h5>
        <p class="price">₹950</p>
        <div class="btn-group">
          <a href="walnut_page.php"><button class="buy-btn">Buy</button></a>
          <button class="cart-btn" data-name="Walnut" data-price="950">🛒</button>
        </div>
      </div>
    </div>

    <div class="card-box">
      <img src="uploads/Product img/Anjeer/AnjeerDried.webp">
      <div class="card-content">
        <h5>Anjeer (Dry Fig)</h5>
        <p class="price">₹780</p>
        <div class="btn-group">
          <a href="anjeer_page.php"><button class="buy-btn">Buy</button></a>
          <button class="cart-btn" data-name="Anjeer" data-price="780">🛒</button>
        </div>
      </div>
    </div>

    <div class="card-box">
      <img src="uploads/Product img/Peanuts/fresh-peanuts-on-wooden-table.jpg">
      <div class="card-content">
        <h5>Peanuts Premium</h5>
        <p class="price">₹180</p>
        <div class="btn-group">
          <a href="peanuts_page.php"><button class="buy-btn">Buy</button></a>
          <button class="cart-btn" data-name="Peanuts" data-price="180">🛒</button>
        </div>
      </div>
    </div>
  </div>


  <script>
    document.querySelectorAll(".cart-btn").forEach(btn => {
      btn.addEventListener("click", () => {

        let cart = JSON.parse(localStorage.getItem("cart")) || [];

        let item = {
          name: btn.dataset.name,
          price: Number(btn.dataset.price),
          qty: 1
        };

        let exist = cart.find(p => p.name === item.name);

        if (exist) {
          exist.qty++;
        } else {
          cart.push(item);
        }

        localStorage.setItem("cart", JSON.stringify(cart));

        // ✅ LIVE UPDATE TRIGGER
        if (typeof updateCartCount === "function") {
          updateCartCount();
        }

        // ✅ STORAGE EVENT (for header sync)
        window.dispatchEvent(new Event("storage"));

      });
    });
  </script>

  <?php include("includes/footer.php"); ?>

</body>

</html>