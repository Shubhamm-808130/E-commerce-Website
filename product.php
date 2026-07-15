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

// ==========================
// DYNAMIC REVIEWS & RATINGS LOGIC
// ==========================
$statsStmt = $conn->prepare("
  SELECT COALESCE(AVG(rating), 0) as avg_rating, COUNT(*) as total_reviews
  FROM reviews
  WHERE product_id = ?
");
$statsStmt->bind_param("i", $id);
$statsStmt->execute();
$stats = $statsStmt->get_result()->fetch_assoc();
$avg_rating = round($stats['avg_rating'], 1);
$total_reviews = $stats['total_reviews'];

// Star distribution
$stars_count = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
$distStmt = $conn->prepare("SELECT rating, COUNT(*) as count FROM reviews WHERE product_id = ? GROUP BY rating");
$distStmt->bind_param("i", $id);
$distStmt->execute();
$dist_res = $distStmt->get_result();
while ($drow = $dist_res->fetch_assoc()) {
  $stars_count[(int)$drow['rating']] = (int)$drow['count'];
}

// Fetch all reviews for display
$revStmt = $conn->prepare("
  SELECT r.*, u.name as user_name
  FROM reviews r
  JOIN users u ON r.user_id = u.id
  WHERE r.product_id = ?
  ORDER BY r.created_at DESC
");
$revStmt->bind_param("i", $id);
$revStmt->execute();
$reviews_res = $revStmt->get_result();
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
  <style>
    .star-rating-inputs {
      display: flex;
      flex-direction: row-reverse;
      justify-content: flex-end;
      gap: 5px;
    }
    .star-rating-inputs input {
      display: none;
    }
    .star-rating-inputs label {
      font-size: 28px;
      color: #cbd5e1;
      cursor: pointer;
      transition: color 0.15s;
    }
    .star-rating-inputs input:checked ~ label,
    .star-rating-inputs label:hover,
    .star-rating-inputs label:hover ~ label {
      color: #ffc107;
    }
    .review-item {
      margin-bottom: 20px;
      background: #fff;
      padding: 15px;
      border-radius: 10px;
      border: 1px solid #edf2f7;
    }
    .review-avatar {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      color: #fff;
      font-weight: bold;
      font-size: 16px;
    }
    .add-review-card {
      margin-top: 30px;
      padding: 20px;
      border-radius: 12px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
    }
  </style>
</head>

<body>

  <?php include("includes/header.php"); ?>

  <!-- PRODUCT MAIN -->
  <main class="product-main" style="margin-top:20px;">

    <!-- ---- IMAGE SECTION ---- -->
    <section class="product-images anim-slide-left anim-delay-1" id="imageSection">
      <div class="image-wrapper" id="imageWrapper" style="position: relative;">
        <img id="product-image" src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        <?php 
        $is_fav = in_array($product['id'], $favIds); 
        $heart_class = $is_fav ? 'bi-heart-fill' : 'bi-heart';
        ?>
        <button class="fav-btn" data-id="<?php echo $product['id']; ?>" title="<?php echo $is_fav ? 'Remove from Favorites' : 'Add to Favorites'; ?>" style="top: 20px; right: 20px; width: 44px; height: 44px;">
          <i class="bi <?php echo $heart_class; ?>" style="font-size: 20px;"></i>
        </button>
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
            <?php echo $avg_rating > 0 ? $avg_rating : 'New'; ?>
            <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"/></svg>
          </span>
          <span class="rating-count">
            <?php 
            if ($total_reviews > 0) {
              echo $total_reviews . " Rating" . ($total_reviews == 1 ? "" : "s");
            } else {
              echo "No reviews yet";
            }
            ?>
          </span>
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
            <input type="hidden" name="weight_multiplier" id="cartWeightMultiplier" value="1.00">
            <button type="submit" class="btn-cart" style="width:100%;">
              <span class="btn-icon">🛒</span> Add to Cart
            </button>
          </form>
          <form action="add-to-cart.php" method="POST" style="flex:1;display:flex;">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <input type="hidden" name="weight_multiplier" id="orderWeightMultiplier" value="1.00">
            <input type="hidden" name="redirect_to_checkout" value="1">
            <button type="submit" class="btn-order" style="width:100%;">
              <span class="btn-icon">⚡</span> Order Now
            </button>
          </form>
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
          <div class="big-rating"><?php echo $avg_rating > 0 ? $avg_rating : '0.0'; ?></div>
          <div class="big-stars" style="color: #ffc107; font-size: 22px;">
            <?php 
            $fullStars = floor($avg_rating);
            $halfStar = ($avg_rating - $fullStars) >= 0.5 ? 1 : 0;
            $emptyStars = 5 - $fullStars - $halfStar;
            echo str_repeat('★', $fullStars) . ($halfStar ? '½' : '') . str_repeat('☆', $emptyStars);
            ?>
          </div>
          <div class="total-ratings"><?php echo $total_reviews; ?> Ratings</div>
        </div>

        <!-- Bar Chart -->
        <div class="rating-bars">
          <?php 
          for ($i = 5; $i >= 1; $i--) { 
            $count = $stars_count[$i];
            $pct = $total_reviews > 0 ? round(($count / $total_reviews) * 100) : 0;
          ?>
            <div class="bar-row" style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
              <span class="bar-label" style="width: 10px; font-weight: 600;"><?php echo $i; ?></span>
              <span class="bar-star" style="color:#ffc107;">★</span>
              <div class="bar-track" style="flex: 1; height: 8px; background: #e2e8f0; border-radius: 4px; overflow: hidden;">
                <div class="bar-fill" style="width:<?php echo $pct; ?>%; height: 100%; background: #ffc107; border-radius: 4px;"></div>
              </div>
              <span class="bar-count" style="width: 30px; text-align: right; color: #64748b; font-size: 13px;"><?php echo $count; ?></span>
            </div>
          <?php } ?>
        </div>
      </div>

      <!-- Review Cards -->
      <h3 class="mt-4 mb-3" style="font-size: 18px; font-weight: bold; border-bottom: 2px solid #edf2f7; padding-bottom: 8px;">Customer Feedback</h3>
      <div class="review-list">
        <?php 
        if ($reviews_res && $reviews_res->num_rows > 0) {
          $colors = [
            'linear-gradient(135deg,#667eea,#764ba2)',
            'linear-gradient(135deg,#f093fb,#f5576c)',
            'linear-gradient(135deg,#4facfe,#00f2fe)',
            'linear-gradient(135deg,#43e97b,#38f9d7)',
            'linear-gradient(135deg,#fa709a,#fee140)'
          ];
          $colorIdx = 0;
          while ($rev = $reviews_res->fetch_assoc()) {
            $avatarChar = strtoupper(substr($rev['user_name'], 0, 1));
            $avatarBg = $colors[$colorIdx % count($colors)];
            $colorIdx++;
            $revStars = str_repeat('★', (int)$rev['rating']) . str_repeat('☆', 5 - (int)$rev['rating']);
        ?>
            <div class="review-item">
              <div class="review-header d-flex justify-content-between align-items-center mb-2">
                <div class="d-flex align-items-center gap-2">
                  <div class="review-avatar" style="background:<?php echo $avatarBg; ?>;"><?php echo $avatarChar; ?></div>
                  <div class="review-meta">
                    <div class="review-name" style="font-weight:600; color:#1e293b;"><?php echo htmlspecialchars($rev['user_name']); ?></div>
                    <div class="review-date" style="font-size:12px; color:#64748b;"><?php echo date('d M, Y', strtotime($rev['created_at'])); ?></div>
                  </div>
                </div>
                <div style="text-align:right;">
                  <div class="review-stars" style="color: #ffc107; font-size: 16px;"><?php echo $revStars; ?></div>
                  <span class="badge bg-success" style="font-size:10px;"><i class="bi bi-patch-check"></i> Verified Buyer</span>
                </div>
              </div>
              <div class="review-text" style="color:#475569; font-size:14px; line-height: 1.5; padding-left: 48px;"><?php echo htmlspecialchars($rev['review_text']); ?></div>
            </div>
        <?php 
          }
        } else { 
        ?>
          <p class="text-center text-muted py-4">No reviews yet for this product. Be the first to share your experience!</p>
        <?php } ?>
      </div>

      <!-- Add Review Section -->
      <?php if (isset($_SESSION['user_id'])) { ?>
        <div class="add-review-card mt-4">
          <h4 class="mb-3" style="font-weight: 700; color: #1e293b;">✍️ Add a Review</h4>
          <form action="add_review.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
            
            <div class="mb-3">
              <label class="d-block fw-semibold mb-2" style="font-size: 15px; color: #334155;">Your Rating:</label>
              <div class="star-rating-inputs">
                <?php for ($i = 5; $i >= 1; $i--) { ?>
                  <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" <?php echo $i === 5 ? 'checked' : ''; ?>>
                  <label for="star<?php echo $i; ?>" title="<?php echo $i; ?> stars">★</label>
                <?php } ?>
              </div>
            </div>

            <div class="mb-3">
              <label for="reviewText" class="fw-semibold mb-2" style="font-size: 15px; color: #334155;">Your Feedback:</label>
              <textarea class="form-control" id="reviewText" name="review_text" rows="3" placeholder="Share your feedback about the product's taste, quality, packaging..." style="border-radius: 8px; font-size:14px;" required></textarea>
            </div>

            <button type="submit" class="btn btn-warning fw-bold text-dark px-4 py-2" style="border-radius: 8px; font-size: 14px;">Submit Review</button>
          </form>
        </div>
      <?php } else { ?>
        <div class="add-review-card mt-4 text-center">
          <p class="text-muted mb-3" style="font-size:14px;">Have you tried this product? Log in to leave a rating and review!</p>
          <a href="login.php" class="btn btn-warning fw-bold text-dark px-4 py-2" style="border-radius: 8px; font-size: 14px;">Please Login to Leave a Review</a>
        </div>
      <?php } ?>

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

      const orderWeightMultiplier = document.getElementById('orderWeightMultiplier');
      if (orderWeightMultiplier) {
        orderWeightMultiplier.value = multiplier;
      }
      document.getElementById('cartWeightMultiplier').value = multiplier;
    }

    // ============ PINCODE ============
    let pincodeStatus = "unchecked";

    document.addEventListener("DOMContentLoaded", function() {
      const pinInput = document.getElementById("pincode");
      if (pinInput) {
        pinInput.addEventListener("input", function() {
          pincodeStatus = "unchecked";
          pinInput.style.borderColor = "";
          const result = document.getElementById("delivery-result");
          if (result) result.innerHTML = "";
        });
      }

      document.querySelectorAll(".action-buttons form").forEach(form => {
        form.addEventListener("submit", function(e) {
          const isOrderNow = form.querySelector('input[name="redirect_to_checkout"]') !== null;

          if (isOrderNow && pincodeStatus === "unchecked") {
            e.preventDefault();
            alert("❌ Please enter and check your delivery pincode first before placing an order.");
            if (pinInput) pinInput.focus();
          } else if (pincodeStatus === "unavailable") {
            e.preventDefault();
            const actionText = isOrderNow ? "order this product" : "add this product to the cart";
            alert("❌ Delivery is not available at your checked pincode. You cannot " + actionText + ".");
            if (pinInput) pinInput.focus();
          }
        });
      });
    });

    function checkPincode() {
      let pincode = document.getElementById("pincode").value.trim();
      let result = document.getElementById("delivery-result");

      if (pincode.length !== 6 || isNaN(pincode)) {
        result.innerHTML = "⚠️ Please enter a valid 6-digit pincode";
        result.style.color = "#dc2626";
        pincodeStatus = "unchecked";
        return;
      }

      fetch("check_pincode.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "pincode=" + pincode
      })
      .then(res => res.text())
      .then(data => {
        if (data.trim() === "available") {
          result.innerHTML = "✅ Delivery available at this pincode!";
          result.style.color = "#16a34a";
          document.getElementById("pincode").style.borderColor = "#16a34a";
          pincodeStatus = "available";
        } else {
          result.innerHTML = "❌ Sorry, delivery not available here";
          result.style.color = "#dc2626";
          document.getElementById("pincode").style.borderColor = "#dc2626";
          pincodeStatus = "unavailable";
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