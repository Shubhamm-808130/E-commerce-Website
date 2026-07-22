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
  <title>Healthy & Nutritions - Laddoo</title>
  <link rel="stylesheet" href="assets/css/footer.css">
  <!-- External CSS Asset -->
  <link rel="stylesheet" href="assets/css/hndetail.css">
</head>
<body>
  <!-- HERO -->
  <div class="hero">
    <h1>💪 Healthy & Nutritions</h1>
    <p>Eat Clean • Stay Fit • Live Strong</p>
  </div>
  <!-- PRODUCTS -->
  <div class="product-list">
    <?php
    $productIds = [129, 102, 128, 99, 92, 111]; // Proteen Laddoo Pack, Mixed Dryfruits, Sugar Free Sweets, Makhana, Anjeer, Til Laddoo
    $idList = implode(',', array_map('intval', $productIds));
    $query = "SELECT * FROM products WHERE status = 1 AND id IN ($idList) ORDER BY FIELD(id, $idList)";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0):
      while ($product = $result->fetch_assoc()):
        $image = "Admin/uploads/" . $product['image'];
        $price = (!empty($product['offer_price']) && $product['offer_price'] > 0) ? $product['offer_price'] : $product['price'];
        $outOfStock = ($product['stock'] <= 0);
    ?>
        <div class="product-card">
          <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
          <div class="card-content">
            <h3 style="color: #333 !important; font-weight: bold;"><?php echo htmlspecialchars($product['name']); ?></h3>
            <p><?php echo htmlspecialchars($product['description']); ?></p>
            <div class="badges">
              <span class="badge">💪 Healthy</span>
              <span class="badge">🌱 Natural</span>
            </div>
            <div class="bottom" style="display:flex; justify-content:space-between; align-items:center; width:100%;">
              <div class="price">₹<?php echo $price; ?></div>
              <?php if ($outOfStock): ?>
                <span class="stock" style="color: #e53935; font-weight: bold; font-size: 0.88rem;">Out of Stock</span>
              <?php endif; ?>
            </div>
          </div>
          <div class="sbs-btn-group collection-list-buttons" style="margin-right: 15px;">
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
  </div>
  <!-- TIPS -->
  <section class="tips">
    <h2>🥗 Healthy Tips</h2>
    <div class="tips-container">
      <div class="tip">
        <h4>💧 Stay Hydrated</h4>
        <p>Drink enough water daily.</p>
      </div>
      <div class="tip">
        <h4>🥦 Eat Clean</h4>
        <p>Focus on natural foods.</p>
      </div>
      <div class="tip">
        <h4>🏋️ Workout</h4>
        <p>Exercise regularly.</p>
      </div>
      <div class="tip">
        <h4>😴 Sleep</h4>
        <p>7-8 hours daily sleep.</p>
      </div>
    </div>
  </section>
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
        // Fetch random active products as suggestions, excluding healthy products (129, 102, 128, 99, 92, 111)
        $sugQuery = "SELECT * FROM products WHERE status = 1 AND id NOT IN (129, 102, 128, 99, 92, 111, 84, 85, 86, 88, 98, 120) ORDER BY RAND() LIMIT 8";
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
  <!-- ===== FOOTER ===== -->
  <?php include("includes/footer.php"); ?>
</body>
</html>