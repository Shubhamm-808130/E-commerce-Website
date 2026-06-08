<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Diwali Special - Laddoo</title>
  <link rel="stylesheet" href="assets/css/footer.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: #0f0f0f;
      color: #fff;
    }

    /* ===== HERO ===== */
    .hero {
      background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
        url('C:\xampp\htdocs\Laddoo\pngtree-diwali-festival-diya-lamps-with-warm-bokeh-lights-image_19763674.webp') no-repeat center center;

      background-size: cover;
      background-position: center;
      text-align: center;
      padding: 100px 20px;
      color: #fff;
    }

    .hero h1 {
      font-size: 3rem;
      color: #ffcc33;
      text-shadow: 0 0 10px gold, 0 0 20px orange;
    }

    .lights {
      display: flex;
      justify-content: space-between;
      align-items: center;
      text-align: center;
      font-size: 1.5rem;
      color: gold;
      width: 100%;
      padding: 10px 20px;
      animation: blink 1s infinite alternate;
    }

    .lights span {
      animation: blink 1s infinite alternate;
    }

    @keyframes blink {
      from {
        opacity: 0.4;
      }

      to {
        opacity: 1;
      }
    }

    /* ===== GRID ===== */
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      padding: 40px;
      align-items: stretch;
    }

    /* ===== CARD ===== */
    .product-card {
      background: #1c1c1c;
      border-radius: 10px;
      overflow: hidden;

      display: flex;
      flex-direction: column;
      height: 100%;

      box-shadow: 0 0 15px rgba(255, 204, 51, 0.3);
      transition: 0.3s;
    }

    .product-card:hover {
      transform: scale(1.05);
      box-shadow: 0 0 25px rgba(255, 204, 51, 0.7);
    }

    .product-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    /* ===== CONTENT WRAPPER ===== */
    .card-content {
      display: flex;
      flex-direction: column;
      padding: 10px;
      height: 100%;
    }

    .card-content h3 {
      color: #ffcc33;
      margin: 10px 0;
    }

    .card-content p {
      font-size: 0.9rem;
      margin-bottom: 10px;
      flex-grow: 1;
    }

    .price {
      color: #ff9933;
      font-weight: bold;
      margin-bottom: 10px;
    }

    /* ===== BUTTON FIX ===== */
    .card-content button {
      margin-top: auto;
      background: #ffcc33;
      border: none;
      padding: 10px;
      width: 100%;
      font-weight: bold;
      cursor: pointer;
    }

    .card-content button:hover {
      background: #ff9900;
    }
  </style>
</head>

<body>

  <?php include("includes/header.php"); ?>

  <!-- HERO -->
  <div class="hero">
    <h1>✨🪔 Diwali Special 🪔✨</h1>
    <p>Celebrate the Festival of Lights with Premium Sweets & Hampers</p>
  </div>

  <div class="lights">
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
  </div>

  <!-- PRODUCTS -->
  <div class="product-grid">

    <!-- CARD 1 -->
    <div class="product-card">
      <img src="images/diwali1.jpg">
      <div class="card-content">
        <h3>Royal Diwali Hamper</h3>
        <p>Luxury sweets with dry fruits & gift box.</p>
        <div class="price">₹999</div>
        <button>Add to Cart</button>
      </div>
    </div>

    <!-- CARD 2 -->
    <div class="product-card">
      <img src="images/diwali2.jpg">
      <div class="card-content">
        <h3>Golden Sweet Box</h3>
        <p>Kaju Katli, Laddoo & Soan Papdi combo.</p>
        <div class="price">₹799</div>
        <button>Add to Cart</button>
      </div>
    </div>

    <!-- CARD 3 -->
    <div class="product-card">
      <img src="images/diwali3.jpg">
      <div class="card-content">
        <h3>Dry Fruit Delight</h3>
        <p>Premium almonds, cashews & pistachios.</p>
        <div class="price">₹899</div>
        <button>Add to Cart</button>
      </div>
    </div>

    <!-- CARD 4 -->
    <div class="product-card">
      <img src="images/diwali4.jpg">
      <div class="card-content">
        <h3>Chocolate Gift Pack</h3>
        <p>Festive chocolates with decorative box.</p>
        <div class="price">₹699</div>
        <button>Add to Cart</button>
      </div>
    </div>

    <!-- CARD 5 -->
    <div class="product-card">
      <img src="images/diwali5.jpg">
      <div class="card-content">
        <h3>Family Celebration Box</h3>
        <p>Perfect combo for whole family.</p>
        <div class="price">₹1199</div>
        <button>Add to Cart</button>
      </div>
    </div>

    <!-- CARD 6 -->
    <div class="product-card">
      <img src="images/diwali6.jpg">
      <div class="card-content">
        <h3>Mini Diwali Pack</h3>
        <p>Budget friendly sweet combo.</p>
        <div class="price">₹499</div>
        <button>Add to Cart</button>
      </div>
    </div>

  </div>

  <div class="lights">
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
    <span>🪔</span>
    <span>✨</span>
  </div>

  <?php include("includes/footer.php"); ?>

</body>

</html>