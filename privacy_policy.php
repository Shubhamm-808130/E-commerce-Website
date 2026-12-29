<?php
include_once __DIR__ . '/config/session.php';
include("config/db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Privacy Policy - Laddoo</title>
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
      <h2 class="policy-title">Privacy Policy</h2>
      <div class="policy-meta">Last Updated: December 2026 | Laddoo Homemaid (DPDP Act 2023 Compliant)</div>
      <div class="policy-section">
        <h4>1. Information We Collect</h4>
        <p>We collect information you provide directly to us when you create an account, update your profile, place an order, or communicate with us. This information includes your name, email address, phone number, delivery addresses, and payment details.</p>
      </div>
      <div class="policy-section">
        <h4>2. How We Use Your Information</h4>
        <p>We use the collected information to process and deliver your orders, manage your account, process payments, prevent fraudulent transactions, improve our products and services, and communicate with you about promotions, updates, and customer support inquiries.</p>
      </div>
      <div class="policy-section">
        <h4>3. Security and Storage</h4>
        <p>We take the security of your personal data seriously. All account information and delivery addresses are stored securely on our database. Online payment credentials and transactional tokens are processed via secure simulation protocols. We do not sell or rent your personal data to third parties.</p>
      </div>
      <div class="policy-section">
        <h4>4. Cookies and Tracking</h4>
        <p>Our website uses session cookies to keep you logged in, save items in your shopping cart, and track active coupon states. You can disable cookies in your browser settings, but please note that some features of the shop (such as checkout and cart persistence) may not function properly without cookies enabled.</p>
      </div>
      <div class="policy-section">
        <h4>5. Compliance with India's DPDP Act, 2023</h4>
        <p>In accordance with the <strong>Digital Personal Data Protection Act, 2023 (DPDP Act)</strong>, Laddoo Homemaid processes your personal data lawfully, strictly for fulfilling orders, account verification, and customer support:</p>
        <ul style="font-size:14px; color:#475569; line-height:1.8;">
          <li><strong>Explicit Consent &amp; Purpose Limitation:</strong> Personal details (name, email, phone, address) are collected only with your explicit consent during registration, checkout, or inquiry submission.</li>
          <li><strong>Right to Access &amp; Correction:</strong> You can view and update your profile and saved delivery addresses anytime from your <a href="dashboard.php">User Dashboard</a>.</li>
          <li><strong>Right to Erasure &amp; Consent Withdrawal:</strong> You may permanently delete your account and associated profile media anytime using OTP-verified deletion in your <a href="dashboard.php">User Dashboard</a>, or by contacting our Grievance Officer.</li>
          <li><strong>Optional Geolocation:</strong> Browser GPS location is collected only if you explicitly click "Allow" on your browser's permission prompt.</li>
        </ul>
      </div>
      <div class="policy-section">
        <h4>6. Grievance Officer &amp; Contact Us</h4>
        <p>If you have any questions, wish to withdraw consent, or want to request correction/erasure of your personal data under the DPDP Act 2023, please contact our Grievance Officer at <strong>office@laddoohomemaid.com</strong> or call <strong>+91 80813 05371</strong>.</p>
      </div>
    </div>
  </div>
  <?php include("includes/footer.php"); ?>
</body>
</html>