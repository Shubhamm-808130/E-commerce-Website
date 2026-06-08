<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Best Combo - Laddoo</title>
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
      background: #ffcc33;
      border: none;
      padding: 10px 20px;
      font-size: 1rem;
      font-weight: bold;
      color: #222;
      border-radius: 5px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .product-card button:hover {
      background: #f39c12;
    }

    /* ===== SUGGESTION BOX ===== */
    .suggestion-box {
      margin: 40px 20px;
      padding: 20px;
      background: #fff6cc;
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
      <img src="images/combo1.jpg" alt="Combo Pack 1">
      <h3>Festive Combo Pack</h3>
      <p>Mix of Besan Laddoo, Cashew Sweets & Dry Fruits.</p>
      <button>Add to Cart</button>
    </div>

    <div class="product-card">
      <img src="images/combo2.jpg" alt="Combo Pack 2">
      <h3>Healthy Delight Combo</h3>
      <p>Almonds, Walnuts & Sugar-free Laddoo.</p>
      <button>Add to Cart</button>
    </div>

    <div class="product-card">
      <img src="images/combo3.jpg" alt="Combo Pack 3">
      <h3>Premium Sweet Combo</h3>
      <p>Kaju Katli, Motichoor Laddoo & Pistachio Sweets.</p>
      <button>Add to Cart</button>
    </div>
  </section>

  <!-- ===== SUGGESTION BOX ===== -->
  <section class="suggestion-box">
    <h2>You May Also Like</h2>
    <div class="suggestion-items">
      <div class="suggestion-item">
        <a href="sbsdetail.php">
          <img src="images/suggestion1.jpg" alt="Best Seller">
          <p>Season’s Best Seller</p>
        </a>
      </div>
      <div class="suggestion-item">
        <a href="rakshabandhandetail.php">
          <img src="images/suggestion2.jpg" alt="Raksha Bandhan">
          <p>Raksha Bandhan Special</p>
        </a>
      </div>
      <div class="suggestion-item">
        <a href="diwalidetail.php">
          <img src="images/suggestion3.jpg" alt="Diwali Special">
          <p>Diwali Celebrations</p>
        </a>
      </div>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <?php include("includes/footer.php"); ?>

</body>

</html>