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

    <!-- LOGIN / SIGNUP POPUP -->
    <div class="modal fade" id="loginSignupModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">
                <div class="modal-header bg-warning">

                    <h5 class="modal-title">
                        Welcome to Online Sweets & Dry Fruit Store 🍬
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <!-- TABS -->
                    <ul class="nav nav-tabs mb-3">

                        <li class="nav-item">
                            <button class="nav-link active"
                                data-bs-toggle="tab"
                                data-bs-target="#loginTab">

                                Login

                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link"
                                data-bs-toggle="tab"
                                data-bs-target="#signupTab">

                                Sign Up

                            </button>
                        </li>

                    </ul>

                    <!-- TAB CONTENT -->
                    <div class="tab-content">

                        <!-- LOGIN -->
                        <div class="tab-pane fade show active"
                            id="loginTab">

                            <form action="login.php" method="post">

                                <input class="form-control mb-3"
                                    type="email"
                                    name="email"
                                    placeholder="Email"
                                    required>

                                <input class="form-control mb-3"
                                    type="password"
                                    name="password"
                                    placeholder="Password"
                                    required>

                                <div class="text-end mb-3" style="margin-top: -10px;">
                                    <a href="forgot_password.php" style="text-decoration: none; color: #ff6f00; font-size: 0.88rem;">Forgot Password?</a>
                                </div>

                                <button class="btn btn-success w-100"
                                    name="login">

                                    Login

                                </button>

                            </form>

                        </div>

                        <!-- SIGNUP -->
                        <div class="tab-pane fade"
                            id="signupTab">

                            <form action="register.php"
                                method="post">

                                <input class="form-control mb-3"
                                    name="name"
                                    placeholder="Full Name"
                                    required>

                                <input class="form-control mb-3"
                                    type="email"
                                    name="email"
                                    placeholder="Email"
                                    required>

                                <input class="form-control mb-3"
                                    name="mobile"
                                    placeholder="Mobile Number"
                                    required>

                                <input class="form-control mb-3"
                                    type="password"
                                    name="password"
                                    placeholder="Password"
                                    required>

                                <button class="btn btn-primary w-100"
                                    name="register">

                                    Create Account

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <small class="text-muted">
                        Login to enjoy sweets & dry fruits 😋
                    </small>

                </div>

            </div>

        </div>

    </div>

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
                    "admin/uploads/" . $product['image'];

                $price =
                    !empty($product['offer_price']) &&
                    $product['offer_price'] > 0

                    ? $product['offer_price']

                    : $product['price'];
            ?>

                <!-- PRODUCT -->
                <div class="box">

                    <img src="<?php echo $image; ?>">

                    <p>
                        <b>

                            <?php echo $product['name']; ?>

                        </b>
                    </p>

                    <p class="price">

                        Rs <?php echo $price; ?>

                    </p>

                    <div class="btn-group">

                        <!-- BUY NOW -->
                        <a href="product.php?id=<?php echo $product['id']; ?>">

                            <button class="buy-btn"

                                <?php
                                if ($product['stock'] <= 0) {
                                    echo 'disabled';
                                }
                                ?>>

                                Buy Now

                            </button>

                        </a>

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

            <?php } ?>

        </div>

    </section>

    <!-- FOOTER -->
    <?php include("includes/footer.php"); ?>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Top Slidebar-->
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const wrapper = document.getElementById("slidesWrapper");
            const dotsContainer = document.getElementById("dotsContainer");
            const originalSlides = document.querySelectorAll(".slide");

            if (!wrapper || originalSlides.length === 0) return;

            const totalReal = originalSlides.length;
            let index = 0;
            let isTransitioning = false;

            // Clone first slide and append to end for seamless loop
            const firstClone = originalSlides[0].cloneNode(true);
            firstClone.classList.add("slide-clone");
            wrapper.appendChild(firstClone);

            // Clone last slide and prepend for seamless reverse loop
            const lastClone = originalSlides[totalReal - 1].cloneNode(true);
            lastClone.classList.add("slide-clone");
            wrapper.insertBefore(lastClone, wrapper.firstChild);

            // Now slides order is: [lastClone, 1, 2, 3, 4, firstClone]
            // Start at index 0 (real first slide) which is position 1 in DOM
            // Set initial position without transition
            wrapper.style.transition = "none";
            wrapper.style.transform = "translateX(-" + (1 * 100) + "%)";

            // Force reflow
            wrapper.offsetHeight;

            // Restore transition
            wrapper.style.transition = "transform 0.5s ease-in-out";

            // Create dots (only for real slides)
            for (let i = 0; i < totalReal; i++) {
                let dot = document.createElement("span");
                dot.onclick = () => goToSlide(i);
                dotsContainer.appendChild(dot);
            }

            const dots = dotsContainer.children;

            function updateDots() {
                for (let d of dots)
                    d.classList.remove("active");
                dots[index].classList.add("active");
            }

            function goToSlide(i) {
                if (isTransitioning) return;
                index = i;
                isTransitioning = true;
                // DOM position = index + 1 (because of prepended clone)
                wrapper.style.transition = "transform 0.5s ease-in-out";
                wrapper.style.transform = "translateX(-" + ((index + 1) * 100) + "%)";
                updateDots();
            }

            window.moveSlide = function(step) {
                if (isTransitioning) return;
                isTransitioning = true;
                index += step;

                wrapper.style.transition = "transform 0.5s ease-in-out";
                // DOM position = index + 1
                wrapper.style.transform = "translateX(-" + ((index + 1) * 100) + "%)";

                // Update dots with wrapped index
                let dotIndex = index;
                if (dotIndex >= totalReal) dotIndex = 0;
                if (dotIndex < 0) dotIndex = totalReal - 1;
                for (let d of dots) d.classList.remove("active");
                dots[dotIndex].classList.add("active");
            };

            // Handle seamless jump after transition ends
            wrapper.addEventListener("transitionend", function() {
                // Went past last real slide → jump to real first
                if (index >= totalReal) {
                    index = 0;
                    wrapper.style.transition = "none";
                    wrapper.style.transform = "translateX(-" + (1 * 100) + "%)";
                    wrapper.offsetHeight; // force reflow
                    wrapper.style.transition = "transform 0.5s ease-in-out";
                }
                // Went before first real slide → jump to real last
                if (index < 0) {
                    index = totalReal - 1;
                    wrapper.style.transition = "none";
                    wrapper.style.transform = "translateX(-" + ((totalReal) * 100) + "%)";
                    wrapper.offsetHeight; // force reflow
                    wrapper.style.transition = "transform 0.5s ease-in-out";
                }
                updateDots();
                isTransitioning = false;
            });

            // Auto slide - always forward
            setInterval(() => {
                window.moveSlide(1);
            }, 4000);

            // Initial state
            updateDots();

        });
    </script>

    <!-- Auto popup login/signup modal-->
    <?php if (!isset($_SESSION['user_id'])) { ?>

        <script>
            setTimeout(function() {

                var myModal =
                    new bootstrap.Modal(
                        document.getElementById(
                            'loginSignupModal'
                        )
                    );

                myModal.show();

            }, 10000);
        </script>

    <?php } ?>

    <script>
        window.addEventListener("pageshow", function(event) {

            if (
                event.persisted ||

                performance
                .getEntriesByType("navigation")[0]
                .type === "back_forward"
            ) {

                window.location.reload();
            }
        });
    </script>

</body>

</html>