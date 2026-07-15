<?php
include("includes/header.php");
if (!isset($conn)) {
  require_once __DIR__ . '/config/db.php';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Explore More - Laddoo</title>
  <link rel="stylesheet" href="assets/css/footer.css">
  <link rel="stylesheet" href="assets/css/exploremore_style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


</head>

<body>

  <!-- HERO (RESTORED ORANGE GRADIENT BANNER) -->
  <div class="hero">
    <div>
      <h1>Explore Premium Dry Fruits</h1>
      <p>Healthy • Fresh • Organic</p>
    </div>
  </div>

  <!-- VIEW MODE TOGGLER -->
  <div class="view-toggle-container">
    <button class="toggle-btn active" id="btn-grid" onclick="setViewMode('grid')" title="Grid View">
      <i class="bi bi-grid-3x3-gap-fill"></i> Grid
    </button>
    <button class="toggle-btn" id="btn-list" onclick="setViewMode('list')" title="List View">
      <i class="bi bi-list-ul"></i> List
    </button>
  </div>

  <!-- PRODUCTS CONTROLLER -->
  <div class="container-box" id="productsContainer">
    <?php
    $productIds = [93, 103, 95, 102, 96, 100, 101, 92, 97]; // Cashew, Almond, Dates, Mixed Dry Fruits, Dry Grapes, Pista, Walnut, Anjeer, Peanuts
    $idList = implode(',', array_map('intval', $productIds));
    $query = "SELECT * FROM products WHERE status = 1 AND id IN ($idList) ORDER BY FIELD(id, $idList)";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0):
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
                <?php
                $is_fav = in_array($product['id'], $favIds);
                $heart_class = $is_fav ? 'bi-heart-fill' : 'bi-heart';
                ?>
                <button class="fav-btn fav-btn-inline" data-id="<?php echo $product['id']; ?>" title="<?php echo $is_fav ? 'Remove from Favorites' : 'Add to Favorites'; ?>">
                  <i class="bi <?php echo $heart_class; ?>"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      <?php
      endwhile;
    else:
      ?>
      <p class="no-products">🎁 Products coming soon! Stay tuned.</p>
    <?php endif; ?>
  </div>

  <!-- VIEW MODE DYNAMIC HANDLER -->
  <script>
    function setViewMode(mode) {
      const container = document.getElementById('productsContainer');
      const btnGrid = document.getElementById('btn-grid');
      const btnList = document.getElementById('btn-list');

      if (mode === 'grid') {
        container.classList.remove('list-view');
        btnGrid.classList.add('active');
        btnList.classList.remove('active');
        localStorage.setItem('explore_view_mode', 'grid');
      } else {
        container.classList.add('list-view');
        btnGrid.classList.remove('active');
        btnList.classList.add('active');
        localStorage.setItem('explore_view_mode', 'list');
      }
    }

    // Load saved preferences
    document.addEventListener("DOMContentLoaded", () => {
      const savedMode = localStorage.getItem('explore_view_mode') || 'grid';
      setViewMode(savedMode);
    });
  </script>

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