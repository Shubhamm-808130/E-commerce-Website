<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laddoo</title>

  <!-- CSS -->
  <link rel="stylesheet" href="assets/css/myprojectstyle.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* HEADER FLEX (same look maintain) */
    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: nowrap;
      gap: 15px;
    }

    /* LOGO */
    .logo {
      flex-shrink: 0;
      /* shrink nahi hoga */
    }


    /* SEARCH RESPONSIVE */
    .search-box {
      display: flex;
      justify-content: center;
      flex: 0 1 auto;
      align-items: center;
    }

    .search-bar {
      width: 220px;
      padding: 6px 10px;
      border-radius: 20px;
      border: 1px solid #ccc;
      transition: 0.3s;
    }

    /* SEARCH ICON (hidden by default) */
    .search-icon {
      display: flex;
      font-size: 18px;
      cursor: pointer;
    }

    /* RIGHT SIDE ALIGN */
    .icons {
      display: flex;
      align-items: center;
      gap: 15px;
      flex-shrink: 0;
      white-space: nowrap;
    }

    /* NAV LINKS */
    .icon-link {
      text-decoration: none;
      color: #333;
    }

    /* DROPDOWN */
    .dropdown {
      position: relative;
    }

    .dropdown-menu-custom {
      display: none;
      position: absolute;
      top: 25px;
      left: 0;
      background: #fff;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      border-radius: 5px;
      min-width: 160px;
      z-index: 100;
    }

    .dropdown-menu-custom a {
      display: block;
      padding: 8px 12px;
      color: #333;
      text-decoration: none;
    }

    .dropdown-menu-custom a:hover {
      background: #f5f5f5;
    }

    .dropdown:hover .dropdown-menu-custom {
      display: block;
    }

    /* RESPONSIVE SEARCH */
    /* ===== TABLET ===== */
    @media(max-width: 992px) {
      .search-bar {
        width: 160px;
        /* smooth shrink */
      }
    }

    /* ===== MOBILE ===== */
    @media(max-width: 768px) {
      .search-bar {
        display: none;
        /* hide completely */
      }

      .search-icon {
        display: block;
        /* show icon */
      }
    }
  </style>
</head>

<body>

  <!-- HEADER -->
  <div class="header">

    <!-- LOGO -->
    <div class="logo">
      <h1><span class="highlight">LADDOO </span><small>Home Made</small></h1>
      <p>Make Your Mood, Just Sweet</p>
    </div>

    <!-- SEARCH -->
    <div class="search-box">
      <input type="text" placeholder="Search sweets & dry fruits..." class="search-bar">
      <span class="search-icon">🔍</span>
    </div>

    <!-- RIGHT SIDE -->
    <div class="icons">

      <!-- NEW: HOME -->
      <a href="Myproject.php" class="icon-link">
        <span>Home</span>
      </a>

      <!-- NEW: COLLECTION DROPDOWN -->
      <div class="dropdown">
        <a href="#" class="icon-link">
          <span>Collections ▾</span>
        </a>

        <div class="dropdown-menu-custom">
          <a href="sbsdetail.php">Season
            best sellers
          </a>
          <a href="msdetail.php">Makar Sankranti & Lohri</a>
          <a href="bcdetail.php">Best Combo</a>
          <a href="rbcdetail.php">Raksha Bandhan</a>
          <a href="dsdetail.php">Diwali Special</a>
          <a href="hndetail.php">Healthy & Nutritions</a>
        </div>
      </div>

      <!-- EXISTING USER -->
      <?php if (isset($_SESSION['user_name'])) { ?>
        <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
        <a href="logout.php" class="icon-link">
          <span>Logout</span>
        </a>
      <?php } else { ?>
        <a href="#" class="icon-link" data-bs-toggle="modal" data-bs-target="#loginSignupModal">
          <span>Login</span>
        </a>
        <a href="#" class="icon-link" data-bs-toggle="modal" data-bs-target="#loginSignupModal">
          <span>Create Account</span>
        </a>
      <?php } ?>

      <!-- CART -->
      <a href="#" class="icon-link">
        <span>Cart</span>
      </a>

    </div>
  </div>

</body>

</html>