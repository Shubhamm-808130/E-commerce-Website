<?php
include_once __DIR__ . '/config/session.php';
include("config/db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Terms and Conditions - Laddoo</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/footer.css?v=<?php echo time(); ?>">
  
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8fafc;
      color: #334155;
    }

    .policy-container {
      max-width: 900px;
      margin: 40px auto;
      padding: 0 15px;
    }

    .policy-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
      padding: 40px;
      border-top: 5px solid #ff7a18;
    }

    .policy-title {
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 25px;
    }

    .policy-meta {
      font-size: 13px;
      color: #64748b;
      margin-bottom: 30px;
      border-bottom: 1px solid #e2e8f0;
      padding-bottom: 15px;
    }

    .policy-section {
      margin-bottom: 25px;
    }

    .policy-section h4 {
      font-weight: 600;
      color: #1e293b;
      margin-bottom: 12px;
      font-size: 18px;
    }

    .policy-section p {
      line-height: 1.7;
      font-size: 14px;
      color: #475569;
    }
  </style>
</head>

<body>

  <?php include("includes/header.php"); ?>

  <div class="container policy-container">
    <div class="policy-card">
      <h2 class="policy-title">Terms and Conditions</h2>
      <div class="policy-meta">Last Updated: July 2026 | Laddoo Homemaid</div>

      <div class="policy-section">
        <h4>1. Acceptance of Terms</h4>
        <p>By accessing or purchasing from Laddoo Homemaid, you agree to comply with and be bound by these Terms and Conditions. If you do not agree, please do not use our services or place orders.</p>
      </div>

      <div class="policy-section">
        <h4>2. Products and Weights</h4>
        <p>We sell high-quality, homemaid sweets and dry fruits. Products are available in multiple weight selections (e.g. 250g, 500g, 1kg, 2kg). The final pricing is dynamically calculated based on the base price and the chosen weight multiplier. Minor variations in final weights may occur due to the handcrafted nature of our products.</p>
      </div>

      <div class="policy-section">
        <h4>3. Order Eligibility and Account Security</h4>
        <p>You are responsible for maintaining the confidentiality of your account credentials (username and password) and for restricting unauthorized access. We reserve the right to cancel orders, suspend accounts, or limit order quantities at our discretion.</p>
      </div>

      <div class="policy-section">
        <h4>4. Shipping & Delivery Limitations</h4>
        <p>Delivery is only available to validated pincodes. Order placement is conditionally blocked on the checkout page if delivery is unavailable at the entered destination. Pincodes must be checked prior to proceeding with order execution.</p>
      </div>

      <div class="policy-section">
        <h4>5. Governing Law</h4>
        <p>These terms and conditions shall be governed by and construed in accordance with the laws of Uttar Pradesh, India. Any disputes arising relating to these terms shall be subject to the exclusive jurisdiction of the courts of Varanasi.</p>
      </div>

    </div>
  </div>

  <?php include("includes/footer.php"); ?>

</body>

</html>
