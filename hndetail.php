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

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: #f4f7f5;
    }

    /* HERO */
    .hero {
      background: linear-gradient(135deg, #00c853, #64dd17);
      padding: 60px 20px;
      text-align: center;
      color: #fff;
    }

    .hero h1 {
      font-size: 2.5rem;
    }

    .hero p {
      margin-top: 10px;
    }

    /* PRODUCT LIST */
    .product-list {
      padding: 40px 20px;
      display: flex;
      flex-direction: column;
      gap: 25px;
      max-width: 1000px;
      margin: 0 auto;
    }

    /* CARD */
    .product-card {
      display: flex;
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transition: 0.3s;
    }

    .product-card:hover {
      transform: scale(1.02);
    }

    .product-card img {
      width: 220px;
      height: 180px;
      object-fit: cover;
    }

    .card-content {
      padding: 20px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }

    .card-content h3 {
      color: #2e7d32;
      margin-bottom: 8px;
      font-size: 1.25rem;
    }

    .card-content p {
      font-size: 0.95rem;
      color: #555;
      margin-bottom: 15px;
      flex-grow: 1;
    }

    .badges {
      margin-bottom: 15px;
    }

    .badge {
      display: inline-block;
      background: #e8f5e9;
      color: #2e7d32;
      padding: 5px 10px;
      margin-right: 5px;
      border-radius: 20px;
      font-size: 0.8rem;
    }

    .bottom {
      margin-top: auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .price {
      font-size: 1.25rem;
      font-weight: bold;
      color: #e91e63; /* Red color for main products */
    }

    .stock {
      color: #e53935;
      font-weight: bold;
      font-size: 0.88rem;
      margin-right: 15px;
    }

    /* ===== BUTTONS ===== */
    .sbs-btn-group {
      display: flex;
      gap: 12px;
      align-items: center;
    }

    .sbs-buy-btn {
      background: #4caf50;
      color: white;
      border: none;
      padding: 8px 18px;
      font-size: 0.9rem;
      font-weight: bold;
      border-radius: 5px;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .sbs-buy-btn:hover {
      background: #388e3c;
    }

    .sbs-cart-btn {
      background: #000;
      color: #fff;
      border: none;
      width: 38px;
      height: 36px;
      border-radius: 5px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      transition: all 0.3s ease;
    }

    .sbs-cart-btn:hover {
      background: #000;
    }

    /* HEALTHY TIPS */
    .tips {
      padding: 50px 20px;
      background: #e8f5e9;
      text-align: center;
    }

    .tips h2 {
      margin-bottom: 30px;
      color: #2e7d32;
    }

    .tips-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }

    .tip {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      width: 220px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }

    .tip h4 {
      margin-bottom: 10px;
      color: #00c853;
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
      color: #2e7d32;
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
      color: #5a67d8; /* Blue price as requested */
    }

    /* RESPONSIVE */
    @media(max-width: 768px) {
      .product-card {
        flex-direction: column;
      }

      .product-card img {
        width: 100%;
      }
    }
  </style>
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
            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
            <p><?php echo htmlspecialchars($product['description']); ?></p>

            <div class="badges">
              <span class="badge">💪 Healthy</span>
              <span class="badge">🌱 Natural</span>
            </div>

            <div class="bottom">
              <div class="price">₹<?php echo $price; ?></div>
              
              <div class="sbs-btn-group">
                <?php if ($outOfStock): ?>
                  <span class="stock">Out of Stock</span>
                <?php endif; ?>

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
        $sugQuery = "SELECT * FROM products WHERE status = 1 AND id NOT IN (129, 102, 128, 99, 92, 111) ORDER BY RAND() LIMIT 8";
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

  <!-- ===== FOOTER ===== -->
  <?php include("includes/footer.php"); ?>

</body>

</html>