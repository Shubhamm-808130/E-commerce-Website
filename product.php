<?php
include_once __DIR__ . '/config/session.php';
include("config/db.php");

if (!isset($_GET['id'])) {
  header("Location: Myproject.php");
  exit();
}

$id = intval($_GET['id']);

$result = $conn->query("SELECT * FROM products WHERE id=$id AND status=1");

if ($result->num_rows == 0) {
  header("Location: Myproject.php");
  exit();
}

$product = $result->fetch_assoc();

$image = "Admin/uploads/" . $product['image'];

$price = (!empty($product['offer_price']) && $product['offer_price'] > 0)
  ? $product['offer_price']
  : $product['price'];

$similar = $conn->query("
SELECT * FROM products
WHERE id != $id AND status=1
LIMIT 7
");

// Recently viewed — read from session
if (!isset($_SESSION['recently_viewed'])) {
  $_SESSION['recently_viewed'] = [];
}
// Remove current product if already in list, then prepend
$_SESSION['recently_viewed'] = array_diff($_SESSION['recently_viewed'], [$id]);
array_unshift($_SESSION['recently_viewed'], $id);
// Keep only last 10
$_SESSION['recently_viewed'] = array_slice($_SESSION['recently_viewed'], 0, 10);

// Fetch recently viewed products (exclude current)
$recent_products = [];
$recent_ids = array_filter($_SESSION['recently_viewed'], function($rid) use ($id) {
  return $rid != $id;
});
if (!empty($recent_ids)) {
  $ids_str = implode(',', array_map('intval', $recent_ids));
  $recent_result = $conn->query("SELECT * FROM products WHERE id IN ($ids_str) AND status=1 LIMIT 7");
  if ($recent_result) {
    while ($rp = $recent_result->fetch_assoc()) {
      $recent_products[] = $rp;
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($product['name']); ?> — Laddoo</title>
  <meta name="description" content="Buy <?php echo htmlspecialchars($product['name']); ?> online at best price from Laddoo Home Made.">
  <link rel="stylesheet" href="assets/css/footer.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/product_style.css">
</head>

<body>

  <?php include("includes/header.php"); ?>

  <!-- PRODUCT MAIN -->
  <main class="product-main" style="margin-top:20px;">

    <!-- ---- IMAGE SECTION ---- -->
    <section class="product-images anim-slide-left anim-delay-1" id="imageSection">
      <div class="image-wrapper" id="imageWrapper">
        <img id="product-image" src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
      </div>

      <div class="thumbnail-list">
        <img src="<?php echo $image; ?>" onclick="changeImage(this)" class="active-thumb">
        <img src="<?php echo $image; ?>" onclick="changeImage(this)">
        <img src="<?php echo $image; ?>" onclick="changeImage(this)">
        <img src="<?php echo $image; ?>" onclick="changeImage(this)">
      </div>
    </section>

    <!-- ---- INFO SECTION ---- -->
    <section class="product-info anim-slide-right anim-delay-2">

      <!-- Main Info Card -->
      <div class="info-card">
        <h1 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h1>

        <!-- Rating -->
        <div class="rating-row">
          <span class="rating-badge">
            4.5
            <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"/></svg>
          </span>
          <span class="rating-count">230 Ratings &amp; 45 Reviews</span>
        </div>

        <!-- Price -->
        <div class="price-row" id="priceDisplay">
          <span class="current-price">₹<?php echo $price; ?></span>
          <span class="original-price">₹<?php echo $price + 200; ?></span>
          <span class="discount-badge">20% OFF</span>
        </div>

        <!-- Offers -->
        <div class="offers-section">
          <div class="offers-title">🏷️ Available Offers</div>
          <div class="offer-tag">
            <span class="offer-icon">%</span>
            <span><strong>5% Cashback</strong> on Laddoo Pay Card. T&amp;C Apply</span>
          </div>
          <div class="offer-tag">
            <span class="offer-icon">₹</span>
            <span><strong>Flat ₹100 Off</strong> on orders above ₹1,000 with coupon <strong>LADDOO100</strong></span>
          </div>
          <div class="offer-tag">
            <span class="offer-icon">🚚</span>
            <span><strong>Free Delivery</strong> on orders above ₹1,499</span>
          </div>
        </div>

        <!-- Quantity -->
        <div class="quantity-section">
          <div class="quantity-label">Select Weight</div>
          <div class="quantity-pills">
            <div class="qty-pill" onclick="selectQuantity(this, 0.25)">250g</div>
            <div class="qty-pill" onclick="selectQuantity(this, 0.5)">500g</div>
            <div class="qty-pill active" onclick="selectQuantity(this, 1)">1 Kg</div>
            <div class="qty-pill" onclick="selectQuantity(this, 2)">2 Kg</div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
          <form action="add-to-cart.php" method="POST" style="flex:1;display:flex;">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <button type="submit" class="btn-cart" style="width:100%;">
              <span class="btn-icon">🛒</span> Add to Cart
            </button>
          </form>
          <a href="buy_now.php?id=<?php echo $product['id']; ?>&weight=1" id="orderLink" style="flex:1;display:flex;">
            <button class="btn-order" type="button" style="width:100%;">
              <span class="btn-icon">⚡</span> Order Now
            </button>
          </a>
        </div>
      </div>

      <!-- Delivery Card -->
      <div class="delivery-card anim-fade-up anim-delay-3">
        <h2>📦 Delivery Details</h2>
        <div class="pincode-group">
          <input type="text" id="pincode" placeholder="Enter pincode" maxlength="6">
          <button onclick="checkPincode()">Check</button>
        </div>
        <p id="delivery-result"></p>
        <div class="delivery-info">
          🚚 Delivery by <strong>Tomorrow</strong>
          <span class="free-tag">FREE</span>
        </div>
      </div>

    </section>
  </main>

  <!-- SPECS SECTION -->
  <div class="specs-card anim-fade-up anim-delay-4" style="max-width:1280px; padding-left:24px; padding-right:24px; margin-left:auto; margin-right:auto;">
    <h2>📋 Product Specifications</h2>
    <div class="specs-grid">
      <div class="spec-item">
        <div class="spec-icon">🌿</div>
        <span>Premium Quality Dry Fruits — 100% Natural</span>
      </div>
      <div class="spec-item">
        <div class="spec-icon">📦</div>
        <span>Fresh &amp; Hygienically Packed</span>
      </div>
      <div class="spec-item">
        <div class="spec-icon">🔒</div>
        <span>Sealed Packaging for Freshness</span>
      </div>
      <div class="spec-item">
        <div class="spec-icon">⏳</div>
        <span>Shelf Life: 6 Months from Packaging</span>
      </div>
      <div class="spec-item">
        <div class="spec-icon">🏭</div>
        <span>Made in India — Homemade with Love</span>
      </div>
      <div class="spec-item">
        <div class="spec-icon">✅</div>
        <span>No Artificial Preservatives or Colors</span>
      </div>
    </div>
  </div>

  <!-- REVIEWS SECTION -->
  <div class="reviews-section anim-fade-up anim-delay-4">
    <div class="reviews-card">
      <h2>⭐ Ratings &amp; Reviews</h2>

      <div class="reviews-overview">
        <!-- Overall Rating -->
        <div class="overall-rating">
          <div class="big-rating">4.5</div>
          <div class="big-stars">★★★★☆</div>
          <div class="total-ratings">230 Ratings</div>
        </div>

        <!-- Bar Chart -->
        <div class="rating-bars">
          <div class="bar-row">
            <span class="bar-label">5</span><span class="bar-star">★</span>
            <div class="bar-track"><div class="bar-fill bar-fill-5" style="width:0%" data-width="62%"></div></div>
            <span class="bar-count">143</span>
          </div>
          <div class="bar-row">
            <span class="bar-label">4</span><span class="bar-star">★</span>
            <div class="bar-track"><div class="bar-fill bar-fill-4" style="width:0%" data-width="22%"></div></div>
            <span class="bar-count">51</span>
          </div>
          <div class="bar-row">
            <span class="bar-label">3</span><span class="bar-star">★</span>
            <div class="bar-track"><div class="bar-fill bar-fill-3" style="width:0%" data-width="10%"></div></div>
            <span class="bar-count">23</span>
          </div>
          <div class="bar-row">
            <span class="bar-label">2</span><span class="bar-star">★</span>
            <div class="bar-track"><div class="bar-fill bar-fill-2" style="width:0%" data-width="4%"></div></div>
            <span class="bar-count">9</span>
          </div>
          <div class="bar-row">
            <span class="bar-label">1</span><span class="bar-star">★</span>
            <div class="bar-track"><div class="bar-fill bar-fill-1" style="width:0%" data-width="2%"></div></div>
            <span class="bar-count">4</span>
          </div>
        </div>
      </div>

      <!-- Review Cards -->
      <div class="review-list">
        <div class="review-item">
          <div class="review-header">
            <div class="review-avatar" style="background:linear-gradient(135deg,#667eea,#764ba2);">R</div>
            <div class="review-meta">
              <div class="review-name">Ramesh Kumar</div>
              <div class="review-date">5 July, 2026</div>
            </div>
            <div style="text-align:right;">
              <div class="review-stars">★★★★★</div>
              <div class="verified-badge">✓ Verified Purchase</div>
            </div>
          </div>
          <div class="review-text">Excellent quality! The taste is absolutely amazing, feels truly homemade. Packaging was top-notch and delivery was on time. Will definitely order again! 🎉</div>
        </div>

        <div class="review-item">
          <div class="review-header">
            <div class="review-avatar" style="background:linear-gradient(135deg,#f093fb,#f5576c);">P</div>
            <div class="review-meta">
              <div class="review-name">Priya Sharma</div>
              <div class="review-date">2 July, 2026</div>
            </div>
            <div style="text-align:right;">
              <div class="review-stars">★★★★★</div>
              <div class="verified-badge">✓ Verified Purchase</div>
            </div>
          </div>
          <div class="review-text">Best quality dry fruits I've ordered online. Fresh, crunchy, and perfectly packed. My whole family loved it. Highly recommend Laddoo to everyone!</div>
        </div>

        <div class="review-item">
          <div class="review-header">
            <div class="review-avatar" style="background:linear-gradient(135deg,#4facfe,#00f2fe);">A</div>
            <div class="review-meta">
              <div class="review-name">Amit Verma</div>
              <div class="review-date">28 June, 2026</div>
            </div>
            <div style="text-align:right;">
              <div class="review-stars">★★★★☆</div>
              <div class="verified-badge">✓ Verified Purchase</div>
            </div>
          </div>
          <div class="review-text">Good product, value for money. Delivery was fast. Taste could be slightly better but overall a great purchase. 4 stars from my side.</div>
        </div>

        <div class="review-item">
          <div class="review-header">
            <div class="review-avatar" style="background:linear-gradient(135deg,#43e97b,#38f9d7);">S</div>
            <div class="review-meta">
              <div class="review-name">Sunita Devi</div>
              <div class="review-date">25 June, 2026</div>
            </div>
            <div style="text-align:right;">
              <div class="review-stars">★★★★★</div>
              <div class="verified-badge">✓ Verified Purchase</div>
            </div>
          </div>
          <div class="review-text">Bahut accha product hai! Maine apni family ke liye order kiya tha aur sabko bahut pasand aaya. Quality bilkul premium hai. Thank you Laddoo! ❤️</div>
        </div>
      </div>
    </div>
  </div>

  <!-- RECENTLY VIEWED PRODUCTS -->
  <?php if (!empty($recent_products)) { ?>
  <div class="similar-section anim-fade-up anim-delay-4">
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
          <div class="sim-product-card"
            onclick="window.location.href='product.php?id=<?php echo $ritem['id']; ?>'">
            <img src="Admin/uploads/<?php echo $ritem['image']; ?>" alt="<?php echo htmlspecialchars($ritem['name']); ?>">
            <div class="sim-name"><?php echo htmlspecialchars($ritem['name']); ?></div>
            <div class="sim-price">₹<?php echo $ritem['price']; ?></div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>
  <?php } ?>

  <!-- SIMILAR PRODUCTS -->
  <div class="similar-section anim-fade-up anim-delay-5">
    <div class="similar-card">
      <div class="similar-header">
        <h2>🛍️ Similar Products</h2>
        <div class="scroll-arrows">
          <button class="scroll-arrow" onclick="scrollProducts(-1)">❮</button>
          <button class="scroll-arrow" onclick="scrollProducts(1)">❯</button>
        </div>
      </div>

      <div class="product-scroll" id="productScroll">
        <?php while ($item = $similar->fetch_assoc()) { ?>
          <div class="sim-product-card"
            onclick="window.location.href='product.php?id=<?php echo $item['id']; ?>'">
            <img src="Admin/uploads/<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
            <div class="sim-name"><?php echo htmlspecialchars($item['name']); ?></div>
            <div class="sim-price">₹<?php echo $item['price']; ?></div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <?php include("includes/footer.php"); ?>

  <script>
    // ============ BASE PRICE ============
    let basePrice = <?php echo $price; ?>;

    // ============ THUMBNAIL ============
    function changeImage(el) {
      document.getElementById('product-image').src = el.src;
      document.querySelectorAll('.thumbnail-list img')
        .forEach(t => t.classList.remove('active-thumb'));
      el.classList.add('active-thumb');
    }

    // ============ QUANTITY ============
    function selectQuantity(pill, multiplier) {
      document.querySelectorAll('.qty-pill')
        .forEach(p => p.classList.remove('active'));
      pill.classList.add('active');

      let newPrice = basePrice * multiplier;
      document.getElementById('priceDisplay').innerHTML =
        `<span class="current-price">₹${newPrice}</span>
         <span class="original-price">₹${newPrice + 200}</span>
         <span class="discount-badge">20% OFF</span>`;

      document.getElementById('orderLink').href =
        'buy_now.php?id=<?php echo $product['id']; ?>&weight=' + multiplier;
    }

    // ============ PINCODE ============
    function checkPincode() {
      let pincode = document.getElementById("pincode").value;
      let result = document.getElementById("delivery-result");

      fetch("check_pincode.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "pincode=" + pincode
      })
      .then(res => res.text())
      .then(data => {
        if (data === "available") {
          result.innerHTML = "✅ Delivery available at this pincode!";
          result.style.color = "#16a34a";
        } else {
          result.innerHTML = "❌ Sorry, delivery not available here";
          result.style.color = "#dc2626";
        }
      });
    }

    // ============ SIMILAR PRODUCTS SCROLL ============
    function scrollProducts(dir) {
      const container = document.getElementById('productScroll');
      container.scrollBy({ left: dir * 240, behavior: 'smooth' });
    }

    // ============ RECENTLY VIEWED SCROLL ============
    function scrollRecent(dir) {
      const container = document.getElementById('recentScroll');
      if (container) container.scrollBy({ left: dir * 240, behavior: 'smooth' });
    }

    // ============ ANIMATE RATING BARS ON SCROLL ============
    (function() {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            document.querySelectorAll('.bar-fill').forEach(bar => {
              bar.style.width = bar.dataset.width;
            });
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.3 });

      const reviewsEl = document.querySelector('.reviews-overview');
      if (reviewsEl) observer.observe(reviewsEl);
    })();

    // ============ BACK/FORWARD RELOAD ============
    window.addEventListener("pageshow", function(event) {
      if (event.persisted ||
          performance.getEntriesByType("navigation")[0].type === "back_forward") {
        window.location.reload();
      }
    });
  </script>

</body>

</html>