<?php
include("includes/header.php");
if (!isset($conn)) {
  require_once __DIR__ . '/config/db.php';
}

// Get category ID from query string
$cat_id = isset($_GET['cat_id']) ? intval($_GET['cat_id']) : 1;

// Fetch category details
$cat_query = "SELECT * FROM categories WHERE category_id = $cat_id";
$cat_result = $conn->query($cat_query);

if (!$cat_result || $cat_result->num_rows == 0) {
  // If category not found, fallback to Exploremore_page.php
  header("Location: Exploremore_page.php");
  exit();
}

$category = $cat_result->fetch_assoc();
$category_name = $category['name'];

// Determine dynamic hero banner style
// ID: 1 is Sweets (Classic Laddoo), ID: 2 is Dry Fruits
$hero_gradient = 'linear-gradient(135deg, #ff9a00, #ffcc70)'; // Default orange/yellow
$hero_subtitle = 'Authentic • Home Made • Delicious';

if ($cat_id == 2) {
  $hero_gradient = 'linear-gradient(135deg, #2e7d32, #81c784)'; // Nature green
  $hero_subtitle = 'Healthy • Fresh • Organic';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($category_name); ?> - Laddoo</title>
  <link rel="stylesheet" href="assets/css/footer.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- External CSS Asset -->
  <link rel="stylesheet" href="assets/css/category.css">
</head>
<body>
  <div class="hero" style="background: <?php echo $hero_gradient; ?>;">
    <div>
      <h1><?php echo htmlspecialchars($category_name); ?></h1>
      <p><?php echo htmlspecialchars($hero_subtitle); ?></p>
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
    $query = "SELECT * FROM products WHERE status = 1 AND category_id = $cat_id AND id NOT IN (84, 85, 86, 88, 98, 120) ORDER BY id DESC";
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
      endwhile;
    else:
      ?>
      <p class="no-products">🎁 Products coming soon! Stay tuned.</p>
    <?php endif; ?>
  </div>
  <!-- External JS Asset -->
  <script src="assets/js/category.js"></script>
  <?php include("includes/footer.php"); ?>
</body>
</html>