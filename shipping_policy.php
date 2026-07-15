<?php
include_once __DIR__ . '/config/session.php';
include("config/db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shipping Policy - Laddoo</title>
  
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
      <h2 class="policy-title">Shipping Policy</h2>
      <div class="policy-meta">Last Updated: July 2026 | Laddoo Homemaid</div>

      <div class="policy-section">
        <h4>1. Shipping Availability & Checked Pincodes</h4>
        <p>Laddoo sweets and dryfruits can be shipped to standard serviceable regions. Delivery availability is determined by the entered destination pincode. We strictly deliver to registered/active locations. If your pincode is marked as unavailable during the check on checkout pages, we cannot process delivery to that location yet.</p>
      </div>

      <div class="policy-section">
        <h4>2. Delivery Timelines</h4>
        <p>Once your payment is verified (or order is confirmed for Cash on Delivery), we process the shipment within 24 to 48 hours. Expected delivery timelines generally range from **2 to 5 business days** depending on the destination region and courier transit times.</p>
      </div>

      <div class="policy-section">
        <h4>3. Shipping Fees</h4>
        <p>Shipping fees are dynamically calculated and presented during cart checkout. Any coupon promotional discounts on final totals do not waive additional custom packaging or express delivery charges unless explicitly stated on the discount voucher guidelines.</p>
      </div>

      <div class="policy-section">
        <h4>4. Shipment Tracking</h4>
        <p>You can view your order processing state (Pending, Confipped, Shipped, or Delivered) directly from your user dashboard. Once shipped, dispatch notifications will be shared with the contact details provided during checkout.</p>
      </div>

      <div class="policy-section">
        <h4>5. Packaging & Damages</h4>
        <p>Laddoo Homemaid products are hand-packaged with safety seals and air-tight wraps to maintain freshness. In the rare event that your package is damaged during shipping, please photograph the package immediately and reach out to our Customer Care team at office@laddoohomemaid.com within 24 hours.</p>
      </div>

    </div>
  </div>

  <?php include("includes/footer.php"); ?>

</body>

</html>
