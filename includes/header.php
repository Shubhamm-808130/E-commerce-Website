<?php
include_once __DIR__ . '/../config/session.php';

include(__DIR__ . "/../config/db.php"); // ✅ DB connection

// Dynamic Visitor Tracking System
include_once __DIR__ . "/visitor_tracker.php";

$user = null;
$favIds = [];

if (isset($_SESSION['user_id'])) {
  $user_id = $_SESSION['user_id'];
  
  // Check if deleted_at exists in users table (defensive check)
  $hasDeletedAt = false;
  $checkCol = $conn->query("SHOW COLUMNS FROM users LIKE 'deleted_at'");
  if ($checkCol && $checkCol->num_rows > 0) {
    $hasDeletedAt = true;
  }

  if ($hasDeletedAt) {
    $query = "SELECT image, address, has_spun, deleted_at FROM users WHERE id='$user_id'";
  } else {
    $query = "SELECT image, address, has_spun FROM users WHERE id='$user_id'";
  }
  
  $result = mysqli_query($conn, $query);

  if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    // If the user's account is soft-deleted, destroy session and redirect
    if ($hasDeletedAt && !empty($user['deleted_at'])) {
      session_destroy();
      header("Location: login.php?msg=deleted");
      exit();
    }
  } else {
    // If user record no longer exists, force logout
    session_destroy();
    header("Location: login.php");
    exit();
  }

  $headerCoupons = [];
  if ($user && (int)$user['has_spun'] === 0) {
    // Fetch active coupons to draw on the wheel
    $cRes = mysqli_query($conn, "SELECT id, code, discount, type FROM coupons WHERE status = 1 AND (expiry_date >= CURDATE() OR expiry_date IS NULL) LIMIT 4");
    if ($cRes) {
      while ($crow = mysqli_fetch_assoc($cRes)) {
        $headerCoupons[] = $crow;
      }
    }
  }

  // Fetch user favorites
  $favRes = mysqli_query($conn, "SELECT product_id FROM favorites WHERE user_id = '$user_id'");
  if ($favRes) {
    while ($frow = mysqli_fetch_assoc($favRes)) {
      $favIds[] = (int)$frow['product_id'];
    }
  }
}

$current_page = basename($_SERVER['PHP_SELF']); // ✅ ADD KIYA

// Dynamic SEO Configurations
$seoTitle = "Laddoo - Delicious Homemade Sweets & Combos";
$seoDesc = "Order fresh, traditional, and healthy homemade laddoos online. Made with pure ingredients and lots of love. Best prices and fast delivery!";
$isLocal = ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['SERVER_ADDR'] === '127.0.0.1');
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$domainUrl = $scheme . "://" . $_SERVER['HTTP_HOST'];
if ($isLocal) {
  $domainUrl .= "/Laddoo";
}

// Build clean self-referencing canonical URL (strip InfinityFree ?i= bot-check param)
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$parsedUrl = parse_url($requestUri);
$cleanPath = $parsedUrl['path'] ?? '/';
$cleanQueryParams = [];
if (!empty($parsedUrl['query'])) {
  parse_str($parsedUrl['query'], $cleanQueryParams);
  unset($cleanQueryParams['i']);
}
$canonicalUrl = $scheme . "://" . $_SERVER['HTTP_HOST'] . $cleanPath;
if (!empty($cleanQueryParams)) {
  $canonicalUrl .= '?' . http_build_query($cleanQueryParams);
}

// Use an existing PNG asset for Open Graph / Social sharing preview
$seoImage = $domainUrl . "/icons/12736886.png";

