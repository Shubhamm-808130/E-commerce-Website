<?php
session_start();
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

                <div class="slide" onclick="window.location.href='slideproduct.php'" style="background-color: yellow; cursor:pointer;">
                    <img src="uploads/Product img/Motichoor laddu/360_F_114659226_qptdYH9G97BFOeOIDQ3J4uOy9JiE449k.jpg" class="left-img">

                    <div class="center-text">
                        <p>this is the center text area between two images.</p>
                    </div>

                    <img src="uploads/Product img/Motichoor laddu/depositphotos_114509810-stock-photo-indian-sweets-bundi-laddu-or.jpg" class="right-img">
                </div>

                <div class="slide" onclick="window.location.href='slideproduct.php'" style="background-color: lightskyblue; cursor:pointer;">
                    <img src="uploads/Product img/Motichoor laddu/360_F_614802940_yWmEJuNkUL93Bc0CjtFiJd7uriozeNr4.jpg" class="left-img">

                    <div class="center-text">
                        <p>this is the center text area between two images.</p>
                    </div>

                    <img src="uploads/Product img/Motichoor laddu/Motichoor-laddu-900x600.jpg" class="right-img">
                </div>

                <div class="slide" onclick="window.location.href='slideproduct.php'" style="background-color: lightseagreen; cursor:pointer;">
                    <img src="uploads/Product img/Besan laddu/indian-sweet-besan-laddu-full-600nw-1736964029.webp" class="left-img">

                    <div class="center-text">
                        <p>this is the center text area between two images.</p>
                    </div>

                    <img src="uploads/Product img/Besan laddu/besan-ladoos-indian-sweets-600nw-1018347370.webp" class="right-img">
                </div>

                <div class="slide" onclick="window.location.href='slideproduct.php'" style="background-color: orange; cursor:pointer;">
                    <img src="uploads/Product img/Besan laddu/istockphoto-1463562412-612x612.jpg" class="left-img">

                    <div class="center-text">
                        <p>this is the center text area between two images.</p>
                    </div>

                    <img src="uploads/Product img/Besan laddu/Besan_Laddu.webp" class="right-img">
                </div>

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

                <img src="uploads/Product img/Besan laddu/Besan_Laddu.webp">

                <p>
                    <a href="sbsdetail.php"
                        class="collection-link">

                        Seasons Best Sellers

                    </a>
                </p>

            </div>

            <div class="collection-item">

                <img src="uploads/Product img/Makar Sankranti/1000_F_185988595_W0uPbomLjKKxjyuDrsWnOxqusYNN9dgV.jpg">

                <p>
                    <a href="msdetail.php"
                        class="collection-link">

                        Makar Sankranti & Lohri

                    </a>
                </p>

            </div>

            <div class="collection-item">

                <img src="uploads/Product img/Best combo/IMG_8219_1.webp">

                <p>
                    <a href="bcdetail.php"
                        class="collection-link">

                        Best Combo

                    </a>
                </p>

            </div>

            <div class="collection-item">

                <img src="uploads/Product img/Raksha Bandhan/traditional-raksha-bandhan-scene-featuring-rakhi-plate-bundi-laddu-sweet_1257902-3161.jpg">

                <p>
                    <a href="rbcdetail.php"
                        class="collection-link">

                        Raksha Bandhan Collection

                    </a>
                </p>

            </div>

            <div class="collection-item">

                <img src="uploads/Product img/Diwali Special/istockphoto-864466356-612x612.jpg">

                <p>
                    <a href="dsdetail.php"
                        class="collection-link">

                        Diwali Special

                    </a>
                </p>

            </div>

            <div class="collection-item">

                <img src="uploads/Product img/Healthy & Nutritions/indian-sweet-dry-fruits-nuts-600nw-2117792204.webp">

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
            WHERE status = 1
            ORDER BY id DESC
            LIMIT 5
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
                        <form action="add_to_cart.php"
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

            let index = 0;
            const slides = document.querySelectorAll(".slide");
            const wrapper = document.getElementById("slidesWrapper");
            const dotsContainer = document.getElementById("dotsContainer");

            if (!wrapper || slides.length === 0) return;

            // create dots
            slides.forEach((_, i) => {
                let dot = document.createElement("span");
                dot.onclick = () => showSlide(i);
                dotsContainer.appendChild(dot);
            });

            const dots = dotsContainer.children;

            function showSlide(i) {

                index = i;

                if (index >= slides.length) index = 0;
                if (index < 0) index = slides.length - 1;

                wrapper.style.transform =
                    "translateX(-" + (index * 100) + "%)";

                for (let d of dots)
                    d.classList.remove("active");

                dots[index].classList.add("active");
            }

            window.moveSlide = function(step) {
                showSlide(index + step);
            };

            // auto slide
            setInterval(() => {
                showSlide(index + 1);
            }, 10000);

            showSlide(0);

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