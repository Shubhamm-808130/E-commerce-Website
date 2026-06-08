<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Healthy & Nutritions - Laddoo</title>
  <link rel="stylesheet" href="assets/css/footer.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: #f4f7f5;
    }

    /* HERO */
    .hero {
      background: linear-gradient(135deg, #00c853, #64dd17);
      padding: 60px 20px;
      text-align: center;
      color: #fff;
    }

    .hero h1 {
      font-size: 2.5rem;
    }

    .hero p {
      margin-top: 10px;
    }

    /* PRODUCT LIST */
    .product-list {
      padding: 40px 20px;
      display: flex;
      flex-direction: column;
      gap: 25px;
    }

    /* CARD */
    .product-card {
      display: flex;
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transition: 0.3s;
    }

    .product-card:hover {
      transform: scale(1.02);
    }

    .product-card img {
      width: 220px;
      height: 180px;
      object-fit: cover;
    }

    .card-content {
      padding: 15px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }

    .card-content h3 {
      color: #2e7d32;
      margin-bottom: 8px;
    }

    .card-content p {
      font-size: 0.95rem;
      color: #555;
      margin-bottom: 10px;
    }

    .badges {
      margin-bottom: 10px;
    }

    .badge {
      display: inline-block;
      background: #e8f5e9;
      color: #2e7d32;
      padding: 5px 10px;
      margin-right: 5px;
      border-radius: 20px;
      font-size: 0.8rem;
    }

    .bottom {
      margin-top: auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .price {
      font-size: 1.2rem;
      font-weight: bold;
    }

    .card-content button {
      background: #00c853;
      border: none;
      padding: 8px 15px;
      color: #fff;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
    }

    .card-content button:hover {
      background: #009624;
    }

    /* HEALTHY TIPS */
    .tips {
      padding: 50px 20px;
      background: #e8f5e9;
      text-align: center;
    }

    .tips h2 {
      margin-bottom: 30px;
      color: #2e7d32;
    }

    .tips-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }

    .tip {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      width: 220px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }

    .tip h4 {
      margin-bottom: 10px;
      color: #00c853;
    }

    /* SUGGESTION */
    .suggestion {
      padding: 50px 20px;
      text-align: center;
    }

    .suggestion h2 {
      margin-bottom: 30px;
      color: #2e7d32;
    }

    .suggestion-container {
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    .suggest-card {
      text-decoration: none;
      color: #000;
      width: 200px;
      transition: 0.3s;
    }

    .suggest-card img {
      width: 100%;
      border-radius: 10px;
      margin-bottom: 10px;
    }

    .suggest-card:hover {
      transform: scale(1.05);
    }

    /* RESPONSIVE */
    @media(max-width: 768px) {
      .product-card {
        flex-direction: column;
      }

      .product-card img {
        width: 100%;
      }
    }
  </style>
</head>

<body>

  <?php include("includes/header.php"); ?>

  <!-- HERO -->
  <div class="hero">
    <h1>💪 Healthy & Nutritions</h1>
    <p>Eat Clean • Stay Fit • Live Strong</p>
  </div>

  <!-- PRODUCTS -->
  <div class="product-list">

    <!-- PRODUCT ITEMS -->
    <?php
    $products = [
      ["healthy1.jpg", "Protein Laddoo Pack", "High protein laddoos made with natural ingredients.", "₹499"],
      ["healthy2.jpg", "Dry Fruit Power Mix", "Almonds, walnuts & raisins for energy boost.", "₹599"],
      ["healthy3.jpg", "Sugar Free Sweets", "Delicious sweets without added sugar.", "₹699"],
      ["healthy4.jpg", "Fitness Combo Box", "Perfect snack box for gym lovers.", "₹799"],
      ["healthy5.jpg", "Energy Booster Pack", "Quick energy snacks for workout sessions.", "₹549"],
      ["healthy6.jpg", "Nutritious Snack Box", "Balanced mix of seeds & healthy bites.", "₹649"]
    ];

    foreach ($products as $p) {
      echo "
    <div class='product-card'>
      <img src='images/$p[0]'>
      <div class='card-content'>
        <h3>$p[1]</h3>
        <p>$p[2]</p>

        <div class='badges'>
          <span class='badge'>💪 Healthy</span>
          <span class='badge'>🌱 Natural</span>
        </div>

        <div class='bottom'>
          <div class='price'>$p[3]</div>
          <button>Add to Cart</button>
        </div>
      </div>
    </div>
    ";
    }
    ?>

  </div>

  <!-- TIPS -->
  <section class="tips">
    <h2>🥗 Healthy Tips</h2>
    <div class="tips-container">
      <div class="tip">
        <h4>💧 Stay Hydrated</h4>
        <p>Drink enough water daily.</p>
      </div>
      <div class="tip">
        <h4>🥦 Eat Clean</h4>
        <p>Focus on natural foods.</p>
      </div>
      <div class="tip">
        <h4>🏋️ Workout</h4>
        <p>Exercise regularly.</p>
      </div>
      <div class="tip">
        <h4>😴 Sleep</h4>
        <p>7-8 hours daily sleep.</p>
      </div>
    </div>
  </section>

  <!-- SUGGESTION -->
  <section class="suggestion">
    <h2>Suggestions</h2>
    <div class="suggestion-container">

      <a href="bcdetail.php" class="suggest-card">
        <img src="images/suggestion1.jpg">
        <p>Best Combo Packs</p>
      </a>

      <a href="dsdetail.php" class="suggest-card">
        <img src="images/suggestion2.jpg">
        <p>Diwali Special</p>
      </a>

      <a href="rbcdetail.php" class="suggest-card">
        <img src="images/suggestion3.jpg">
        <p>Rakhi Collection</p>
      </a>

    </div>
  </section>

  <?php include("includes/footer.php"); ?>

</body>

</html>