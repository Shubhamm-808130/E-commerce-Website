<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Seasons Best Sellers - Laddoo</title>
  <link rel="stylesheet" href="assets/css/footer.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #fdfdfd;
    }

    .season-section {
      margin: 30px auto;
      padding: 20px;
      max-width: 1200px;
    }

    .season-title {
      font-size: 22px;
      margin-bottom: 15px;
      text-align: left;
      color: #d2691e;
      border-bottom: 2px solid #ffcc66;
      padding-bottom: 5px;
    }

    .product-container {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      gap: 20px;
    }

    .product-item {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 10px;
      width: 250px;
      padding: 15px;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .product-item img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 10px;
    }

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

  <!-- HEADER -->
  <?php include("includes/header.php"); ?>

  <!-- HOLI -->
  <section class="season-section">
    <h2 class="season-title">Holi Special</h2>
    <div class="product-container">
      <div class="product-item">
        <img src="uploads/Product img/Coconut/s-l1600-1.jpg" alt="Holi Laddu 1">
        <p>Thandai Flavored Laddu</p>
      </div>
      <div class="product-item">
        <img src="images/holi_laddu2.jpg" alt="Holi Laddu 2">
        <p>Dry Fruit Holi Laddu</p>
      </div>
    </div>
  </section>

  <!-- DIWALI -->
  <section class="season-section">
    <h2 class="season-title">Diwali Special</h2>
    <div class="product-container">
      <div class="product-item">
        <img src="images/diwali_laddu1.jpg" alt="Diwali Laddu 1">
        <p>Motichoor Laddu</p>
      </div>
      <div class="product-item">
        <img src="images/diwali_laddu2.jpg" alt="Diwali Laddu 2">
        <p>Besan Laddu</p>
      </div>
    </div>
  </section>

  <!-- GANESH CHATURTHI -->
  <section class="season-section">
    <h2 class="season-title">Ganesh Chaturthi Special</h2>
    <div class="product-container">
      <div class="product-item">
        <img src="images/ganesh_laddu1.jpg" alt="Ganesh Laddu 1">
        <p>Coconut Laddu</p>
      </div>
      <div class="product-item">
        <img src="images/ganesh_laddu2.jpg" alt="Ganesh Laddu 2">
        <p>Til Gud Laddu</p>
      </div>
    </div>
  </section>

  <!-- DURGA PUJA -->
  <section class="season-section">
    <h2 class="season-title">Durga Puja Special</h2>
    <div class="product-container">
      <div class="product-item">
        <img src="images/durga_laddu1.jpg" alt="Durga Laddu 1">
        <p>Nariyal Laddu</p>
      </div>
      <div class="product-item">
        <img src="images/durga_laddu2.jpg" alt="Durga Laddu 2">
        <p>Boondi Laddu</p>
      </div>
    </div>
  </section>

  <!-- SUGGESTION SECTION -->
  <section class="suggestion-box">
    <h2>You May Also Like</h2>
    <div class="suggestion-items">
      <div class="suggestion-item">
        <a href="bcdetail.php">
          <img src="images/suggestion1.jpg" alt="Best Combo">
          <p>Best Combo</p>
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

  <!-- FOOTER (same as first page) -->
  <?php include("includes/footer.php"); ?>


</body>

</html>