<?php
include_once __DIR__ . '/config/session.php';
include("config/db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Policy - Laddoo</title>
  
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
      <h2 class="policy-title">Payment Policy</h2>
      <div class="policy-meta">Last Updated: July 2026 | Laddoo Homemaid</div>

      <div class="policy-section">
        <h4>1. Accepted Payment Methods</h4>
        <p>Laddoo Homemaid supports two payment options during order checkout:
           - **Cash on Delivery (COD)**: Payment is made physically to the delivery boy in cash upon product arrival.
           - **UPI Online Transaction**: Payment is completed online using standard UPI apps (Google Pay, PhonePe, Paytm, BHIM) by scanning our official QR code.</p>
      </div>

      <div class="policy-section">
        <h4>2. Cash on Delivery (COD) Guidelines</h4>
        <p>If Cash on Delivery is selected, your order will be created in our system with `payment_status = 'Pending'`. The delivery boy will collect the exact amount due upon handover. Once collected, the status is updated to `Paid` in our admin records and will show up as `Paid` in your order history.</p>
      </div>

      <div class="policy-section">
        <h4>3. UPI Payment Verification & Time Limit</h4>
        <p>If UPI is selected, the order placement is conditionally held until transaction verification. 
           - You must complete the scan and pay transaction.
           - You are strictly required to input the correct **12-digit UPI UTR / Transaction Reference Number** within our **10-minute session time limit**.
           - If the 10-minute session expires before you verify the UTR, the session is cancelled, the cart remains intact, and no order database entries are generated.
           - Upon entering a valid UTR, the order is created with `payment_status = 'Paid'` and `order_status = 'Confirmed'` immediately.</p>
      </div>

      <div class="policy-section">
        <h4>4. Transaction Security</h4>
        <p>We do not store your bank account passwords, UPI PINs, or credit card details. All online transactions are handled through standard secure UPI frameworks. The UTR input is only used by our administrators to match bank ledger settlements and release packages for shipment.</p>
      </div>

    </div>
  </div>

  <?php include("includes/footer.php"); ?>

</body>

</html>
