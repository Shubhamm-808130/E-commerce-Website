<?php
include_once __DIR__ . '/config/session.php';
include("config/db.php");

$successMsg = "";
$errorMsg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect contact submission details
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $mobile === '' || $message === '') {
        $errorMsg = "Please fill in all required fields.";
    } elseif (empty($_POST['dpdp_consent'])) {
        $errorMsg = "Please consent to the Privacy Policy (DPDP Act 2023) before submitting.";
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_inquiries (name, email, mobile, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $mobile, $message);
        if ($stmt->execute()) {
            $successMsg = "Thank you, $name! Your message has been received. Our team will get back to you shortly.";
        } else {
            $errorMsg = "Sorry, we could not save your message. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Laddoo</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/footer.css?v=<?php echo time(); ?>">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8fafc;
      color: #334155;
    }

    .contact-container {
      max-width: 950px;
      margin: 40px auto;
      padding: 0 15px;
    }

    .contact-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
      padding: 40px;
      border-top: 5px solid #ff7a18;
    }

    .contact-title {
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 25px;
      text-align: center;
    }

    .contact-subtitle {
      text-align: center;
      color: #ff7a18;
      font-weight: 600;
      font-size: 18px;
      margin-top: -15px;
      margin-bottom: 35px;
    }

    .contact-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 30px;
      margin-top: 20px;
    }

    .info-item {
      display: flex;
      align-items: flex-start;
      margin-bottom: 20px;
    }

    .info-icon {
      background: #fff0ea;
      color: #ff7a18;
      width: 45px;
      height: 45px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      margin-right: 15px;
      flex-shrink: 0;
    }

    .info-details h6 {
      font-weight: 600;
      margin-bottom: 5px;
      color: #1e293b;
    }

    .info-details p {
      font-size: 14px;
      color: #64748b;
      line-height: 1.6;
      margin-bottom: 0;
    }

    .form-label {
      font-weight: 500;
      font-size: 14px;
      color: #475569;
    }

    .form-control {
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 12px;
      font-size: 14px;
      color: #334155;
    }

    .form-control:focus {
      border-color: #ff7a18;
      box-shadow: 0 0 0 3px rgba(255, 122, 24, 0.15);
    }

    .submit-btn {
      background: linear-gradient(135deg, #ff7a18, #ff4e50);
      color: #ffffff;
      border: none;
      font-weight: 600;
      padding: 12px 25px;
      border-radius: 8px;
      transition: 0.3s ease;
    }

    .submit-btn:hover {
      opacity: 0.95;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(255, 122, 24, 0.25);
    }
  </style>
</head>
<body>
  <?php include("includes/header.php"); ?>
  <div class="container contact-container">
    <div class="contact-card">
      <h2 class="contact-title">Contact Us</h2>
      <div class="contact-subtitle">Get in Touch with Laddoo Homemaid</div>
      <?php if ($successMsg !== "") { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="bi bi-check-circle-fill me-2"></i> <?php echo htmlspecialchars($successMsg); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php } ?>
      <?php if ($errorMsg !== "") { ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo htmlspecialchars($errorMsg); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php } ?>
      <div class="contact-grid">
        <!-- Contact Info Column -->
        <div>
          <h4 class="fw-bold mb-4 text-dark">Office Details</h4>
          <div class="info-item">
            <div class="info-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div class="info-details">
              <h6>Corporate Office</h6>
              <p>B 32/54 k-1, Behind Sankat Mochan Mandir,<br>
                 Saket Nagar Colony, Varanasi, 221005,<br>
                 Uttar Pradesh, India</p>
            </div>
          </div>
          <div class="info-item">
            <div class="info-icon"><i class="bi bi-telephone-fill"></i></div>
            <div class="info-details">
              <h6>Call Us</h6>
              <p>Corporate Office: +91 80813 05371<br>
                 Customer Care: +91 84179 70034</p>
            </div>
          </div>
          <div class="info-item">
            <div class="info-icon"><i class="bi bi-envelope-fill"></i></div>
            <div class="info-details">
              <h6>Email Inquiries</h6>
              <p>office@laddoohomemaid.com</p>
            </div>
          </div>
        </div>
        <!-- Contact Form Column -->
        <div>
          <h4 class="fw-bold mb-4 text-dark">Send Inquiry</h4>
          <form action="contact_us.php" method="POST">
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control" required placeholder="Enter your full name">
            </div>
            <div class="mb-3">
              <label class="form-label">Email Address (Optional)</label>
              <input type="email" name="email" class="form-control" placeholder="Enter your email address">
            </div>
            <div class="mb-3">
              <label class="form-label">Mobile Number</label>
              <input type="text" name="mobile" class="form-control" required maxlength="10" pattern="\d{10}" placeholder="Enter 10-digit mobile number">
            </div>
            <div class="mb-3">
              <label class="form-label">Your Message</label>
              <textarea name="message" class="form-control" rows="4" required placeholder="Describe your inquiry or order details..."></textarea>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" name="dpdp_consent" value="1" id="contactDpdpConsent" required>
              <label class="form-check-label small text-muted" for="contactDpdpConsent">
                I consent to the processing of my contact details to respond to this inquiry as per the <a href="privacy_policy.php" target="_blank">Privacy Policy</a> (DPDP Act 2023).
              </label>
            </div>
            <button type="submit" class="submit-btn w-100">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <?php include("includes/footer.php"); ?>
</body>
</html>