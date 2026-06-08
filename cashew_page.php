<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laddoo Product Page</title>
    <link rel="stylesheet" href="assets/css/footer.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        /* PRODUCT MAIN */
        .product-main {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            align-items: flex-start;
            background: #fff;
            margin: 20px;
            padding: 20px;
            border-radius: 8px;
        }

        /* IMAGES */
        .product-images {
            flex: 1 1 350px;
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 600px;
        }

        .main-image img {
            width: 300px;
            height: 300px;
            object-fit: cover;
            border-radius: 8px;
        }

        .thumbnail-list {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .thumbnail-list img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            cursor: pointer;
        }

        /* PRODUCT INFO */
        .product-info {
            flex: 1 1 300px;
        }

        .price {
            font-size: 22px;
            font-weight: bold;
            color: green;
        }

        .old-price {
            text-decoration: line-through;
            color: #888;
        }

        .discount {
            color: red;
            margin-left: 5px;
        }

        /* BUTTONS */
        .quantity button {
            margin-right: 10px;
            padding: 5px 15px;
        }

        .quantity .active {
            background: orange;
            color: #fff;
        }

        .add-to-cart {
            background: orange;
            color: white;
            padding: 10px;
            border: none;
            margin-top: 10px;
        }


        /* SECTIONS */
        section {
            background: #fff;
            margin: 20px;
            padding: 20px;
            border-radius: 8px;
        }

        /* SIMILAR PRODUCTS */
        .similar-products {
            margin-top: 30px;
        }

        .product-list {
            display: flex;
            gap: 80px;
            flex-wrap: wrap;
        }

        .product-card {
            width: 180px;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: box-shadow 0.3s ease;
        }

        .product-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .product-card:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body>

    <!-- Header -->
    <?php include("includes/header.php"); ?>

    <!-- MAIN PRODUCT SECTION -->
    <main class="product-main">
        <!-- LEFT: IMAGE GALLERY -->
        <section class="product-images">
            <div class="main-image">
                <img id="product-image" src="uploads/Product img/Cashew nut img/cashew-nut-1721908585_cae793e1e7af853da439.webp" alt="Cashew nut">
            </div>
            <div class="thumbnail-list">
                <img src="uploads/Product img/Cashew nut img/cashew-nut-1721908585_cae793e1e7af853da439.webp" onclick="changeImage(this)">
                <img src="uploads/Product img/Cashew nut img/cashew_1200x1200.webp" onclick="changeImage(this)">
                <img src="uploads/Product img/Cashew nut img/istockphoto-1136633897-612x612.jpg" onclick="changeImage(this)">
                <img src="uploads/Product img/Cashew nut img/raw-cashews-nuts-bag-dark-background-scaled.webp" onclick="changeImage(this)">
            </div>
        </section>

        <!-- RIGHT: PRODUCT DETAILS -->
        <section class="product-info">
            <h1>Cashew Nut - 1KG</h1>
            <p class="rating">⭐⭐⭐⭐ 4.5 | 230 Ratings</p>
            <p class="price">₹1155 <span class="old-price">₹1500</span> <span class="discount">20% off</span></p>

            <div class="offers">
                <h3>Available Offers</h3>
                <ul>
                    <li>5% cashback on Laddoo Pay Card</li>
                    <li>10% off up to ₹100 on orders above ₹1000</li>
                </ul>
            </div>

            <div class="quantity">
                <button onclick="selectQuantity(this)">250g</button>
                <button onclick="selectQuantity(this)">500g</button>
                <button class="active" onclick="selectQuantity(this)">1kg</button>
                <button onclick="selectQuantity(this)">2kg</button>
            </div>

            <form action="order_now.php" method="POST">
                <input type="hidden" name="product_name" value="Cashew Nut - 1KG">
                <input type="hidden" name="price" value="1155">
                <input type="hidden" name="quantity" value="1">

                <button type="submit" class="add-to-cart">Order Now</button>
            </form>
        </section>
    </main>

    <!-- DELIVERY DETAILS -->
    <section class="delivery-section">
        <h2>Delivery Details</h2>
        <div class="pincode-check">
            <input type="text" id="pincode" placeholder="Enter pincode">
            <button onclick="checkPincode()">Check</button>
        </div>
        <p id="delivery-result"></p>
        <p>Delivery by <strong>Tomorrow</strong> | Free Delivery</p>
    </section>

    <!-- PRODUCT SPECIFICATION -->
    <section class="product-spec">
        <h2>Product Specifications</h2>
        <ul>
            <li>Type: W-180 King of Cashew</li>
            <li>Availabe Weight: 250gm, 500gm, 1Kg & 2Kg</li>
        </ul>
    </section>

    <!-- CUSTOMER REVIEWS -->
    <section class="reviews">
        <h2>Customer Reviews</h2>
        <div class="review-item">
            <strong>Ramesh:</strong> ⭐⭐⭐⭐ "Very tasty and fresh nuts!"
        </div>
        <div class="review-item">
            <strong>Priya:</strong> ⭐⭐⭐⭐⭐ "Best kaju ever! Will buy again."
        </div>
    </section>

    <!-- SIMILAR PRODUCTS -->
    <div class="similar-products">
        <h3>Similar Products</h3>
        <div class="product-list">
            <div class="product-card" onclick="openProduct('kajukatli_page.php')">
                <img src="Kaju katli img/kaju-katli-is-diamond-shape-indian-sweet-made-using-cashew-sugar-mava-served-plate-moody-surface-selective-focus_466689-4838.avif" alt="Product 1">
                <p>Kaju Katli 500g</p>
                <span>₹400</span>
            </div>
            <div class="product-card" onclick="openProduct('almond_page.php')">
                <img src="Almond img/fresh-almond-nut-500x500.webp" alt="Product 2">
                <p>Almonds 500gm</p>
                <span>₹350</span>
            </div>
            <div class="product-card" onclick="openProduct('motichoor_page.php')">
                <img src="Motichoor laddu/Motichoor-laddu-900x600.jpg" alt="Product 3">
                <p>Motichur Laddo 250g</p>
                <span>₹280</span>
            </div>
            <div class="product-card" onclick="openProduct('drygrapes_page.php')">
                <img src="Dry grapes img/dry-grapes-coorg-dryfruits-kishmish-coorg.20240815000342.webp" alt="Product 4">
                <p>Dry Grapes 250g</p>
                <span>₹250</span>
            </div>
            <div class="product-card" onclick="openProduct('walnut_page.php')">
                <img src="Walnut img/how-many-walnuts-should-you-eat-a-day.jpg" alt="Product 5">
                <p>Walnut 250g</p>
                <span>₹480</span>
            </div>
            <div class="product-card" onclick="openProduct('pista_page.php')">
                <img src="Pista img/Pista.jpg" alt="Product 6">
                <p>pista 250g</p>
                <span>₹320</span>
            </div>
            <div class="product-card" onclick="openProduct('besanladdoo_page.php')">
                <img src="Besan laddu/Besan_Laddu.webp" alt="Product 7">
                <p>Besan laddoo 500g</p>
                <span>₹180</span>
            </div>
        </div>
    </div>


    <!-- Footer -->
    <?php include("includes/footer.php"); ?>

    <script>
        // Change image when clicking thumbnail
        function changeImage(element) {
            document.getElementById('product-image').src = element.src;
        }

        // Price mapping based on weight
        const priceData = {
            "250g": {
                price: 345,
                oldPrice: 375,
                discount: 8
            },
            "500g": {
                price: 600,
                oldPrice: 750,
                discount: 20
            },
            "1kg": {
                price: 1155,
                oldPrice: 1500,
                discount: 23
            },
            "2kg": {
                price: 2200,
                oldPrice: 2700,
                discount: 18
            }
        };

        // Select quantity & update price
        function selectQuantity(button) {
            // Remove active from all buttons
            document.querySelectorAll('.quantity button').forEach(btn => btn.classList.remove('active'));

            // Add active to clicked one
            button.classList.add('active');

            // Get selected weight text (500g, 1kg, etc.)
            let weight = button.innerText.trim();

            // Update price fields
            if (priceData[weight]) {
                document.querySelector('.price').innerHTML =
                    `₹${priceData[weight].price} <span class="old-price">₹${priceData[weight].oldPrice}</span> <span class="discount">${priceData[weight].discount}% off</span>`;
            }
        }

        function openProduct(url) {
            window.location.href = url;
        }


        // ✅ NEW PINCODE FUNCTION (ADDED ONLY)
        function checkPincode() {
            let pincode = document.getElementById("pincode").value;
            let result = document.getElementById("delivery-result");

            fetch("check_pincode.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: "pincode=" + pincode
                })
                .then(res => res.text())
                .then(data => {
                    if (data === "available") {
                        result.innerHTML = "✅ Delivery available";
                        result.style.color = "green";
                    } else {
                        result.innerHTML = "❌ Not available";
                        result.style.color = "red";
                    }
                });
        }
    </script>
</body>

</html>