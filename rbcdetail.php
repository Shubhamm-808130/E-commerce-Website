<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Raksha Bandhan Collection - Laddoo</title>
  <link rel="stylesheet" href="assets/css/footer.css">
  <style>
    /* ===== RESET ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: #fdfdfd;
      color: #333;
      line-height: 1.6;
    }

    /* ===== PRODUCT GRID ===== */
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
      padding: 40px 20px;
    }

    .product-card {
      background: #fff;
      padding: 15px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }

    .product-card:hover {
      transform: translateY(-5px);
    }

    .product-card img {
      max-width: 100%;
      border-radius: 10px;
      margin-bottom: 15px;
    }

    .product-card h3 {
      font-size: 1.2rem;
      margin-bottom: 10px;
      color: #d35400;
    }

    .product-card p {
      font-size: 0.95rem;
      margin-bottom: 15px;
      color: #555;
    }

    .product-card button {
      background: #ff4d4d;
      border: none;
      padding: 10px 20px;
      font-size: 1rem;
      font-weight: bold;
      color: #fff;
      border-radius: 5px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .product-card button:hover {
      background: #cc0000;
    }

    /* ===== SUGGESTION BOX ===== */
    .suggestion-box {
      margin: 40px 20px;
      padding: 20px;
      background: #ffe6e6;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .suggestion-box h2 {
      margin-bottom: 20px;
      font-size: 1.5rem;
      color: #d35400;
      text-align: center;
    }

    .suggestion-items {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }

    .suggestion-item {
      flex: 1 1 200px;
      max-width: 200px;
      text-align: center;
      transition: transform 0.3s ease;
    }

    .suggestion-item:hover {
      transform: scale(1.05);
    }

    .suggestion-item img {
      width: 100%;
      border-radius: 10px;
      margin-bottom: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .suggestion-item p {
      font-size: 1rem;
      color: #333;
    }

    .suggestion-item a {
      text-decoration: none;
      color: inherit;
      display: block;
    }
  </style>
</head>

<body>

  <!-- ===== HEADER ===== -->
  <?php include("includes/header.php"); ?>

  <!-- ===== PRODUCT GRID ===== -->
  <section class="product-grid">

    <div class="product-card">
      <img src="images/rakhi1.jpg" alt="">
      <h3>Rakhi Sweet Combo</h3>
      <p>Rakhi with Kaju Katli & Motichoor Laddoo.</p>
      <button>Add to Cart</button>
    </div>

    <div class="product-card">
      <img src="images/rakhi2.jpg" alt="">
      <h3>Brother Special Box</h3>
      <p>Premium Rakhi with Dry Fruits & Chocolates.</p>
      <button>Add to Cart</button>
    </div>

    <div class="product-card">
      <img src="images/rakhi3.jpg" alt="">
      <h3>Elegant Rakhi Hamper</h3>
      <p>Designer Rakhi with Assorted Sweets.</p>
      <button>Add to Cart</button>
    </div>

    <!-- NEW ITEMS START -->

    <div class="product-card">
      <img src="images/rakhi4.jpg" alt="">
      <h3>Luxury Rakhi Box</h3>
      <p>Premium Rakhi with Cashew, Almond & Pistachio mix.</p>
      <button>Add to Cart</button>
    </div>

    <div class="product-card">
      <img src="images/rakhi5.jpg" alt="">
      <h3>Chocolate Rakhi Delight</h3>
      <p>Rakhi with assorted chocolates & sweets.</p>
      <button>Add to Cart</button>
    </div>

    <div class="product-card">
      <img src="images/rakhi6.jpg" alt="">
      <h3>Dry Fruit Rakhi Pack</h3>
      <p>Healthy gift with Almonds, Cashews & Raisins.</p>
      <button>Add to Cart</button>
    </div>

    <div class="product-card">
      <img src="images/rakhi7.jpg" alt="">
      <h3>Kids Rakhi Combo</h3>
      <p>Cartoon Rakhi with chocolates & candies.</p>
      <button>Add to Cart</button>
    </div>

    <div class="product-card">
      <img src="images/rakhi8.jpg" alt="">
      <h3>Designer Rakhi Set</h3>
      <p>2 Designer Rakhis with sweet box.</p>
      <button>Add to Cart</button>
    </div>

    <div class="product-card">
      <img src="images/rakhi9.jpg" alt="">
      <h3>Silver Rakhi Premium</h3>
      <p>Silver plated Rakhi with luxury sweet box.</p>
      <button>Add to Cart</button>
    </div>

    <div class="product-card">
      <img src="images/rakhi10.jpg" alt="">
      <h3>Family Rakhi Pack</h3>
      <p>Set of 5 rakhis with sweets & dry fruits.</p>
      <button>Add to Cart</button>
    </div>

    <div class="product-card">
      <img src="images/rakhi11.jpg" alt="">
      <h3>Traditional Rakhi Box</h3>
      <p>Classic Rakhi with Besan Laddoo.</p>
      <button>Add to Cart</button>
    </div>

    <div class="product-card">
      <img src="images/rakhi12.jpg" alt="">
      <h3>Mini Rakhi Gift</h3>
      <p>Budget friendly Rakhi with small sweet box.</p>
      <button>Add to Cart</button>
    </div>

  </section>

  <!-- ===== SUGGESTION BOX ===== -->
  <section class="suggestion-box">
    <h2>You May Also Like</h2>
    <div class="suggestion-items">

      <div class="suggestion-item">
        <a href="bcdetail.php">
          <img src="images/suggestion1.jpg" alt="Best Combo">
          <p>Best Combo Packs</p>
        </a>
      </div>

      <div class="suggestion-item">
        <a href="dsdetail.php">
          <img src="images/suggestion3.jpg" alt="Diwali">
          <p>Diwali Special</p>
        </a>
      </div>

      <div class="suggestion-item">
        <a href="hndetail.php">
          <img src="images/suggestion4.jpg" alt="Healthy">
          <p>Healthy Collection</p>
        </a>
      </div>

    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <?php include("includes/footer.php"); ?>

</body>

</html>