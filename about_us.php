<?php
include_once __DIR__ . '/config/session.php';
include("config/db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - Laddoo</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/footer.css?v=<?php echo time(); ?>">
  
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8fafc;
      color: #334155;
    }

    .about-container {
      max-width: 950px;
      margin: 40px auto;
      padding: 0 15px;
    }

    .about-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
      padding: 40px;
      border-top: 5px solid #ff7a18;
    }

    .about-title {
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 25px;
      text-align: center;
    }

    .about-subtitle {
      text-align: center;
      color: #ff7a18;
      font-weight: 600;
      font-size: 18px;
      margin-top: -15px;
      margin-bottom: 35px;
    }

    .about-content p {
      line-height: 1.8;
      font-size: 15px;
      color: #475569;
      margin-bottom: 20px;
      text-align: justify;
    }

    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 35px;
    }

    .feature-box {
      background: #fff8f5;
      padding: 25px;
      border-radius: 12px;
      border: 1px solid #ffebe3;
      text-align: center;
      transition: 0.3s ease;
    }

    .feature-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(255, 122, 24, 0.08);
    }

    .feature-box i {
      font-size: 32px;
      color: #ff7a18;
      margin-bottom: 15px;
      display: block;
    }

    .feature-box h5 {
      font-weight: 600;
      color: #1e293b;
      margin-bottom: 10px;
    }

    .feature-box p {
      font-size: 13.5px;
      color: #64748b;
      margin-bottom: 0;
      line-height: 1.6;
    }
  </style>
</head>

<body>

  <?php include("includes/header.php"); ?>

  <div class="container about-container">
    <div class="about-card">
      <h2 class="about-title">About Us</h2>
      <div class="about-subtitle">Pure Traditions, Crafted with Love</div>

      <div class="about-content">
        <p>Welcome to **Laddoo Homemaid**, where we revive the sweetness of traditional Indian heritage. Established in the holy city of Varanasi, our journey began with a simple yet powerful mission: to deliver authentic, completely pure, and preservative-free laddoos that remind you of the comforting taste of grandmother's kitchen.</p>
        
        <p>In today's fast-paced world, finding pure sweets without chemicals, artificial coloring, or low-quality ingredients has become a challenge. That's why we at Laddoo Homemaid choose to do things the traditional way. Every single laddoo is prepared by skilled artisans under strict hygiene conditions, using only top-grade organic ingredients, pure desi ghee, premium dry fruits, and traditional hand-rolling techniques.</p>

        <p>We take pride in our strict selection of raw materials. From sorting dry fruits to sourcing pure cow ghee, we ensure that every box delivered to your doorstep is fresh, hygienic, and rich in nutrients. Whether it's for a festive celebration, a family gathering, or a healthy daily snack, we bring you sweetness that is as healthy as it is delicious.</p>
      </div>

      <div class="feature-grid">
        <div class="feature-box">
          <i class="bi bi-heart-fill"></i>
          <h5>100% Homemaid</h5>
          <p>Hand-crafted with traditional recipes and love. No industrial mass assembly.</p>
        </div>
        <div class="feature-box">
          <i class="bi bi-shield-check"></i>
          <h5>Zero Preservatives</h5>
          <p>No chemicals, artificial coloring, or artificial flavorings added. Pure and healthy.</p>
        </div>
        <div class="feature-box">
          <i class="bi bi-award-fill"></i>
          <h5>Premium Desi Ghee</h5>
          <p>Made exclusively with pure cow desi ghee and selected organic dry fruits.</p>
        </div>
      </div>

    </div>
  </div>

  <?php include("includes/footer.php"); ?>

</body>

</html>
