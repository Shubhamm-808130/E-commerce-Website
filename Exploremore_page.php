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
    // Fetch active products belonging to Category 2 (Dry Fruits) dynamically, excluding collection-specific items (IDs: 84, 85, 86, 88, 98, 120)
    $query = "SELECT * FROM products WHERE category_id = 2 AND status = 1 AND id NOT IN (84, 85, 86, 88, 98, 120)";
    $result = $conn->query($query);

    $itemsList = [];
    if ($result && $result->num_rows > 0) {
      while ($product = $result->fetch_assoc()) {
        $displayName = $product['name'];
        if ($product['id'] == 97) {
          $displayName = "Peanuts Premium";
        } elseif ($product['id'] == 93) {
          $displayName = "Cashew 500gm";
        } elseif ($product['id'] == 103) {
          $displayName = "Almond 500gm";
        }
        $product['displayName'] = $displayName;
        $itemsList[] = $product;
      }

      // Sort alphabetically by resolved display name
      usort($itemsList, function($a, $b) {
        return strcasecmp($a['displayName'], $b['displayName']);
      });
    }

    if (count($itemsList) > 0):
      foreach ($itemsList as $product):
        $image = "Admin/uploads/" . $product['image'];
        $price = (!empty($product['offer_price']) && $product['offer_price'] > 0) ? $product['offer_price'] : $product['price'];
        $outOfStock = ($product['stock'] <= 0);
        $displayName = htmlspecialchars($product['displayName']);
    ?>
        <div class="card-box">
          <img src="<?php echo $image; ?>" alt="<?php echo $displayName; ?>">
          <div class="card-content">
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
            <h5 style="text-align: left; margin: 0 0 6px 0; font-weight: bold;"><?php echo $displayName; ?></h5>
            <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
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
            <div class="bottom-row">
              <div class="btn-group">
                <?php if ($outOfStock): ?>
                  <span class="stock">Out of Stock</span>
                <?php endif; ?>
                <!-- ADD TO CART -->
                <button class="cart-btn" data-id="<?php echo $product['id']; ?>" <?php if ($outOfStock) echo 'disabled'; ?>>
                  🛒 Add to Cart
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
      endforeach;
    else:
      ?>
      <p class="no-products">🎁 Products coming soon! Stay tuned.</p>
    <?php endif; ?>
  </div>
  <!-- External JS Asset -->
  <script src="assets/js/exploremore.js"></script>
  <?php include("includes/footer.php"); ?>
</body>
</html>