switch ($current_page) {
  case 'Myproject.php':
    $seoTitle = "Laddoo Homemade Sweets - Pure, Fresh & Delicious";
    break;
  case 'favorites.php':
    $seoTitle = "My Favorite Taste - Laddoo Store";
    $seoDesc = "View and order your saved favorite homemade sweets and combo packages.";
    break;
  case 'dashboard.php':
    $seoTitle = "User Dashboard - Laddoo Store";
    $seoDesc = "Manage your profile details, active delivery addresses, and track orders.";
    break;
  case 'order_history.php':
    $seoTitle = "My Order History - Laddoo Store";
    $seoDesc = "View your past orders, track current status, and download PDF invoices.";
    break;
  case 'sbsdetail.php':
    $seoTitle = "Season Best Sellers - Laddoo Store";
    $seoDesc = "Explore our highest selling seasonal homemade sweets, freshly prepared.";
    break;
  case 'bcdetail.php':
    $seoTitle = "Delicious Combo Packs - Laddoo Store";
    $seoDesc = "Get the best combo offers on traditional homemade sweets for family and festivals.";
    break;
  case 'hndetail.php':
    $seoTitle = "Healthy & Nutritious Sweets - Laddoo Store";
    $seoDesc = "Traditional sweets packed with nutrition, dry fruits, and healthy fats.";
    break;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($seoTitle); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($seoDesc); ?>">
  <meta name="keywords" content="homemade sweets, laddoos online, healthy sweets, combo packs, traditional sweets">
  <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl); ?>">

  <!-- Open Graph / WhatsApp / Facebook Meta Tags -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl); ?>">
  <meta property="og:title" content="<?php echo htmlspecialchars($seoTitle); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($seoDesc); ?>">
  <meta property="og:image" content="<?php echo htmlspecialchars($seoImage); ?>">

  <!-- Twitter Meta Tags -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo htmlspecialchars($seoTitle); ?>">
  <meta name="twitter:description" content="<?php echo htmlspecialchars($seoDesc); ?>">
  <meta name="twitter:image" content="<?php echo htmlspecialchars($seoImage); ?>">

  <!-- JSON-LD Structured Data Schema -->
  <script type="application/ld+json">
  <?php
  echo json_encode([
    "@context" => "https://schema.org",
    "@graph" => [
      [
        "@type" => "Store",
        "name" => "Laddoo Homemade Sweets",
        "url" => $domainUrl . "/",
        "logo" => $seoImage,
        "image" => $seoImage,
        "description" => $seoDesc
      ],
      [
        "@type" => "WebSite",
        "name" => "Laddoo Store",
        "url" => $domainUrl . "/"
      ]
    ]
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  ?>
  </script>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    /* ========================================================= */
    /* 2 COLLECTION PAGES (Best Combo & Healthy Nutrition) ONLY */
    /* ========================================================= */
    .sbs-btn-group.collection-list-buttons {
      position: absolute !important;
      right: 20px !important;
      top: 50% !important;
      transform: translateY(-50%) !important; /* Perfect vertical center */
      display: flex !important;
      flex-direction: column-reverse !important; /* Stack Favorite (top) above Cart (bottom) */
      align-items: center !important;
      justify-content: center !important;
      gap: 8px !important;
      width: 135px !important;
      margin: 0 !important;
    }

    .sbs-btn-group.collection-list-buttons form {
      flex: none !important;
      width: 100% !important;
      display: block !important;
      margin: 0 !important;
    }

    /* Add to Cart button (matching explore more list view: 135px x 36px) */
    .sbs-btn-group.collection-list-buttons .sbs-cart-btn {
      width: 100% !important;
      height: 36px !important;
      background: #e8ecf4 !important; /* Soft Light Gray-Blue */
      color: #1e293b !important; /* Dark Slate Text */
      border: none !important;
      border-radius: 6px !important;
      font-size: 12.5px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      cursor: pointer !important;
      padding: 0 8px !important;
      box-shadow: none !important;
      transition: background 0.2s ease, transform 0.15s ease-in-out !important;
    }

    .sbs-btn-group.collection-list-buttons .sbs-cart-btn:hover {
      background: #d9e2ec !important; /* Hover state */
    }

    .sbs-btn-group.collection-list-buttons .sbs-cart-btn:disabled {
      background: #cbd5e1 !important;
      color: #94a3b8 !important;
      cursor: not-allowed !important;
    }

    /* Favorite button (matching size: 135px x 36px) */
    .sbs-btn-group.collection-list-buttons .fav-btn.fav-btn-inline {
      width: 135px !important;
      height: 36px !important;
      min-width: 135px !important;
      background: #f1f5f9 !important;
      border: 1px solid #cbd5e1 !important;
      border-radius: 6px !important;
      color: #dc2626 !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-size: 16px !important;
      cursor: pointer !important;
      transition: all 0.2s ease, transform 0.15s ease-in-out !important;
      box-sizing: border-box !important;
    }

    .sbs-btn-group.collection-list-buttons .fav-btn.fav-btn-inline:hover {
      background: #fee2e2 !important;
      border-color: #fca5a5 !important;
    }

    /* Prevent text overlap with buttons in collection list view */
    .product-card .card-content {
      padding-right: 170px !important;
    }

    /* ========================================================= */
    /* GLOBAL BUTTON ANIMATIONS OVERRIDES (Subtle hover scale) */
    /* ========================================================= */
    .cart-btn, .sbs-cart-btn, .fav-btn.fav-btn-inline {
      transition: all 0.2s ease-in-out !important;
    }

    .cart-btn:hover, .sbs-cart-btn:hover, .fav-btn.fav-btn-inline:hover {
      transform: scale(1.03) !important;
    }

    .cart-btn:active, .sbs-cart-btn:active, .fav-btn.fav-btn-inline:active {
      transform: scale(0.97) !important;
    }

    /* ========================================================= */
    /* GENERAL GRID VIEW PRODUCTS LAYOUT OVERRIDES */
    /* ========================================================= */
    .btn-group, .sbs-btn-group:not(.collection-list-buttons) {
      display: flex !important;
      width: 100% !important;
      gap: 8px !important;
      align-items: center !important;
      justify-content: space-between !important;
      margin-top: 10px !important;
      box-sizing: border-box !important;
    }

    /* Make Add to Cart forms flex to take maximum space */
    .btn-group form, .sbs-btn-group:not(.collection-list-buttons) form {
      flex: 1 !important;
      margin: 0 !important;
      display: block !important;
    }

    /* Customize Add to Cart Button style (lighter orange with text and cart icon) */
    .cart-btn, .sbs-btn-group:not(.collection-list-buttons) .sbs-cart-btn {
      width: 100% !important;
      height: 40px !important;
      background: #e8ecf4 !important; /* Soft Light Gray-Blue */
      color: #1e293b !important; /* Dark Slate Text */
      border: none !important;
      border-radius: 8px !important;
      font-weight: 700 !important;
      font-size: 13.5px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 6px !important;
      cursor: pointer !important;
      transition: background 0.2s ease, transform 0.15s ease !important;
      box-sizing: border-box !important;
      padding: 0 10px !important;
    }

    .cart-btn:hover, .sbs-btn-group:not(.collection-list-buttons) .sbs-cart-btn:hover {
      background: #d9e2ec !important; /* Hover state */
    }

    .cart-btn:disabled, .sbs-btn-group:not(.collection-list-buttons) .sbs-cart-btn:disabled {
      background: #cbd5e1 !important;
      color: #94a3b8 !important;
      cursor: not-allowed !important;
    }

    /* Customize Favorite Button style (right aligned, square/round with height matching cart button) */
    .fav-btn.fav-btn-inline {
      width: 40px !important;
      height: 40px !important;
      min-width: 40px !important;
      background: #f1f5f9 !important;
      border: 1px solid #cbd5e1 !important;
      border-radius: 8px !important;
      color: #dc2626 !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-size: 16px !important;
      cursor: pointer !important;
      transition: all 0.2s ease !important;
      box-sizing: border-box !important;
    }

    .fav-btn.fav-btn-inline:hover {
      background: #fee2e2 !important;
      border-color: #fca5a5 !important;
    }

    /* Adjust bottom-row price layout in categories/explore */
    .bottom-row {
      display: block !important; /* Stack price above full-width button row */
      margin-bottom: 8px !important;
    }
    .bottom-row .price {
      font-size: 17px !important;
      font-weight: 700 !important;
      color: #f57c00 !important;
      margin-bottom: 8px !important;
    }

    /* List View Overrides (For Category & Explore Pages in List View Mode) */
    .container-box.list-view .btn-group {
      position: absolute !important;
      right: 20px !important;
      top: 50% !important;
      transform: translateY(-50%) !important; /* Perfect vertical center */
      display: flex !important;
      flex-direction: column-reverse !important; /* Stack Favorite (top) above Add to Cart (bottom) */
      align-items: center !important;
      justify-content: center !important;
      gap: 8px !important;
      width: 135px !important;
      margin: 0 !important;
    }

    .container-box.list-view .btn-group form {
      flex: none !important;
      width: 100% !important;
      display: block !important;
      margin: 0 !important;
    }

    .container-box.list-view .cart-btn {
      width: 100% !important; /* Matches 135px width of parent */
      height: 36px !important;
      font-size: 12.5px !important;
      border-radius: 6px !important;
      padding: 0 8px !important;
    }

    /* Favorite button same size as cart button! */
    .container-box.list-view .fav-btn.fav-btn-inline {
      width: 135px !important; /* Matches 135px width of cart button */
      height: 36px !important;
      min-width: 135px !important;
      border-radius: 6px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
    }

    /* Prevent text overlap with buttons in list view */
    .container-box.list-view .card-content {
      padding-right: 170px !important;
    }

    /* Adjust price container in list view */
    .container-box.list-view .bottom-row {
      display: block !important;
      width: 100% !important;
      margin-top: auto !important;
      margin-bottom: 0 !important;
    }
    .container-box.list-view .bottom-row .price {
      margin-bottom: 0 !important;
    }

    /* Explore More & Category Grid Card Image styling to match Homepage Box style */
    .container-box:not(.list-view) .card-box {
      padding: 15px !important;
      background: #ffffff !important;
      border: 1px solid #e2e8f0 !important;
      border-radius: 10px !important;
      box-sizing: border-box !important;
    }

    .container-box:not(.list-view) .card-box img {
      width: 100% !important;
      height: 265px !important; /* Matches homepage height */
      object-fit: cover !important;
      border-radius: 8px !important;
    }

    .container-box:not(.list-view) .card-content {
      padding: 12px 0 0 0 !important; /* No side padding needed due to card-box padding */
    }

    /* Global Price Color override to light green */
    .price, .sbs-price, .product-card .price, .product-item .sbs-price {
      color: #388e3c !important; /* Premium light green */
    }

    /* Increase width of explore more/categories Grid view cards */
    #productsContainer:not(.list-view) {
      grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)) !important;
      max-width: 1300px !important;
    }

    /* Active toggler state style */
    .toggle-btn.active {
      background: #e8ecf4 !important;
      color: #1e293b !important;
      border-color: #e8ecf4 !important;
    }

    /* Responsive adjustments for list-view layouts on mobile */
    @media (max-width: 768px) {
      .container-box.list-view .btn-group,
      .sbs-btn-group.collection-list-buttons {
        position: static !important;
        transform: none !important;
        width: 100% !important;
        flex-direction: row !important;
        justify-content: center !important;
        gap: 12px !important;
        margin-top: 15px !important;
      }
      .container-box.list-view .btn-group form,
      .sbs-btn-group.collection-list-buttons form {
        width: auto !important;
      }
      .container-box.list-view .card-content,
      .product-card .card-content {
        padding-right: 20px !important; /* Restore normal padding */
      }
    }
  </style>
  <link rel="stylesheet" href="assets/css/header.css">
  <!-- 🔥 ADD ONLY (NO DELETE) -->
  <style>
    .profile-highlight {
      border: 2px solid #ffca28;
      transition: 0.3s;
    }

    .profile-highlight:hover {
      transform: scale(1.1);
      box-shadow: 0 0 10px rgba(255, 202, 40, 1);
    }

    /* Ensuring card boxes support absolute heart overlays & pointer cursor */
    .box,
    .card-box,
    .product-card {
      position: relative !important;
      cursor: pointer;
    }

    /* Floating Heart overlay */
    .fav-btn {
      position: absolute;
      top: 15px;
      right: 15px;
      background: rgba(255, 255, 255, 0.9);
      border: none;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.2s ease-in-out;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
      z-index: 10;
      padding: 0;
    }

    /* Inline Favorites Button for lists next to cart */
    .fav-btn-inline {
      position: static !important;
      border: 1px solid #ccc !important;
      border-radius: 5px !important;
      width: 38px !important;
      height: 36px !important;
      box-shadow: none !important;
      background: #fff !important;
    }

    .fav-btn-inline:hover {
      background: #f8fafc !important;
      border-color: #cbd5e1 !important;
    }

    .fav-btn i.bi-heart-fill {
      color: #dc3545 !important;
      font-size: 18px;
    }

    .fav-btn i.bi-heart {
      color: #64748b;
      font-size: 18px;
    }

    .fav-btn:hover {
      background: #ffffff;
      transform: scale(1.12);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.12);
    }
  </style>
