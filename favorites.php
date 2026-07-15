<?php
include("includes/header.php");
if (!isset($conn)) {
  require_once __DIR__ . '/config/db.php';
}

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>My Favorites - Laddoo</title>
  <link rel="stylesheet" href="assets/css/footer.css">
  <link rel="stylesheet" href="assets/css/favorite_style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>

  <!-- HERO BANNER -->
  <div class="hero">
    <div>
      <h1>My Favorites</h1>
      <p>Your Personal Collection of Sweet Delights</p>
    </div>
  </div>

  <?php
  // Query all favorited products of the user
  $query = "SELECT p.* FROM products p INNER JOIN favorites f ON p.id = f.product_id WHERE f.user_id = $user_id AND p.status = 1 ORDER BY f.created_at DESC";
  $result = $conn->query($query);

  if ($result && $result->num_rows > 0):
  ?>
    <!-- PRODUCTS CONTROLLER -->
    <div class="container-box list-view" id="productsContainer">
      <?php
      while ($product = $result->fetch_assoc()):
        $image = "Admin/uploads/" . $product['image'];
        $price = (!empty($product['offer_price']) && $product['offer_price'] > 0) ? $product['offer_price'] : $product['price'];
        $outOfStock = ($product['stock'] <= 0);

        $displayName = htmlspecialchars($product['name']);
        if ($product['id'] == 97) {
          $displayName = "Peanuts Premium";
        } elseif ($product['id'] == 93) {
          $displayName = "Cashew 500gm";
        } elseif ($product['id'] == 103) {
          $displayName = "Almond 500gm";
        }
      ?>
        <div class="card-box">
          <img src="<?php echo $image; ?>" alt="<?php echo $displayName; ?>">
          <div class="card-content">
            <h5><?php echo $displayName; ?></h5>
            <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>

            <div class="bottom-row">
              <div class="price">₹<?php echo $price; ?></div>

              <div class="btn-group">
                <?php if ($outOfStock): ?>
                  <span class="stock">Out of Stock</span>
                <?php endif; ?>

                <!-- BUY NOW -->
                <a href="product.php?id=<?php echo $product['id']; ?>" style="text-decoration:none;">
                  <button class="buy-btn" <?php if ($outOfStock) echo 'disabled'; ?>>
                    Buy
                  </button>
                </a>

                <!-- ADD TO CART -->
                <button class="cart-btn" data-id="<?php echo $product['id']; ?>" <?php if ($outOfStock) echo 'disabled'; ?>>
                  🛒
                </button>

                <!-- FAVORITE -->
                <button class="fav-btn fav-btn-inline" data-id="<?php echo $product['id']; ?>" title="Remove from Favorites">
                  <i class="bi bi-heart-fill"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <!-- BEAUTIFUL EMPTY STATE -->
    <div style="text-align: center; padding: 80px 20px; max-width: 600px; margin: 40px auto; background: #fff; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.04);">
      <div style="font-size: 80px; margin-bottom: 20px; color: #f43f5e; animation: pulse 2.5s infinite; display: inline-block;">❤️</div>
      <h3 style="font-weight: 700; color: #0f172a; margin-bottom: 10px; font-size: 24px;">Your Favorites list is empty!</h3>
      <p style="color: #64748b; font-size: 1rem; margin-bottom: 30px; line-height: 1.6;">Add items you like to your favorites list so you can easily purchase them in the future.</p>
      <a href="Exploremore_page.php" style="background: linear-gradient(135deg, #ff7a18, #ffaf40); color: #fff; text-decoration: none; padding: 14px 35px; border-radius: 8px; font-weight: 600; display: inline-block; box-shadow: 0 4px 12px rgba(255,122,24,0.2); transition: transform 0.2s ease;">
        Start Shopping
      </a>
    </div>
  <?php endif; ?>

  <!-- ADD TO CART FETCH SCRIPT -->
  <script>
    document.querySelectorAll(".cart-btn").forEach(btn => {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        let productId = btn.dataset.id;
        fetch("add-to-cart.php", {
            method: "POST",
            headers: {
              "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "product_id=" + productId
          })
          .then(() => {
            window.location.href = "cart.php";
          });
      });
    });
  </script>

  <?php include("includes/footer.php"); ?>

</body>

</html>