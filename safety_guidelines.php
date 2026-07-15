<?php
include_once __DIR__ . '/config/session.php';
include("config/db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Safety Guidelines - Laddoo</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/footer.css?v=<?php echo time(); ?>">
  
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8fafc;
      color: #334155;
    }

    .safety-container {
      max-width: 950px;
      margin: 40px auto;
      padding: 0 15px;
    }

    .safety-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
      padding: 40px;
      border-top: 5px solid #ff7a18;
    }

    .safety-title {
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 25px;
      text-align: center;
    }

    .safety-subtitle {
      text-align: center;
      color: #ff7a18;
      font-weight: 600;
      font-size: 18px;
      margin-top: -15px;
      margin-bottom: 35px;
    }

    .safety-section {
      margin-bottom: 25px;
    }

    .safety-section h4 {
      font-weight: 600;
      color: #1e293b;
      margin-bottom: 12px;
      font-size: 18px;
    }

    .safety-section p {
      line-height: 1.7;
      font-size: 14px;
      color: #475569;
    }

    .safety-list {
      list-style-type: none;
      padding-left: 0;
    }

    .safety-list li {
      position: relative;
      padding-left: 25px;
      margin-bottom: 12px;
      font-size: 14px;
      color: #475569;
      line-height: 1.7;
    }

    .safety-list li::before {
      content: "✓";
      position: absolute;
      left: 0;
      top: 0;
      color: #ff7a18;
      font-weight: bold;
    }
  </style>
</head>

<body>

  <?php include("includes/header.php"); ?>

  <div class="container safety-container">
    <div class="safety-card">
      <h2 class="safety-title">Safety & Hygiene Guidelines</h2>
      <div class="safety-subtitle">Your Health is Our Highest Priority</div>

      <div class="safety-section">
        <h4>1. Artisanal Kitchen Safety Standards</h4>
        <p>At Laddoo Homemaid, our sweet-making process takes place in a strictly controlled, hygienic environment. Our food handling artisans adhere to the following regulations:</p>
        <ul class="safety-list">
          <li>Daily temperature checks and health declarations before entering preparation workshops.</li>
          <li>Compulsory usage of hair nets, protective gloves, face masks, and sanitized aprons at all times.</li>
          <li>Frequent sanitization of kitchen counters, rolling boards, pans, and utensils before and after every batch.</li>
        </ul>
      </div>

      <div class="safety-section">
        <h4>2. Ingredient Hygiene</h4>
        <p>All ingredients are cleaned, filtered, and checked for high quality before sweet processing:
           - Dry fruits are sorted by hand and stored under cool, moisture-free conditions to prevent mold.
           - We do not use chemically processed sugar alternatives or synthetic colorants that can cause allergies.
           - Desi ghee is sourced and checked for 100% purity markers.</p>
      </div>

      <div class="safety-section">
        <h4>3. Shelf Life and Preservation</h4>
        <p>Because our products are made without chemical preservatives, their shelf life is natural. To maintain their delicious taste and structure, please follow these guidelines:</p>
        <ul class="safety-list">
          <li>Store the laddoos in a dry, clean, airtight glass or stainless-steel container immediately after opening the seal.</li>
          <li>Keep the container in a cool, dry place away from direct sunlight. Do not expose sweets to moisture.</li>
          <li>Consumption within **15 to 20 days** of delivery is highly recommended for optimal freshness and texture.</li>
        </ul>
      </div>

      <div class="safety-section">
        <h4>4. Allergen Advisory</h4>
        <p>Our laddoos are prepared in a workshop that processes nuts, dairy products, and wheat. If you have severe nut allergies, lactose intolerance, or gluten sensitivity, please review our product ingredient descriptions or reach out to our Customer Care team before placing an order.</p>
      </div>

    </div>
  </div>

  <?php include("includes/footer.php"); ?>

</body>

</html>
