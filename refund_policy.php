<?php
include_once __DIR__ . '/config/session.php';
include("config/db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Refund Policy - Laddoo</title>
  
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
      <h2 class="policy-title">Refund and Return Policy</h2>
      <div class="policy-meta">Last Updated: July 2026 | Laddoo Homemaid</div>

      <div class="policy-section">
        <h4>1. Perishable Goods Policy</h4>
        <p>Because our sweets (Laddoos) and fresh dryfruit hampers are classified as perishable culinary products, we generally **do not accept returns** once a shipment has been successfully delivered in intact condition. This is to ensure maximum safety, hygiene, and freshness parameters for all customers.</p>
      </div>

      <div class="policy-section">
        <h4>2. Damaged or Incorrect Shipments</h4>
        <p>In case you receive a completely incorrect item, or if the product arrives damaged or package seals are compromised, you are fully eligible for a replacement or a refund. 
           - You must contact our customer support at office@laddoohomemaid.com within **24 hours** of order delivery.
           - Provide photographs showing the package box label and the damages or wrong items received.</p>
      </div>

      <div class="policy-section">
        <h4>3. Order Cancellations</h4>
        <p>Orders can only be cancelled before they enter the **"Shipped"** state. Once the admin changes the status to "Shipped" in the dashboard, the order cannot be cancelled, and no refund requests will be accepted for cancellation.</p>
      </div>

      <div class="policy-section">
        <h4>4. Refund Settlements</h4>
        <p>If a refund is approved by our management team, the amount will be processed back to the original source. For UPI payments, the refund will be credited directly to your bank account via UPI within **5 to 7 business days**.</p>
      </div>

    </div>
  </div>

  <?php include("includes/footer.php"); ?>

</body>

</html>
