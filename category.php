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

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: #f8f9fa;
    }

    /* DYNAMIC HERO SECTION */
    .hero {
      height: 300px;
      background: <?php echo $hero_gradient; ?>;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      text-align: center;
      animation: fadeIn 1s ease-in-out;
    }

    .hero h1 {
      font-size: 42px;
      font-weight: bold;
    }

    .hero p {
      margin-top: 10px;
      font-size: 1.1rem;
    }

    /* VIEW TOGGLE CONTROLLER */
    .view-toggle-container {
      max-width: 1200px;
      margin: 30px auto 0;
      padding: 0 40px;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }

    .toggle-btn {
      background: #fff;
      border: 1px solid #ccc;
      color: #333;
      padding: 8px 16px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 6px;
      transition: all 0.3s ease;
    }

    .toggle-btn.active {
      background: #ff6f00;
      color: #fff;
      border-color: #ff6f00;
    }

    /* ===== GRID VIEW (DEFAULT) ===== */
    .container-box {
      padding: 40px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      max-width: 1200px;
      margin: 0 auto;
      transition: all 0.3s ease;
    }

    .card-box {
      background: #fff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
      transition: all 0.4s ease;
      display: flex;
      flex-direction: column;
    }

    .card-box:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
    }

    .card-box img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      transition: transform 0.4s ease;
    }

    .card-content {
      padding: 20px;
      text-align: center;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }

    .card-content h5 {
      font-weight: bold;
      font-size: 1.15rem;
      margin-bottom: 8px;
      color: #333;
    }

    .card-content .description {
      display: none; /* Hidden in grid view */
    }

    .bottom-row {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
      margin-top: auto;
    }

    /* PRICE */
    .price {
      font-size: 1.25rem;
      font-weight: bold;
      color: #e91e63;
    }

    .stock {
      color: #e53935;
      font-weight: bold;
      font-size: 0.88rem;
    }

    /* BUTTONS */
    .btn-group {
      display: flex;
      gap: 16px;
      align-items: center;
      justify-content: center;
    }

    .buy-btn {
      background: #ff6f00;
      color: #fff;
      border: none;
      padding: 8px 18px;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .buy-btn:hover {
      background: #e65100;
    }

    .cart-btn {
      background: #000000;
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

    .cart-btn:hover {
      background: #333;
    }

    /* ===== LIST VIEW (OVERRIDE SELECTORS) ===== */
    .container-box.list-view {
      display: flex;
      flex-direction: column;
      gap: 25px;
      max-width: 1000px;
    }

    .container-box.list-view .card-box {
      flex-direction: row;
      border-radius: 12px;
    }

    .container-box.list-view .card-box:hover {
      transform: scale(1.01) translateY(0);
    }

    .container-box.list-view .card-box img {
      width: 220px;
      height: 180px;
      flex-shrink: 0;
    }

    .container-box.list-view .card-content {
      padding: 20px;
      text-align: left;
    }

    .container-box.list-view .card-content .description {
      display: block; /* Shown in list view */
      font-size: 0.95rem;
      color: #555;
      margin-bottom: 15px;
    }

    .container-box.list-view .bottom-row {
      flex-direction: row;
      justify-content: space-between;
      align-items: center;
      width: 100%;
      margin-top: auto;
    }

    .container-box.list-view .btn-group {
      justify-content: flex-end;
    }

    /* FADE ANIMATION */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* CARD LOAD */
    .card-box {
      animation: fadeIn 0.8s ease forwards;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .card-box, .container-box.list-view .card-box {
        flex-direction: column;
      }

      .card-box img, .container-box.list-view .card-box img {
        width: 100%;
        height: 200px;
      }

      .card-content, .container-box.list-view .card-content {
        text-align: center;
      }

      .bottom-row, .container-box.list-view .bottom-row {
        flex-direction: column;
        gap: 15px;
      }
    }
  </style>
</head>

<body>

  <!-- HERO BANNER -->
  <div class="hero">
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
    $query = "SELECT * FROM products WHERE status = 1 AND category_id = $cat_id ORDER BY id DESC";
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
        localStorage.setItem('category_view_mode', 'grid');
      } else {
        container.classList.add('list-view');
        btnGrid.classList.remove('active');
        btnList.classList.add('active');
        localStorage.setItem('category_view_mode', 'list');
      }
    }

    // Load saved preferences
    document.addEventListener("DOMContentLoaded", () => {
      const savedMode = localStorage.getItem('category_view_mode') || 'grid';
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
