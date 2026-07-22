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
  <!-- External CSS Asset -->
  <link rel="stylesheet" href="assets/css/sbsdetail.css">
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
                <!-- Fetch Average Rating -->
                <?php
                $rating_res = mysqli_query($conn, "SELECT COALESCE(AVG(rating), 0) as avg_rating FROM reviews WHERE product_id = '" . $product['id'] . "'");
                $avg_rating = 0;
                if ($rating_res && $row = mysqli_fetch_assoc($rating_res)) {
                    $avg_rating = round($row['avg_rating'], 1);
                }

                $category_label = '';
                if (isset($product['category_id'])) {
                    if ($product['category_id'] == 1) {
                        $category_label = 'Sweet';
                    } elseif ($product['category_id'] == 2) {
                        $category_label = 'Dry Fruits';
                    }
                }
                ?>
                <?php if (!empty($category_label)): ?>
                    <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; text-align: left; margin: 4px 0 2px 0;">
                        <?php echo $category_label; ?>
                    </div>
                <?php endif; ?>
                <h4 style="text-align: left; margin: 0 0 6px 0; font-weight: bold;"><?php echo htmlspecialchars($product['name']); ?></h4>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; width: 100%;">
                    <div class="price" style="font-size: 16px; font-weight: bold; color: #388e3c; margin: 0; display: inline-flex; align-items: center; gap: 6px;">
                        ₹<?php echo $price; ?> / kg
                        <?php if (!empty($product['offer_price']) && $product['offer_price'] > 0 && $product['offer_price'] < $product['price']): ?>
                            <span style="text-decoration: line-through; color: #94a3b8; font-size: 0.85em;">₹<?php echo $product['price']; ?></span>
                        <?php endif; ?>
                    </div>
                    <div style="font-size: 14px; color: #eab308; font-weight: bold; display: inline-flex; align-items: center; gap: 4px;">
                        ⭐ <?php echo ($avg_rating > 0) ? $avg_rating : '0.0'; ?>
                    </div>
                </div>
                <?php if ($outOfStock): ?>
                  <p class="sbs-stock" style="text-align: left; margin-bottom: 8px;">Out of Stock</p>
                <?php endif; ?>
                <div class="sbs-btn-group">
                  <!-- ADD TO CART -->
                  <form action="add-to-cart.php" method="POST" style="margin:0;">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="sbs-cart-btn" <?php if ($outOfStock) echo 'disabled'; ?>>
                      🛒 Add to Cart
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
        $sugQuery = "SELECT * FROM products WHERE status = 1 AND id NOT IN (112, 109, 110, 94, 111, 108, 84, 85, 86, 88, 98, 120) ORDER BY RAND() LIMIT 8";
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
  <!-- External JS Asset -->
  <script src="assets/js/collection_detail.js"></script>
  <!-- FOOTER -->
  <?php include("includes/footer.php"); ?>
</body>
</html>