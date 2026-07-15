<?php include("includes/header.php");
if (!isset($conn)) {
  require_once __DIR__ . '/config/db.php';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Seasons Best Sellers - Laddoo</title>
  <link rel="stylesheet" href="assets/css/footer.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #fdfdfd;
    }

    .season-section {
      margin: 30px auto;
      padding: 20px;
      max-width: 1200px;
    }

    .season-title {
      font-size: 22px;
      margin-bottom: 15px;
      text-align: left;
      color: #d2691e;
      border-bottom: 2px solid #ffcc66;
      padding-bottom: 5px;
    }

    .product-container {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      gap: 20px;
    }

    .product-item {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 10px;
      width: 250px;
      padding: 15px;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
    }

    .product-item img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 10px;
    }

    .product-item h4 {
      margin: 10px 0 5px;
      font-size: 1rem;
      color: #333;
    }

    .product-item .sbs-price {
      color: #e91e63;
      font-weight: bold;
      font-size: 1.05rem;
      margin: 5px 0 10px;
    }

    .product-item .sbs-stock {
      color: #e53935;
      font-weight: bold;
      font-size: 0.85rem;
      margin-bottom: 8px;
    }

    /* ===== BUTTONS ===== */
    .sbs-btn-group {
      display: flex;
      gap: 12px;
      justify-content: center;
      align-items: center;
      margin-top: 8px;
    }

    .sbs-buy-btn {
      background: #4caf50;
      color: white;
      border: none;
      padding: 8px 16px;
      font-size: 0.9rem;
      font-weight: 600;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .sbs-buy-btn:hover {
      background: #388e3c;
      transform: scale(1.06);
    }

    .sbs-cart-btn {
      background: #000;
      color: #fff;
      border: none;
      width: 40px;
      height: 38px;
      border-radius: 6px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      transition: all 0.3s ease;
    }

    .sbs-cart-btn:hover {
      background: #000;
      transform: scale(1.08);
    }

    .sbs-buy-btn:disabled,
    .sbs-cart-btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
      transform: none !important;
    }

    /* ===== NO PRODUCTS ===== */
    .no-products {
      text-align: center;
      color: #999;
      font-size: 1rem;
      padding: 20px 0;
      font-style: italic;
      width: 100%;
    }

    /* ===== RECENTLY VIEWED & SUGGESTED PRODUCTS ===== */
    .similar-section {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .similar-card {
      background: #fff;
      border-radius: 16px;
      padding: 24px 28px;
      box-shadow: 0 2px 16px rgba(0, 0, 0, 0.06);
    }

    .similar-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .similar-header h2 {
      font-size: 20px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 8px;
      color: #333;
      margin: 0;
    }

    .scroll-arrows {
      display: flex;
      gap: 8px;
    }

    .scroll-arrow {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 2px solid #e2e8f0;
      background: #fff;
      font-size: 16px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.25s;
      color: #555;
    }

    .scroll-arrow:hover {
      background: #4caf50;
      border-color: #4caf50;
      color: #fff;
      transform: scale(1.08);
    }

    .product-scroll {
      display: flex;
      gap: 18px;
      overflow-x: auto;
      scroll-behavior: smooth;
      padding: 8px 0 12px;
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    .product-scroll::-webkit-scrollbar {
      display: none;
    }

    .sim-product-card {
      flex: 0 0 195px;
      background: #fafbfc;
      border-radius: 14px;
      border: 1px solid #f0f0f0;
      padding: 14px;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .sim-product-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 28px rgba(0, 0, 0, 0.1);
      border-color: #d0d0d0;
    }

    .sim-product-card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 10px;
      background: #f5f5f5;
    }

    .sim-name {
      font-size: 14px;
      font-weight: 600;
      color: #333;
      margin-bottom: 5px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .sim-price {
      font-size: 15px;
      font-weight: 700;
      color: #5a67d8;
    }
  </style>
</head>

<body>

  <?php
  // ===== SEASON CATEGORIES =====
  // Each season maps to product IDs from the database.
  // When admin adds seasonal products, put their IDs here.
  $seasons = [
    'Holi Special' => [112],
    'Diwali Special' => [109, 110],
    'Ganesh Chaturthi Special' => [94, 111],
    'Durga Puja Special' => [108],
  ];
  ?>

  <?php foreach ($seasons as $seasonName => $productIds): ?>
    <!-- <?php echo strtoupper($seasonName); ?> -->
    <section class="season-section">
      <h2 class="season-title"><?php echo $seasonName; ?></h2>
      <div class="product-container">

        <?php if (empty($productIds)): ?>
          <p class="no-products">🎁 Products coming soon! Stay tuned.</p>
        <?php else: ?>
          <?php
          $idList = implode(',', array_map('intval', $productIds));
          $query = "SELECT * FROM products WHERE status = 1 AND id IN ($idList) ORDER BY FIELD(id, $idList)";
          $result = $conn->query($query);

          if ($result && $result->num_rows > 0):
            while ($product = $result->fetch_assoc()):
              $image = "Admin/uploads/" . $product['image'];
              $price = (!empty($product['offer_price']) && $product['offer_price'] > 0) ? $product['offer_price'] : $product['price'];
              $outOfStock = ($product['stock'] <= 0);
          ?>
              <div class="product-item">
                <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                <p class="sbs-price">₹<?php echo $price; ?></p>

                <?php if ($outOfStock): ?>
                  <p class="sbs-stock">Out of Stock</p>
                <?php endif; ?>

                <div class="sbs-btn-group">
                  <!-- BUY NOW -->
                  <a href="product.php?id=<?php echo $product['id']; ?>" style="text-decoration:none;">
                    <button class="sbs-buy-btn" <?php if ($outOfStock) echo 'disabled'; ?>>
                      Buy Now
                    </button>
                  </a>

                  <!-- ADD TO CART -->
                  <form action="add-to-cart.php" method="POST" style="margin:0;">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="sbs-cart-btn" <?php if ($outOfStock) echo 'disabled'; ?>>
                      🛒
                    </button>
                  </form>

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
            <?php
            endwhile;
          else:
            ?>
            <p class="no-products">🎁 Products coming soon! Stay tuned.</p>
          <?php endif; ?>
        <?php endif; ?>

      </div>
    </section>
  <?php endforeach; ?>

  <!-- ===== RECENTLY VIEWED PRODUCTS ===== -->
  <?php
  $recent_products = [];
  if (isset($_SESSION['recently_viewed']) && !empty($_SESSION['recently_viewed'])) {
    $ids_str = implode(',', array_map('intval', $_SESSION['recently_viewed']));
    $recent_result = $conn->query("SELECT * FROM products WHERE id IN ($ids_str) AND status=1 LIMIT 7");
    if ($recent_result) {
      while ($rp = $recent_result->fetch_assoc()) {
        $recent_products[] = $rp;
      }
    }
  }

  if (!empty($recent_products)) {
  ?>
    <div class="similar-section">
      <div class="similar-card">
        <div class="similar-header">
          <h2>🕐 Recently Viewed</h2>
          <div class="scroll-arrows">
            <button class="scroll-arrow" onclick="scrollRecent(-1)">❮</button>
            <button class="scroll-arrow" onclick="scrollRecent(1)">❯</button>
          </div>
        </div>

        <div class="product-scroll" id="recentScroll">
          <?php foreach ($recent_products as $ritem) { ?>
            <div class="sim-product-card" onclick="window.location.href='product.php?id=<?php echo $ritem['id']; ?>'">
              <img src="Admin/uploads/<?php echo $ritem['image']; ?>" alt="<?php echo htmlspecialchars($ritem['name']); ?>">
              <div class="sim-name"><?php echo htmlspecialchars($ritem['name']); ?></div>
              <div class="sim-price">₹<?php echo $ritem['price']; ?></div>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  <?php } ?>

  <!-- ===== SUGGESTED PRODUCTS (You May Also Like) ===== -->
  <div class="similar-section">
    <div class="similar-card">
      <div class="similar-header">
        <h2>🛍️ Suggested Products</h2>
        <div class="scroll-arrows">
          <button class="scroll-arrow" onclick="scrollSuggest(-1)">❮</button>
          <button class="scroll-arrow" onclick="scrollSuggest(1)">❯</button>
        </div>
      </div>

      <div class="product-scroll" id="suggestScroll">
        <?php
        // Fetch random active products as suggestions, excluding seasonal products (112, 109, 110, 94, 111, 108)
        $sugQuery = "SELECT * FROM products WHERE status = 1 AND id NOT IN (112, 109, 110, 94, 111, 108) ORDER BY RAND() LIMIT 8";
        $sugResult = $conn->query($sugQuery);
        if ($sugResult && $sugResult->num_rows > 0) {
          while ($sug = $sugResult->fetch_assoc()) {
            $sugImage = "Admin/uploads/" . $sug['image'];
        ?>
            <div class="sim-product-card" onclick="window.location.href='product.php?id=<?php echo $sug['id']; ?>'">
              <img src="<?php echo $sugImage; ?>" alt="<?php echo htmlspecialchars($sug['name']); ?>">
              <div class="sim-name"><?php echo htmlspecialchars($sug['name']); ?></div>
              <div class="sim-price">₹<?php echo $sug['price']; ?></div>
            </div>
        <?php
          }
        }
        ?>
      </div>
    </div>
  </div>

  <script>
    function scrollRecent(direction) {
      const container = document.getElementById('recentScroll');
      if (container) {
        container.scrollBy({
          left: direction * 300,
          behavior: 'smooth'
        });
      }
    }

    function scrollSuggest(direction) {
      const container = document.getElementById('suggestScroll');
      if (container) {
        container.scrollBy({
          left: direction * 300,
          behavior: 'smooth'
        });
      }
    }
  </script>

  <!-- FOOTER -->
  <?php include("includes/footer.php"); ?>

</body>

</html>