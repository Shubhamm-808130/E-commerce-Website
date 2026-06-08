<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Makar Sankranti & Lohri - Laddoo</title>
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


    /* ===== PRODUCT DETAIL ===== */
    .product-detail {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
    }

    .product-detail img {
      max-width: 400px;
      width: 100%;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .product-info {
      max-width: 500px;
    }

    .product-info h2 {
      font-size: 2rem;
      margin-bottom: 15px;
      color: #d35400;
    }

    .product-info p {
      margin-bottom: 20px;
      font-size: 1.1rem;
      color: #555;
    }

    .product-info button {
      background: #ffcc33;
      border: none;
      padding: 12px 25px;
      font-size: 1rem;
      font-weight: bold;
      color: #222;
      border-radius: 5px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .product-info button:hover {
      background: #f39c12;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .navbar ul {
        flex-direction: column;
        gap: 10px;
      }

      .product-detail {
        flex-direction: column;
        text-align: center;
      }

      .product-info {
        max-width: 100%;
      }
    }
  </style>
</head>

<body>

  <!-- Header -->
  <?php include("includes/header.php"); ?>

  <!-- Main -->
  <main>
    <section class="product-detail">
      <img src="1000_F_185988595_WUpbomLjKKxyjuDrsWnOxqusYNN9d9V.jpg" alt="Makar Sankranti & Lohri">
      <div class="product-info">
        <h2>Makar Sankranti & Lohri Collection</h2>
        <p>Celebrate this festive season with authentic laddoos, til sweets, and more.</p>
        <button>Add to Cart</button>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <?php include("includes/footer.php"); ?>

</body>

</html>