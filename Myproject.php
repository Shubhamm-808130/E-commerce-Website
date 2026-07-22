<?php
include_once __DIR__ . '/config/session.php';
include 'config/db.php';
?>
<?php include("includes/header.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project laddoo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/myprojectstyle.css">
    <link rel="stylesheet" href="assets/css/footer.css">
</head>

<body>
    <!-- DYNAMIC SEASON/FESTIVAL PRODUCT RECOMMENDATIONS -->
    <?php
    $month = intval(date('n'));
    $day = intval(date('j'));

    $festival_title = "";
    $festival_desc = "";
    $festival_link = "";
    $festival_tag = "Featured Festival";
    $recommend_ids = [];

    // Indian Festival Calendar mappings for 2026/27 seasons
    if (($month == 10 && $day >= 16) || ($month == 11 && $day <= 20)) {
        // Diwali: Oct 16 - Nov 20
        $festival_title = "✨🪔 Diwali Special Hampers & Sweets 🪔✨";
        $festival_desc = "Celebrate the Festival of Lights with our pure ghee sweets and premium chocolate hampers.";
        $festival_link = "dsdetail.php";
        $festival_tag = "Diwali Festive Season";
        $recommend_ids = [127, 126, 90, 110];
    } elseif (($month == 1 && $day <= 20) || ($month == 12 && $day >= 21)) {
        // Makar Sankranti & Winter Warmers: Dec 21 - Jan 20
        $festival_title = "Makar Sankranti & Winter Delights";
        $festival_desc = "Enjoy the warmth of organic Til Laddoos and Til-Gud Rewadi crafted for cold winter days.";
        $festival_link = "msdetail.php";
        $festival_tag = "Makar Sankranti & Lohri";
        $recommend_ids = [111, 113];
    } elseif (($month == 1 && $day >= 21) || $month == 2 || ($month == 3 && $day <= 10)) {
        // Holi Special: Jan 21 - Mar 10
        $festival_title = "Holi Festival of Colors Special";
        $festival_desc = "Sweeten your celebrations with our Holi Special Colorful Coconut Laddoos and fresh Dry Fruit hampers.";
        $festival_link = "category.php?id=1";
        $festival_tag = "Holi Special Season";
        $recommend_ids = [112, 93, 100];
    } elseif ($month == 7 || $month == 8) {
        // Raksha Bandhan: July - August
        $festival_title = "Raksha Bandhan Sweets & Hampers";
        $festival_desc = "Express your sibling love with Brother Special Boxes, Rakhi Sweets, and Chocolate hampers.";
        $festival_link = "rbcdetail.php";
        $festival_tag = "Raksha Bandhan Collection";
        $recommend_ids = [118, 119, 122, 124];
    } elseif ($month == 5 || $month == 6 || ($month == 3 && $day >= 11) || $month == 4) {
        // Summer Organic & Healthy: Mar 11 - June 30
        $festival_title = "Summer Healthy Dry Fruits & Energy";
        $festival_desc = "Stay energized and healthy during hot summer days with premium organic nuts and dried fruits.";
        $festival_link = "hndetail.php";
        $festival_tag = "Summer Organic Specials";
        $recommend_ids = [103, 100, 101, 93];
    } else {
        // Seasons Best / Ganesh Chaturthi: Sept 1 - Oct 15
        $festival_title = "Ganesh Chaturthi & Seasons Best Delights";
        $festival_desc = "Freshly prepared traditional Laddoos and premium sweets curated for the festive season.";
        $festival_link = "sbsdetail.php";
        $festival_tag = "Seasons Best Collection";
        $recommend_ids = [110, 108, 109];
    }

    // Fetch recommended products from DB
    $recommend_ids_str = implode(',', array_map('intval', $recommend_ids));
    $rec_products = [];
    if (!empty($recommend_ids_str)) {
        $rec_res = mysqli_query($conn, "SELECT * FROM products WHERE status = 1 AND id IN ($recommend_ids_str) ORDER BY FIELD(id, $recommend_ids_str)");
        if ($rec_res) {
            while ($row = mysqli_fetch_assoc($rec_res)) {
                $rec_products[] = $row;
            }
        }
    }
    ?>
    <div class="festival-banner" style="background: #fdfbf7; border-top: 1px solid #e8ecf4; border-bottom: 1px solid #e8ecf4; padding: 25px 0; margin: 0; box-shadow: 0 4px 20px rgba(0,0,0,0.02); box-sizing: border-box; width: 100%;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 30px; padding: 0 40px; box-sizing: border-box; width: 100%;">
            <!-- Left: Content -->
            <div style="flex: 1.5; min-width: 300px; text-align: left;">
                <span style="display: inline-block; padding: 4px 10px; background: #e8ecf4; color: #1e293b; font-size: 0.75rem; font-weight: 700; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">
                    🎉 <?php echo $festival_tag; ?>
                </span>
                <h2 style="font-size: 1.6rem; color: #1e293b; font-weight: 800; margin: 0 0 8px 0; line-height: 1.3; text-align: left;">
                    <?php echo $festival_title; ?>
                </h2>
                <p style="color: #64748b; font-size: 0.95rem; line-height: 1.5; margin: 0 0 15px 0; text-align: left;">
                    <?php echo $festival_desc; ?>
                </p>
                <a href="<?php echo $festival_link; ?>" class="explore-btn" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-weight: 700; font-size: 0.88rem; padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer; color: white;">
                    Explore Full Collection ➔
                </a>
            </div>
            <!-- Right: Product Items -->
            <div style="flex: 2; min-width: 320px; display: flex; gap: 15px; flex-wrap: wrap; justify-content: flex-end;">
                <?php foreach ($rec_products as $p):
                    $p_image = "Admin/uploads/" . $p['image'];
                    $p_price = (!empty($p['offer_price']) && $p['offer_price'] > 0) ? $p['offer_price'] : $p['price'];
                ?>
                    <a href="product.php?id=<?php echo $p['id']; ?>" style="text-decoration: none; background: #ffffff; border: 1px solid #f1f5f9; border-radius: 10px; padding: 10px; display: flex; align-items: center; gap: 12px; width: calc(50% - 8px); min-width: 170px; box-sizing: border-box; transition: transform 0.2s ease, box-shadow 0.2s ease;" class="rec-card">
                        <img src="<?php echo $p_image; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" style="width: 50px; height: 50px; border-radius: 6px; object-fit: cover;">
                        <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; flex: 1; text-align: left;">
                            <div style="font-weight: 700; color: #1e293b; font-size: 0.88rem; overflow: hidden; text-overflow: ellipsis;" title="<?php echo htmlspecialchars($p['name']); ?>">
                                <?php echo htmlspecialchars($p['name']); ?>
                            </div>
                            <div style="color: #388e3c; font-size: 0.85rem; font-weight: 700; margin-top: 2px;">
                                ₹<?php echo $p_price; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <style>
        .rec-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.04);
        }
    </style>
    <!-- SLIDER -->
    <div class="slidebar">
        <div class="slider-container">
            <div class="slides" id="slidesWrapper">
                <?php
                $slider = mysqli_query($conn, "
    SELECT *
    FROM sliders
    WHERE status = 1
    ORDER BY sort_order ASC
");

                if (mysqli_num_rows($slider) > 0) {

                    while ($row = mysqli_fetch_assoc($slider)) {

                        $leftImage  = !empty($row['left_image'])
                            ? "Admin/uploads/" . $row['left_image']
                            : "assets/images/no-image.png";

                        $rightImage = !empty($row['right_image'])
                            ? "Admin/uploads/" . $row['right_image']
                            : "assets/images/no-image.png";

                        $bgColor = !empty($row['bg_color'])
                            ? $row['bg_color']
                            : "#ffffff";
                ?>
                        <div class="slide"
                            onclick="window.location.href='product.php?id=<?php echo $row['product_id']; ?>'"
                            style="background-color: <?php echo $bgColor; ?>; cursor:pointer;">
                            <img src="<?php echo $leftImage; ?>" class="left-img" draggable="false">
                            <div class="center-text">
                                <h2><?php echo htmlspecialchars($row['title']); ?></h2>
                                <p><?php echo htmlspecialchars($row['description']); ?></p>
                            </div>
                            <img src="<?php echo $rightImage; ?>" class="right-img" draggable="false">
                        </div>
                    <?php
                    }
                } else {
                    ?>
                    <div class="slide" style="background:#f5f5f5;">
                        <div class="center-text">
                            <h2>No Slider Found</h2>
                            <p>Please add slider from Admin Panel.</p>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
            <!-- ARROWS -->
            <button class="prev" onclick="moveSlide(-1)">❮</button>
            <button class="next" onclick="moveSlide(1)">❯</button>
            <!-- DOTS -->
            <div class="dots" id="dotsContainer"></div>
        </div>
    </div>
    <!-- COLLECTION SECTION -->
    <section class="collection-section">
        <h2 class="collection-title">
            Best Collection in Trend
        </h2>
        <div class="collection-container">
            <div class="collection-item"
                onclick="openProduct('sbsdetail.php')">
                <img src="Admin/Product img/Besan laddu/Besan_Laddu.webp">
                <p>
                    <a href="sbsdetail.php"
                        class="collection-link">
                        Seasons Best Sellers
                    </a>
                </p>
            </div>
            <div class="collection-item">
                <img src="Admin/Product img/Makar Sankranti/1000_F_185988595_W0uPbomLjKKxjyuDrsWnOxqusYNN9dgV.jpg">
                <p>
                    <a href="msdetail.php"
                        class="collection-link">
                        Makar Sankranti & Lohri
                    </a>
                </p>
            </div>
            <div class="collection-item">
                <img src="Admin/Product img/Best combo/IMG_8219_1.webp">
                <p>
                    <a href="bcdetail.php"
                        class="collection-link">
                        Best Combo
                    </a>
                </p>
            </div>
            <div class="collection-item">
                <img src="Admin/Product img/Raksha Bandhan/traditional-raksha-bandhan-scene-featuring-rakhi-plate-bundi-laddu-sweet_1257902-3161.jpg">
                <p>
                    <a href="rbcdetail.php"
                        class="collection-link">
                        Raksha Bandhan Collection
                    </a>
                </p>
            </div>
            <div class="collection-item">
                <img src="Admin/Product img/Diwali Special/istockphoto-864466356-612x612.jpg">
                <p>
                    <a href="dsdetail.php"
                        class="collection-link">
                        Diwali Special
                    </a>
                </p>
            </div>
            <div class="collection-item">
                <img src="Admin/Product img/Healthy & Nutritions/indian-sweet-dry-fruits-nuts-600nw-2117792204.webp">
                <p>
                    <a href="hndetail.php"
                        class="collection-link">
                        Healthy & Nutritions
                    </a>
                </p>
            </div>
        </div>
    </section>
    <!-- DRY FRUITS -->
    <section class="dryfruits">
        <div class="topbar">
            <h2>
                <b>Exclusive Dry Fruits & Nuts From Laddoo</b>
            </h2>
            <a href="Exploremore_page.php">
                <button class="explore-btn">
                    Explore More
                </button>
            </a>
        </div>
        <div class="box-container">
            <?php
            $products = $conn->query("
            SELECT * FROM products
            WHERE status = 1 AND id IN (93, 103, 101, 100, 96)
            ORDER BY FIELD(id, 93, 103, 101, 100, 96)
            ");

            while ($product = $products->fetch_assoc()) {

                $image =
                    "Admin/uploads/" . $product['image'];

                $price =
                    !empty($product['offer_price']) &&
                    $product['offer_price'] > 0
                    ? $product['offer_price']

                    : $product['price'];
            ?>
                <!-- PRODUCT -->
                <div class="box">
                    <img src="<?php echo $image; ?>">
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
                        <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; text-align: left; margin: 8px 0 2px 0; padding: 0 10px;">
                            <?php echo $category_label; ?>
                        </div>
                    <?php endif; ?>
                    <p style="text-align: left; margin: 0 0 4px 0; padding: 0 10px;">
                        <b><?php echo $product['name']; ?></b>
                    </p>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0 10px; margin-bottom: 8px;">
                        <div class="price" style="font-size: 16px; font-weight: bold; color: #388e3c; margin: 0;">
                            Rs <?php echo $price; ?> / kg
                            <?php if (!empty($product['offer_price']) && $product['offer_price'] > 0 && $product['offer_price'] < $product['price']): ?>
                                <span style="text-decoration: line-through; color: #94a3b8; font-size: 0.8em; margin-left: 6px;">Rs <?php echo $product['price']; ?></span>
                            <?php endif; ?>
                        </div>
                        <div style="font-size: 14px; color: #eab308; font-weight: bold;">
                            ⭐ <?php echo ($avg_rating > 0) ? $avg_rating : '0.0'; ?>
                        </div>
                    </div>
                    <div class="btn-group">
                        <!-- ADD TO CART -->
                        <form action="add-to-cart.php"
                            method="POST">
                            <input type="hidden"
                                name="product_id"
                                value="<?php echo $product['id']; ?>">
                            <button type="submit"
                                class="cart-btn"
                                <?php
                                if ($product['stock'] <= 0) {
                                    echo 'disabled';
                                }
                                ?>>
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
            <?php } ?>
        </div>
    </section>
    <!-- CUSTOMER'S TOP REVIEWS SECTION -->
    <?php
    // Fetch actual top reviewed products from database
    $reviews_res = mysqli_query($conn, "
      SELECT r.*, p.name as product_name, p.image as product_image, u.name as user_name
      FROM reviews r
      INNER JOIN products p ON r.product_id = p.id
      INNER JOIN users u ON r.user_id = u.id
      ORDER BY r.rating DESC, r.created_at DESC
      LIMIT 3
    ");

    $display_reviews = [];
    if ($reviews_res && mysqli_num_rows($reviews_res) > 0) {
        while ($row = mysqli_fetch_assoc($reviews_res)) {
            $display_reviews[] = [
                'product_name' => $row['product_name'],
                'product_image' => 'Admin/uploads/' . $row['product_image'],
                'user_name' => $row['user_name'],
                'rating' => $row['rating'],
                'review_text' => $row['review_text']
            ];
        }
    }

    // Fallback / Mock reviews if database doesn't have 3 reviews
    $mock_reviews = [
        [
            'product_name' => 'Kaju Katli',
            'product_image' => 'Admin/uploads/1778903297_kaju-katli-is-diamond-shape-indian-sweet-made-using-cashew-sugar-mava-served-plate-moody-surface-selective-focus_466689-4838.avif',
            'user_name' => 'Amit Sharma',
            'rating' => 5,
            'review_text' => 'The Kaju Katli was absolutely melt-in-the-mouth delicious! Perfect sweetness and extremely fresh cashews.'
        ],
        [
            'product_name' => 'Cashewnuts',
            'product_image' => 'Admin/uploads/1778902889_cashew-nut-1721908585_cae793e1e7af853da439.webp',
            'user_name' => 'Priya Patel',
            'rating' => 5,
            'review_text' => 'Premium quality cashews. They are large, crunchy, and packed beautifully. Will definitely buy again!'
        ],
        [
            'product_name' => 'Motichoor Laddoo',
            'product_image' => 'Admin/uploads/Motichoor-laddu-900x600.jpg',
            'user_name' => 'Rohan Verma',
            'rating' => 5,
            'review_text' => 'Brings back the taste of traditional homemade laddoos. The pure ghee aroma is amazing.'
        ]
    ];

    while (count($display_reviews) < 3 && count($mock_reviews) > 0) {
        $display_reviews[] = array_shift($mock_reviews);
    }
    ?>
    <section class="reviews-section" style="padding: 60px 20px; background: linear-gradient(180deg, #ffffff 0%, #fffbf7 100%); text-align: center;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <h2 style="font-size: 2.2rem; color: #1e293b; margin-bottom: 10px; font-weight: 800;">Customer's Top Reviews 🌟</h2>
            <p style="color: #64748b; font-size: 1.05rem; margin-bottom: 40px;">What our beloved community says about our fresh delights</p>
            <div style="display: flex; gap: 25px; justify-content: center; flex-wrap: wrap;">
                <?php foreach ($display_reviews as $rev): ?>
                    <div style="background: #ffffff; border: 1px solid #f1f5f9; border-radius: 16px; padding: 25px; width: 340px; text-align: left; box-shadow: 0 10px 30px rgba(0,0,0,0.02); display: flex; flex-direction: column; transition: transform 0.3s ease;">
                        <!-- Product Info Row -->
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
                            <img src="<?php echo $rev['product_image']; ?>" alt="<?php echo htmlspecialchars($rev['product_name']); ?>" style="width: 50px; height: 50px; border-radius: 8px; object-fit: cover; border: 1px solid #e2e8f0;">
                            <div>
                                <h4 style="margin: 0; font-size: 1rem; color: #1e293b; font-weight: 700;"><?php echo htmlspecialchars($rev['product_name']); ?></h4>
                                <span style="font-size: 0.8rem; color: #94a3b8; text-transform: uppercase; font-weight: 600;">Top Reviewed</span>
                            </div>
                        </div>
                        <div style="height: 1px; background: #f1f5f9; margin-bottom: 15px; width: 100%;"></div>
                        <!-- Review Content -->
                        <div style="margin-bottom: 8px; font-size: 14px; color: #eab308; font-weight: bold;">
                            <?php echo str_repeat('★', $rev['rating']) . str_repeat('☆', 5 - $rev['rating']); ?>
                        </div>
                        <p style="font-style: italic; color: #4b5563; font-size: 0.95rem; line-height: 1.6; margin: 0 0 15px 0; flex-grow: 1;">
                            "<?php echo htmlspecialchars($rev['review_text']); ?>"
                        </p>
                        <div style="font-weight: 700; color: #1e293b; font-size: 0.9rem; display: flex; align-items: center; gap: 6px;">
                            <span style="display: inline-block; width: 8px; height: 8px; background: #388e3c; border-radius: 50%;"></span>
                            By <?php echo htmlspecialchars($rev['user_name']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <!-- LIVE BUYERS COUNTING SECTION -->
    <?php
    $order_cnt_res = mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as cnt FROM orders");
    $db_buyers = 0;
    if ($order_cnt_res && $row = mysqli_fetch_assoc($order_cnt_res)) {
        $db_buyers = intval($row['cnt']);
    }
    $total_buyers_count = $db_buyers;
    ?>
    <section class="live-counter-section" style="padding: 60px 20px; background: #fdfbf7; border-top: 1px solid #f1f5f9;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 40px;">
            <!-- Left Side: Live Counter -->
            <div style="flex: 1; min-width: 300px; text-align: center;">
                <div id="customer-counter" data-target="<?php echo $total_buyers_count; ?>" style="font-size: 4.5rem; font-weight: 800; color: #1e293b; line-height: 1; margin-bottom: 10px;">
                    0+
                </div>
                <h3 style="font-size: 1.4rem; color: #475569; font-weight: 700; margin-bottom: 5px;">Happy Customers Served</h3>
                <p style="color: #94a3b8; font-size: 0.95rem; margin: 0;">Verified Live Checkout Deliveries</p>
            </div>
            <!-- Right Side: Thought/Quote -->
            <div style="flex: 1.5; min-width: 320px; border-left: 4px solid #e8ecf4; padding-left: 30px;">
                <div style="font-size: 2.2rem; color: #cbd5e1; line-height: 1; margin-bottom: 10px; font-family: Georgia, serif;">“</div>
                <p style="font-size: 1.25rem; color: #475569; font-style: italic; line-height: 1.7; margin: 0 0 15px 0; font-family: Georgia, serif;">
                    Sweets are not just treats, they are a celebration of moments, a taste of rich traditions, and a sweet gesture of pure love. Every bite at Laddoo brings you home.
                </p>
                <div style="font-weight: 700; color: #1e293b; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 1px;">
                    — The Laddoo Store Promise
                </div>
            </div>
        </div>
    </section>
    <!-- JS Counter Animation -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const counterElement = document.getElementById("customer-counter");
            if (!counterElement) return;

            const target = parseInt(counterElement.getAttribute("data-target"), 10);
            let started = false;

            const countUp = () => {
                let current = 0;
                const duration = 2000; // 2 seconds animation
                const startTime = performance.now();

                const animate = (now) => {
                    const elapsed = now - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    // Easing out quadratic curve
                    const ease = progress * (2 - progress);
                    current = Math.floor(ease * target);

                    counterElement.textContent = current.toLocaleString() + "+";

                    if (progress < 1) {
                        requestAnimationFrame(animate);
                    } else {
                        counterElement.textContent = target.toLocaleString() + "+";
                    }
                };
                requestAnimationFrame(animate);
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !started) {
                        started = true;
                        countUp();
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.2
            });

            observer.observe(counterElement);
        });
    </script>
    <!-- FOOTER -->
    <?php include("includes/footer.php"); ?>
    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- External JS Asset -->
    <script src="assets/js/myproject.js"></script>
</body>

</html>