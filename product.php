<?php
session_start();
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

$image = "admin/uploads/" . $product['image'];

$price = (!empty($product['offer_price']) && $product['offer_price'] > 0)
  ? $product['offer_price']
  : $product['price'];

$similar = $conn->query("
SELECT * FROM products
WHERE id != $id AND status=1
LIMIT 7
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $product['name']; ?></title>
  <link rel="stylesheet" href="assets/css/footer.css">

  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      margin: 0;
      padding: 0;
    }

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
      cursor: pointer;
    }

    section {
      background: #fff;
      margin: 20px;
      padding: 20px;
      border-radius: 8px;
    }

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

  <?php include("includes/header.php"); ?>

  <main class="product-main">

    <section class="product-images">
      <div class="main-image">
        <img id="product-image" src="<?php echo $image; ?>">
      </div>

      <div class="thumbnail-list">
        <img src="<?php echo $image; ?>" onclick="changeImage(this)">
        <img src="<?php echo $image; ?>" onclick="changeImage(this)">
        <img src="<?php echo $image; ?>" onclick="changeImage(this)">
        <img src="<?php echo $image; ?>" onclick="changeImage(this)">
      </div>
    </section>

    <section class="product-info">

      <h1><?php echo $product['name']; ?></h1>

      <p class="rating">⭐⭐⭐⭐ 4.5 | 230 Ratings</p>

      <p class="price" id="priceDisplay">
        ₹<?php echo $price; ?>
        <span class="old-price">₹<?php echo $price + 200; ?></span>
        <span class="discount">20% off</span>
      </p>

      <div class="offers">
        <h3>Available Offers</h3>
        <ul>
          <li>5% cashback on Laddoo Pay Card</li>
          <li>10% off up to ₹100 on orders above ₹1000</li>
        </ul>
      </div>

      <div class="quantity">
        <button onclick="selectQuantity(this,0.25)">250g</button>
        <button onclick="selectQuantity(this,0.5)">500g</button>
        <button class="active" onclick="selectQuantity(this,1)">1kg</button>
        <button onclick="selectQuantity(this,2)">2kg</button>
      </div>

      <form action="add_to_cart.php" method="POST">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <button type="submit" class="add-to-cart">Add To Cart</button>
      </form>

      <a href="order_now.php?id=<?php echo $product['id']; ?>">
        <button class="add-to-cart">Order Now</button>
      </a>

    </section>
  </main>

  <section class="delivery-section">
    <h2>Delivery Details</h2>

    <input type="text" id="pincode" placeholder="Enter pincode">
    <button onclick="checkPincode()">Check</button>

    <p id="delivery-result"></p>
    <p>Delivery by <strong>Tomorrow</strong> | Free Delivery</p>
  </section>

  <section class="product-spec">
    <h2>Product Specifications</h2>
    <ul>
      <li>Premium Quality Dry Fruits</li>
      <li>Fresh & Hygienically Packed</li>
    </ul>
  </section>

  <section class="reviews">
    <h2>Customer Reviews</h2>
    <div><strong>Ramesh:</strong> ⭐⭐⭐⭐ Excellent!</div>
    <div><strong>Priya:</strong> ⭐⭐⭐⭐⭐ Best quality</div>
  </section>

  <div class="similar-products">
    <h3>Similar Products</h3>

    <div class="product-list">

      <?php while ($item = $similar->fetch_assoc()) { ?>
        <div class="product-card"
          onclick="openProduct('product.php?id=<?php echo $item['id']; ?>')">

          <img src="admin/uploads/<?php echo $item['image']; ?>">

          <p><?php echo $item['name']; ?></p>

          <span>₹<?php echo $item['price']; ?></span>

        </div>
      <?php } ?>

    </div>
  </div>

  <?php include("includes/footer.php"); ?>

  <script>
    let basePrice = <?php echo $price; ?>;

    function changeImage(element) {
      document.getElementById('product-image').src = element.src;
    }

    function selectQuantity(button, multiplier) {

      document.querySelectorAll('.quantity button')
        .forEach(btn => btn.classList.remove('active'));

      button.classList.add('active');

      let newPrice = basePrice * multiplier;

      document.getElementById('priceDisplay').innerHTML =
        `₹${newPrice}
<span class="old-price">₹${newPrice+200}</span>
<span class="discount">20% off</span>`;
    }

    function openProduct(url) {
      window.location.href = url;
    }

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