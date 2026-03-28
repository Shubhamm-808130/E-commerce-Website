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
</head>

<body>

  <!-- HEADER -->
  <div class="header">
    <div class="logo">
      <h1><span class="highlight">LADDOO </span><small>Home Made</small></h1>
      <p>Make Your Mood, Just Sweet</p>
    </div>

    <div class="search-box">
      <input type="text" placeholder="Search your taste here...">
      <button><i class="fas fa-search"></i></button>
    </div>

    <div class="icons">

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

      <a href="#" class="icon-link">
        <span>Cart</span>
      </a>
    </div>
  </div>


  <header>
    <p class="p1">
      <marquee behavior="alternate" scrollamount="1">
        Summer Special OFFER! Flat 10% Discount on First Order of Rs.799/ Free Shipping on Order Above Rs. 1499/-
      </marquee>
    </p>
  </header>
