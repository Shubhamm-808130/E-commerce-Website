<?php
include_once __DIR__ . '/config/session.php';
include("config/db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Store Locations - Laddoo</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/footer.css?v=<?php echo time(); ?>">
  
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8fafc;
      color: #334155;
    }

    .store-container {
      max-width: 950px;
      margin: 40px auto;
      padding: 0 15px;
    }

    .store-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
      padding: 40px;
      border-top: 5px solid #ff7a18;
    }

    .store-title {
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 25px;
      text-align: center;
    }

    .store-subtitle {
      text-align: center;
      color: #ff7a18;
      font-weight: 600;
      font-size: 18px;
      margin-top: -15px;
      margin-bottom: 35px;
    }

    .store-list {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
      gap: 25px;
      margin-top: 25px;
    }

    .store-item {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 25px;
      transition: 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .store-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 4px;
      height: 100%;
      background: #ff7a18;
    }

    .store-item:hover {
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
      border-color: #cbd5e1;
    }

    .store-name {
      font-weight: 600;
      color: #0f172a;
      font-size: 17px;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }

    .store-name i {
      color: #ff7a18;
      margin-right: 8px;
      font-size: 19px;
    }

    .store-details p {
      font-size: 14px;
      color: #475569;
      line-height: 1.7;
      margin-bottom: 10px;
    }

    .store-details strong {
      color: #1e293b;
    }

    .store-badge {
      display: inline-block;
      background: #ffebe3;
      color: #ff7a18;
      font-size: 12px;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 20px;
      margin-top: 10px;
    }
  </style>
</head>

<body>

  <?php include("includes/header.php"); ?>

  <div class="container store-container">
    <div class="store-card">
      <h2 class="store-title">Store Locations</h2>
      <div class="store-subtitle">Find Us & Savor Our Purity</div>

      <div class="store-list">
        
        <!-- Store Location 1 -->
        <div class="store-item">
          <div class="store-name">
            <i class="bi bi-geo-alt-fill"></i> Corporate & Main Branch (Varanasi)
          </div>
          <div class="store-details">
            <p><strong>Address:</strong> B 32/54 k-1, Behind Sankat Mochan Mandir, Saket Nagar Colony, Varanasi, 221005, Uttar Pradesh, India</p>
            <p><strong>Operating Hours:</strong> 09:00 AM - 09:00 PM (Mon - Sun)</p>
            <p><strong>Phone:</strong> +91 80813 05371</p>
            <div class="store-badge">Flagship Store & Workshop</div>
          </div>
        </div>

        <!-- Store Location 2 -->
        <div class="store-item">
          <div class="store-name">
            <i class="bi bi-geo-alt-fill"></i> Saket Nagar Distribution Center
          </div>
          <div class="store-details">
            <p><strong>Address:</strong> Saket Nagar Colony, Pahalwan Dairy Old Building, 1st Floor, Varanasi, 221005, Uttar Pradesh, India</p>
            <p><strong>Operating Hours:</strong> 08:00 AM - 08:00 PM (Mon - Sat)</p>
            <p><strong>Phone:</strong> +91 84179 70034</p>
            <div class="store-badge">Distribution & Packing Unit</div>
          </div>
        </div>

      </div>

    </div>
  </div>

  <?php include("includes/footer.php"); ?>

</body>

</html>