</head>
<body>
  <!-- HEADER -->
  <div class="header">
    <div class="logo">
      <h1><span class="highlight">LADDOO </span><small>Home Made</small></h1>
      <p>Make Your Mood, Just Sweet</p>
    </div>
    <!-- SEARCH -->
    <div class="search-box">
      <input type="text" id="search" placeholder="Search your taste here..." autocomplete="off">
      <img src="https://img.icons8.com/color/48/search--v1.png" class="search-icon" id="search-icon-btn" alt="Search">
      <div id="suggestions"></div>
    </div>
    <!-- ICONS -->
    <div class="icons">
      <!-- ✅ ADD KIYA: HOME -->
      <a href="Myproject.php" class="icon-link">Home</a>
      <!-- ✅ ADD KIYA: FAVORITES -->
      <a href="favorites.php" class="icon-link">Favorites</a>
      <?php if (isset($_SESSION['user_id']) && isset($user) && (int)$user['has_spun'] === 0) { ?>
        <a href="#" class="icon-link text-warning fw-bold" data-bs-toggle="modal" data-bs-target="#spinWheelModal" style="color: #ea580c !important;">
          🎁 Spin Wheel
        </a>
      <?php } ?>
      <!-- ✅ ADD KIYA: COLLECTION -->
      <div class="dropdown">
        <a href="#" class="icon-link">Collections ▾</a>
        <div class="dropdown-menu-custom">
          <a href="sbsdetail.php">Season best sellers</a>
          <a href="msdetail.php">Makar Sankranti & Lohri</a>
          <a href="bcdetail.php">Best Combo</a>
          <a href="rbcdetail.php">Raksha Bandhan</a>
          <a href="dsdetail.php">Diwali Special</a>
          <a href="hndetail.php">Healthy & Nutritions</a>
        </div>
      </div>
      <?php if (isset($_SESSION['user_name'])) { ?>
        <div style="display:flex;align-items:center;">
          <div style="display:flex;align-items:center;gap:15px;">
            <!-- ❌ Welcome REMOVED -->
            <!-- <span class="welcome-text">Welcome, <?php echo $_SESSION['user_name']; ?></span> -->
            <!-- Logout -->
            <a href="logout.php" class="icon-link">
              <span>Logout</span>
            </a>
            <!-- Cart (MOVED INSIDE) -->
            <div class="cart-container" onclick="goToCart()">
              🛒<span id="cart-count"></span>
            </div>
             <!-- Profile Image (LAST) -->
            <a href="dashboard.php" class="icon-link">
              <?php
              $img = !empty($user['image']) ? $user['image'] : '';
              $gender = !empty($user['gender']) ? $user['gender'] : '';
              $path = "uploads/user_image/" . $img;
              $realPath = __DIR__ . "/../" . $path;

              if (!empty($img) && file_exists($realPath)) {
                $version = filemtime($realPath);
                $avatarUrl = $path . "?v=" . $version;
              } else {
                if (strcasecmp($gender, 'Male') === 0) {
                  $avatarUrl = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='50' fill='%23bae6fd'/><circle cx='50' cy='37' r='18' fill='%230284c7'/><path d='M50 60c-18 0-30 11-30 27h60c0-16-12-27-30-27z' fill='%230284c7'/><path d='M32 37c0-12 10-18 18-18s18 6 18 18c0 1-1 2-2 2h-32c-1 0-2-1-2-2z' fill='%230369a1'/></svg>";
                } elseif (strcasecmp($gender, 'Female') === 0) {
                  $avatarUrl = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='50' fill='%23fbcfe8'/><circle cx='50' cy='37' r='17' fill='%23db2777'/><path d='M50 59c-16 0-27 10-27 25h54c0-15-11-25-27-25z' fill='%23db2777'/><path d='M32 37c0-8 6-17 18-17s18 9 18 17c0 8 0 14-4 14s-4-6-4-6s-4 4-10 4s-10-4-10-4s0 6-4 6s-4-6-4-14z' fill='%239d174d'/></svg>";
                } else {
                  $avatarUrl = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='50' fill='%23e2e8f0'/><circle cx='50' cy='37' r='20' fill='%2394a3b8'/><path d='M50 62c-20 0-33 12-33 30h66c0-18-13-30-33-30z' fill='%2394a3b8'/></svg>";
                }
              }
              ?>
              <img src="<?php echo $avatarUrl; ?>"
                class="profile-highlight"
                style="width:45px;height:45px;border-radius:50%;object-fit:cover;">
            </a>
          </div>
        </div>
      <?php } else { ?>
        <a href="#" class="icon-link login-trigger-btn" data-bs-toggle="modal" data-bs-target="#loginSignupModal">
          <span>Login</span>
        </a>
        <a href="#" class="icon-link signup-trigger-btn" data-bs-toggle="modal" data-bs-target="#loginSignupModal">
          <span>Create Account</span>
        </a>
      <?php } ?>
    </div>
  </div>
  <?php if ($user && !empty($user['address'])) { ?>
    <div class="address-bar">
      📍Deliver to: <?php echo $user['address']; ?>
    </div>
  <?php } ?>
  <!-- MARQUEE -->
  <header>
    <p class="p1">
      <marquee behavior="alternate" scrollamount="1">
        Summer Special OFFER! Flat 10% Discount on First Order of Rs.799/ Free Shipping on Order Above Rs. 1499/-
      </marquee>
    </p>
  </header>
  <!-- SEARCH SCRIPT -->
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      // Native HTML5 Geolocation API requester
      console.log("Checking Geolocation...");
      if (!sessionStorage.getItem('geolocation_requested')) {
        console.log("sessionStorage 'geolocation_requested' is not set. Proceeding...");
        if (navigator.geolocation) {
          console.log("navigator.geolocation is supported. Requesting position...");
          navigator.geolocation.getCurrentPosition((position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            console.log("Success! Coordinates obtained:", lat, lng);

            // Send coordinates to server via fetch
            console.log("Sending fetch request to save_geolocation.php...");
            fetch('save_geolocation.php', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json'
              },
              body: JSON.stringify({ latitude: lat, longitude: lng })
            })
            .then(res => {
              console.log("Response status received:", res.status);
              return res.json();
            })
            .then(data => {
              console.log("Response data received:", data);
              if (data.status === 'success') {
                sessionStorage.setItem('geolocation_requested', 'true');
                console.log("sessionStorage set to true successfully!");
              }
            })
            .catch(err => console.error("Error saving geolocation:", err));
          }, (error) => {
            console.warn("Geolocation error callback triggered. Code:", error.code, "Message:", error.message);
            // User denied or error occurred, prevent asking again in this session
            sessionStorage.setItem('geolocation_requested', 'true');
          });
        } else {
          console.warn("navigator.geolocation is not supported by this browser.");
        }
      } else {
        console.log("sessionStorage 'geolocation_requested' is already true. Skipping prompt.");
      }

      // Login link action
      document.querySelectorAll('.login-trigger-btn').forEach(btn => {
        btn.addEventListener('click', function() {
          const modalEl = document.getElementById("loginSignupModal");
          if (modalEl) {
            const loginTabBtn = modalEl.querySelector('.nav-link[data-bs-target="#loginTab"]');
            if (loginTabBtn) {
              const tab = new bootstrap.Tab(loginTabBtn);
              tab.show();
            }
          }
        });
      });

      // Create Account link action
      document.querySelectorAll('.signup-trigger-btn').forEach(btn => {
        btn.addEventListener('click', function() {
          const modalEl = document.getElementById("loginSignupModal");
          if (modalEl) {
            const signupTabBtn = modalEl.querySelector('.nav-link[data-bs-target="#signupTab"]');
            if (signupTabBtn) {
              const tab = new bootstrap.Tab(signupTabBtn);
              tab.show();
            }
          }
        });
      });

      const searchInput = document.querySelector("#search");
      const suggestionsBox = document.querySelector("#suggestions");
      const searchIconBtn = document.querySelector("#search-icon-btn");

      if (!searchInput || !suggestionsBox) return;

      if (searchIconBtn) {
        searchIconBtn.addEventListener("click", function(e) {
          let isMobile = window.innerWidth <= 480;
          let searchBox = document.querySelector(".search-box");
          let query = searchInput.value.trim();

          if (isMobile) {
            if (!searchBox.classList.contains("active")) {
              e.preventDefault();
              searchBox.classList.add("active");
              searchInput.focus();
              return;
            }
          }

          if (query !== "") {
            window.location.href = "search_results.php?q=" + encodeURIComponent(query);
          }
        });
      }

      let debounceTimer = null;

      searchInput.addEventListener("keyup", function(e) {

        let query = this.value.trim();

        if (e.key === "Enter") {
          window.location.href = "search_results.php?q=" + encodeURIComponent(query);
          return;
        }

        clearTimeout(debounceTimer);

        if (query === "") {
          suggestionsBox.style.display = "none";
          return;
        }

        debounceTimer = setTimeout(() => {
          fetch("search.php?q=" + encodeURIComponent(query))
            .then(res => res.json())
            .then(data => {

              suggestionsBox.innerHTML = "";

              if (data.length === 0) {
                suggestionsBox.style.display = "none";
                return;
              }

              suggestionsBox.style.display = "block";

              data.forEach(product => {
                let div = document.createElement("div");
                div.classList.add("suggestion-item");

                div.innerHTML = `
                  <img src="${product.image}" width="36" height="36" style="object-fit:cover;">
                  <span>${product.name}</span>
                  <span style="margin-left:auto; color:#888;">₹${product.price}</span>
                `;

                div.onclick = () => {
                  window.location.href = "product.php?id=" + product.id;
                };

                suggestionsBox.appendChild(div);
              });
            })
            .catch(() => {
              suggestionsBox.style.display = "none";
            });
        }, 200);
      });

      document.addEventListener("click", function(e) {
        if (!document.querySelector(".search-box").contains(e.target)) {
          suggestionsBox.style.display = "none";
          document.querySelector(".search-box").classList.remove("active");
        }
      });
    });
  </script>
  <!-- CART SCRIPT -->
  <script>
    function updateCartCount() {

      fetch("/Laddoo/get-cart-count.php")
        .then(res => res.text())
        .then(count => {

          let countElement = document.getElementById("cart-count");
          if (!countElement) return;

          let isLoggedIn = <?php echo isset($_SESSION['user_name']) ? 'true' : 'false'; ?>;

          if (!isLoggedIn || count == 0) {
            countElement.style.display = "none";
            return;
          }

          countElement.style.display = "inline";
          countElement.innerText = count;
        })
        .catch(err => {
          console.log("Cart count error:", err);
        });
    }

    function goToCart() {
      window.location.href = "/Laddoo/cart.php";
    }

    // Page load
    document.addEventListener("DOMContentLoaded", updateCartCount);

    // Tab switch / back
    window.addEventListener("focus", updateCartCount);
    window.addEventListener("pageshow", updateCartCount);

    // Global Favorites & Product Card Event Delegation
    document.addEventListener("DOMContentLoaded", () => {
      // Make product cards clickable globally
      document.addEventListener("click", function(e) {
        const card = e.target.closest(".box, .card-box, .product-card");
        if (!card) return;

        // If clicked on an interactive element (button, link, input, form), let its default action happen
        if (e.target.closest("button") || e.target.closest("a") || e.target.closest("input") || e.target.closest("form") || e.target.closest(".fav-btn")) {
          return;
        }

        // Find the product details link
        const link = card.querySelector('a[href^="product.php?id="]');
        if (link) {
          window.location.href = link.getAttribute("href");
        } else {
          // Fallback to cart button data-id or hidden input value
          const cartBtn = card.querySelector("[data-id]");
          const idInput = card.querySelector('input[name="product_id"]');
          const productId = cartBtn ? cartBtn.getAttribute("data-id") : (idInput ? idInput.value : null);
          if (productId) {
            window.location.href = `product.php?id=${productId}`;
          }
        }
      });

      document.addEventListener("click", function(e) {
        const btn = e.target.closest(".fav-btn");
        if (btn) {
          e.preventDefault();
          e.stopPropagation();
          const productId = btn.dataset.id;

          const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
          if (!isLoggedIn) {
            const modalEl = document.getElementById("loginSignupModal");
            if (modalEl) {
              const modal = new bootstrap.Modal(modalEl);
              modal.show();
            } else {
              window.location.href = "login.php";
            }
            return;
          }

          fetch("toggle_favorite.php", {
              method: "POST",
              headers: {
                "Content-Type": "application/x-www-form-urlencoded"
              },
              body: "product_id=" + productId
            })
            .then(res => res.json())
            .then(data => {
              if (data.status === "added") {
                const icon = btn.querySelector("i");
                icon.className = "bi bi-heart-fill";
                btn.setAttribute("title", "Remove from Favorites");
              } else if (data.status === "removed") {
                const icon = btn.querySelector("i");
                icon.className = "bi bi-heart";
                btn.setAttribute("title", "Add to Favorites");

                if (window.location.pathname.endsWith("favorites.php")) {
                  window.location.reload();
                }
              }
            })
            .catch(err => console.error("Error toggling favorite:", err));
        }
      });
    });
  </script>
  <?php if (isset($_SESSION['user_id']) && isset($user) && (int)$user['has_spun'] === 0) { ?>
    <!-- Spin Wheel Modal -->
    <div class="modal fade" id="spinWheelModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center border-0 shadow-lg" style="background: radial-gradient(circle, #fffbeb, #fff7ed); border-radius: 20px; overflow: hidden;">
          <div class="modal-header border-0 bg-warning text-dark py-3 justify-content-center position-relative" style="background: linear-gradient(135deg, #fbbf24, #f59e0b) !important;">
            <h4 class="modal-title font-monospace fw-bold text-uppercase tracking-wider m-0">🎁 Spin & Win Offer 🎁</h4>
            <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Close" id="headerCloseSpinBtn" style="filter: brightness(0.2);"></button>
          </div>
          <div class="modal-body p-4 d-flex flex-column align-items-center">
            <p id="spinInstruction" class="text-muted mb-4 fs-6">Spin the wheel to unlock your exclusive welcome discount coupon!</p>
            <!-- Wheel Wrapper -->
            <div class="position-relative d-flex justify-content-center align-items-center my-3" style="width: 320px; height: 320px;">
              <!-- Pointer Arrow -->
              <div class="position-absolute" style="top: -15px; z-index: 10; font-size: 32px; color: #dc2626; filter: drop-shadow(0px 2px 4px rgba(0,0,0,0.2));">
                <i class="bi bi-caret-down-fill"></i>
              </div>
              <!-- Canvas -->
              <canvas id="wheelCanvas" width="320" height="320" style="border: 6px solid #fbbf24; border-radius: 50%; box-shadow: 0 8px 24px rgba(0,0,0,0.15), inset 0 0 20px rgba(0,0,0,0.15); background: #ffffff;"></canvas>
            </div>
            <!-- Spin Button -->
            <button id="spinBtn" class="btn btn-lg btn-primary px-5 py-3 fw-bold text-uppercase border-0 shadow" style="background: linear-gradient(135deg, #f97316, #ea580c); border-radius: 30px; letter-spacing: 1px; transition: 0.3s; margin-top: 15px;">
              Spin Now! <i class="bi bi-arrow-repeat ms-1"></i>
            </button>
            <button type="button" id="skipSpinBtn" class="btn btn-link text-muted mt-2 text-decoration-none" data-bs-dismiss="modal" style="font-size: 13px;">
              Maybe Later
            </button>
            <!-- Result Container (Hidden Initially) -->
            <div id="spinResult" class="mt-4 p-3 w-100 rounded-3 d-none animate-pulse" style="border: 2px dashed #fbbf24; background: #fffdf5;">
              <h5 id="resultTitle" class="fw-bold mb-2"></h5>
              <p id="resultText" class="text-muted m-0"></p>
              <button type="button" class="btn btn-secondary mt-3 px-4 py-2" data-bs-dismiss="modal" id="closeSpinBtn" style="border-radius: 8px;">
                Claim & Continue
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <style>
      @keyframes pulse-success {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
      }
      .animate-pulse {
        animation: pulse-success 2s infinite ease-in-out;
      }
    </style>
    <script>
      document.addEventListener("DOMContentLoaded", () => {
        const spinModalEl = document.getElementById('spinWheelModal');
        if (spinModalEl) {
          // If modal is shown (either manually or automatically), set flag to stop further auto-popups
          spinModalEl.addEventListener('show.bs.modal', () => {
            sessionStorage.setItem('spin_wheel_auto_shown', 'true');
          });
        }

        // Auto-show spin wheel modal after 6 seconds delay, only once per session
        if (!sessionStorage.getItem('spin_wheel_auto_shown')) {
          setTimeout(() => {
            if (!sessionStorage.getItem('spin_wheel_auto_shown') && spinModalEl) {
              const spinModal = new bootstrap.Modal(spinModalEl, {
                backdrop: 'static',
                keyboard: false
              });
              spinModal.show();
            }
          }, 6000); // 6 seconds delay
        }

        const activeCoupons = <?php echo json_encode($headerCoupons); ?>;
        const defaultCoupons = [
          { code: 'NEWUSER20' },
          { code: 'WELCOME10' },
          { code: 'NEWUSER20' },
          { code: 'WELCOME10' }
        ];

        const labels = [];
        for (let i = 0; i < 8; i++) {
          if (i % 2 === 0) {
            const cIdx = i / 2;
            const c = activeCoupons[cIdx] || activeCoupons[0] || defaultCoupons[cIdx];
            labels.push(c.code);
          } else {
            labels.push("Try Again");
          }
        }

        const canvas = document.getElementById('wheelCanvas');
        const ctx = canvas.getContext('2d');
        const segmentsCount = 8;
        const segmentAngle = 2 * Math.PI / segmentsCount;
        let currentAngle = 0;

        function drawWheel(angle) {
          ctx.clearRect(0, 0, canvas.width, canvas.height);
          const radius = canvas.width / 2;
          ctx.save();
          ctx.translate(radius, radius);
          ctx.rotate(angle);

          // Curated alternating theme colors (4 orange/yellow tones, 4 slate grey tones)
          const colors = ["#f97316", "#1e293b", "#f59e0b", "#1e293b", "#fbbf24", "#1e293b", "#ffbf69", "#1e293b"];

          for (let i = 0; i < segmentsCount; i++) {
            ctx.beginPath();
            ctx.moveTo(0, 0);
            ctx.arc(0, 0, radius, i * segmentAngle, (i + 1) * segmentAngle);
            ctx.closePath();
            ctx.fillStyle = colors[i];
            ctx.fill();

            // Text label
            ctx.save();
            ctx.rotate(i * segmentAngle + segmentAngle / 2);
            ctx.textAlign = "right";
            ctx.fillStyle = (colors[i] === "#1e293b") ? "#ffffff" : "#1e293b";
            ctx.font = "bold 13px Arial, sans-serif";
            ctx.fillText(labels[i], radius - 25, 5);
            ctx.restore();
          }
          ctx.restore();

          // Draw inner cap pin
          ctx.beginPath();
          ctx.arc(radius, radius, 28, 0, 2 * Math.PI);
          ctx.fillStyle = "#ffffff";
          ctx.shadowBlur = 8;
          ctx.shadowColor = "rgba(0,0,0,0.15)";
          ctx.fill();
          ctx.shadowBlur = 0;

          ctx.beginPath();
          ctx.arc(radius, radius, 14, 0, 2 * Math.PI);
          ctx.fillStyle = "#fbbf24";
          ctx.fill();
        }

        // Initial wheel draw
        drawWheel(0);

        // Reload page on claiming coupon to update layout states
        document.getElementById('closeSpinBtn').addEventListener('click', () => {
          location.reload();
        });

        let isSpinning = false;
        const spinBtn = document.getElementById('spinBtn');

        spinBtn.addEventListener('click', () => {
          if (isSpinning) return;
          isSpinning = true;
          spinBtn.disabled = true;
          spinBtn.style.opacity = '0.5';

          // Hide close controls during active spin animation
          document.getElementById('headerCloseSpinBtn').classList.add('d-none');
          document.getElementById('skipSpinBtn').classList.add('d-none');

          // Fetch spin outcome from server securely
          fetch('spin_wheel.php', { method: 'POST' })
            .then(res => res.json())
            .then(data => {
              if (!data.success) {
                alert(data.message || 'Error occurred.');
                isSpinning = false;
                spinBtn.disabled = false;
                spinBtn.style.opacity = '1';
                return;
              }

              const winningIndex = data.winning_index;
              const targetOffsetAngle = -Math.PI/2 - (winningIndex * segmentAngle + segmentAngle / 2);
              const fullRotations = 8;
              const finalAngle = (2 * Math.PI * fullRotations) + targetOffsetAngle;

              const duration = 4000; // 4 seconds spin
              const startTimestamp = performance.now();

              function animate(now) {
                const elapsed = now - startTimestamp;
                const progress = Math.min(elapsed / duration, 1);
                const easeOut = 1 - Math.pow(1 - progress, 3);
                currentAngle = easeOut * finalAngle;

                drawWheel(currentAngle);

                if (progress < 1) {
                  requestAnimationFrame(animate);
                } else {
                  isSpinning = false;
                  spinBtn.classList.add('d-none');
                  document.getElementById('spinInstruction').classList.add('d-none');

                  const resultContainer = document.getElementById('spinResult');
                  const resultTitle = document.getElementById('resultTitle');
                  const resultText = document.getElementById('resultText');

                  resultContainer.classList.remove('d-none');

                  if (data.prize_type === 'coupon') {
                    resultTitle.className = "fw-bold text-success mb-2";
                    resultTitle.innerHTML = `<i class="bi bi-patch-check-fill"></i> Congratulations! You Won!`;
                    resultText.innerHTML = `You won code <strong>${data.prize_name}</strong> giving <strong>${parseFloat(data.discount)}${data.discount_type === 'percentage' ? '%' : ' Rs.'} Off</strong>!<br><span class="text-danger small"><i class="bi bi-clock-history"></i> Expires in 24 Hours (${data.expires_at})</span>`;
                  } else {
                    resultTitle.className = "fw-bold text-secondary mb-2";
                    resultTitle.innerHTML = `<i class="bi bi-emoji-smile"></i> Better Luck Next Time!`;
                    resultText.innerHTML = `No coupons were won this time. Enjoy browsing our wide range of premium Laddoos!`;
                  }
                }
              }

              requestAnimationFrame(animate);
            })
            .catch(err => {
              console.error('Error during spin:', err);
              isSpinning = false;
              spinBtn.disabled = false;
              spinBtn.style.opacity = '1';
            });
        });
      });
    </script>
  <?php } ?>
  <!-- LOGIN / SIGNUP POPUP -->
  <?php if (!isset($_SESSION['user_id'])) { ?>
  <div class="modal fade" id="loginSignupModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">Welcome to Online Sweets & Dry Fruit Store 🍬</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <!-- TABS -->
          <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
              <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#loginTab">Login</button>
            </li>
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#signupTab">Sign Up</button>
            </li>
          </ul>
          <!-- TAB CONTENT -->
          <div class="tab-content">
            <!-- LOGIN -->
            <div class="tab-pane fade show active" id="loginTab">
              <form action="login.php" method="post">
                <input class="form-control mb-3" type="email" name="email" placeholder="Email" required autocomplete="username">
                <input class="form-control mb-3" type="password" name="password" placeholder="Password" required autocomplete="current-password">
                <div class="text-end mb-3" style="margin-top: -10px;">
                  <a href="forgot_password.php" style="text-decoration: none; color: #ff6f00; font-size: 0.88rem;">Forgot Password?</a>
                </div>
                <button class="btn btn-success w-100" name="login">Login</button>
              </form>
            </div>
            <!-- SIGNUP -->
            <div class="tab-pane fade" id="signupTab">
              <form action="register.php" method="post">
                <input class="form-control mb-3" name="name" placeholder="Full Name" required autocomplete="name">
                <input class="form-control mb-3" type="email" name="email" placeholder="Email" required autocomplete="email">
                <input class="form-control mb-3" name="mobile" placeholder="Mobile Number" required autocomplete="tel">
                <input class="form-control mb-3" type="password" name="password" placeholder="Password" required autocomplete="new-password">
                <div class="form-check mb-3 text-start">
                  <input class="form-check-input" type="checkbox" name="dpdp_consent" value="1" id="modalDpdpConsent" required>
                  <label class="form-check-label small text-muted" for="modalDpdpConsent">
                    I agree to the <a href="privacy_policy.php" target="_blank">Privacy Policy</a> &amp; consent to data processing under DPDP Act 2023.
                  </label>
                </div>
                <button class="btn btn-primary w-100" name="register">Create Account</button>
              </form>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <small class="text-muted">Login to enjoy sweets & dry fruits 😋</small>
        </div>
      </div>
    </div>
  </div>
  <?php } ?>
</body>
</html>