<?php
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Modern Product Page</title>
  <link rel="stylesheet" href="assets/css/footer.css">
  <script src="https://cdn.tailwindcss.com">
    /* SLIDER SCRIPT */
    let slides = document.querySelectorAll('.slide');
    let dots = document.querySelectorAll('.dot');
    let current = 0;

    function showSlide(index) {
      slides.forEach((s, i) => {
        s.style.opacity = i === index ? '1' : '0';
        dots[i].classList.remove('bg-white');
        dots[i].classList.add('bg-gray-400');
      });
      dots[index].classList.add('bg-white');
      current = index;
    }

    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => showSlide(i));
    });

    setInterval(() => {
      let next = (current + 1) % slides.length;
      showSlide(next);
    }, 3000);

    /* TEST CASES FOR SLIDER */
    console.assert(slides.length === 3, 'Slider should have 3 slides');
    console.assert(dots.length === 3, 'Slider dots mismatch');
  </script>

  <style>
    .fade-in {
      animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .btn-animate:hover {
      transform: scale(1.05);
      transition: 0.3s;
    }
  </style>
</head>

<body class="bg-gray-100 font-sans">

  <!-- ===== HEADER ===== -->
  <?php include("includes/header.php"); ?>

  <div class="max-w-7xl mx-auto p-6 fade-in">

    <!-- TOP ADVERTISEMENT HERO SLIDER -->
    <div class="relative rounded-2xl overflow-hidden shadow-lg mb-10">

      <!-- Slides -->
      <div id="slider" class="relative h-[300px]">
        <div class="slide absolute inset-0 transition-opacity duration-700 opacity-100">
          <img src="https://via.placeholder.com/1200x300/000000/FFFFFF?text=Premium+Dry+Fruits" class="w-full h-full object-cover" />
          <div class="absolute inset-0 bg-black/40 flex flex-col justify-center items-center text-white">
            <h2 class="text-3xl font-bold">Premium Quality</h2>
            <p>Healthy & Fresh Products</p>
          </div>
        </div>

        <div class="slide absolute inset-0 transition-opacity duration-700 opacity-0">
          <img src="https://via.placeholder.com/1200x300/1a1a1a/FFFFFF?text=Special+Offer" class="w-full h-full object-cover" />
          <div class="absolute inset-0 bg-black/40 flex flex-col justify-center items-center text-white">
            <h2 class="text-3xl font-bold">Flat 20% OFF</h2>
            <p>On First Order</p>
          </div>
        </div>

        <div class="slide absolute inset-0 transition-opacity duration-700 opacity-0">
          <img src="https://via.placeholder.com/1200x300/333333/FFFFFF?text=Healthy+Lifestyle" class="w-full h-full object-cover" />
          <div class="absolute inset-0 bg-black/40 flex flex-col justify-center items-center text-white">
            <h2 class="text-3xl font-bold">Stay Fit</h2>
            <p>Daily Nutrition Boost</p>
          </div>
        </div>
      </div>

      <!-- Dots -->
      <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
        <span class="dot w-3 h-3 bg-white rounded-full cursor-pointer"></span>
        <span class="dot w-3 h-3 bg-gray-400 rounded-full cursor-pointer"></span>
        <span class="dot w-3 h-3 bg-gray-400 rounded-full cursor-pointer"></span>
      </div>
    </div>

    <!-- Product Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 bg-white p-6 rounded-2xl shadow-lg">

      <!-- Image Gallery -->
      <div>
        <img id="mainImage" src="https://via.placeholder.com/500" class="rounded-xl w-full h-[400px] object-cover transition duration-300 hover:scale-105" />

        <div class="flex gap-3 mt-4">
          <img src="https://via.placeholder.com/100" onclick="changeImage(this)" class="w-20 h-20 rounded-lg cursor-pointer border-2 hover:border-black" />
          <img src="https://via.placeholder.com/101" onclick="changeImage(this)" class="w-20 h-20 rounded-lg cursor-pointer border-2 hover:border-black" />
          <img src="https://via.placeholder.com/102" onclick="changeImage(this)" class="w-20 h-20 rounded-lg cursor-pointer border-2 hover:border-black" />
        </div>
      </div>

      <!-- Product Info -->
      <div class="flex flex-col justify-between">
        <div>
          <h1 class="text-3xl font-bold mb-3">Premium Dry Fruits Mix</h1>
          <p class="text-gray-500 mb-4">High-quality almonds, cashews, and raisins for daily nutrition.</p>

          <div id="price" class="text-2xl font-semibold text-green-600 mb-4">₹499</div>

          <!-- Quantity -->
          <div class="flex items-center gap-4 mb-6">
            <button onclick="decreaseQty()" class="px-3 py-1 bg-gray-200 rounded">-</button>
            <span id="qty">1</span>
            <button onclick="increaseQty()" class="px-3 py-1 bg-gray-200 rounded">+</button>
          </div>

          <!-- Buttons -->
          <div class="flex gap-4">
            <button onclick="addToCart(<?php echo $product['id']; ?>)" class="bg-black text-white px-6 py-3 rounded-xl btn-animate">Add to Cart</button>
            <button onclick="buyNow()" class="bg-green-600 text-white px-6 py-3 rounded-xl btn-animate">Buy Now</button>
          </div>
        </div>

        <!-- Extra Info -->
        <div class="mt-6 text-sm text-gray-500">
          <p>✔ Free Delivery</p>
          <p>✔ 7 Days Return</p>
        </div>
      </div>
    </div>

    <!-- Advertisement Banner -->
    <div class="mt-10 rounded-2xl overflow-hidden shadow-lg relative fade-in">
      <img src="https://via.placeholder.com/1200x300" class="w-full h-[250px] object-cover" />
      <div class="absolute inset-0 bg-black/40 flex flex-col justify-center items-center text-white text-center p-4">
        <h2 class="text-3xl font-bold mb-2">🔥 Special Offer</h2>
        <p class="mb-4">Get 20% OFF on your first order!</p>
        <button class="bg-yellow-400 text-black px-6 py-2 rounded-xl btn-animate">Shop Now</button>
      </div>
    </div>

    <!-- Description Section -->
    <div class="mt-10 bg-white p-6 rounded-2xl shadow fade-in">
      <h2 class="text-xl font-bold mb-3">Product Description</h2>
      <p class="text-gray-600">This premium mix includes carefully selected dry fruits packed with nutrients. Perfect for snacks and gifting.</p>
    </div>

    <!-- Related Products -->
    <div class="mt-10 fade-in">
      <h2 class="text-xl font-bold mb-5">Related Products</h2>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

        <div class="bg-white p-4 rounded-xl shadow hover:shadow-lg transition cursor-pointer">
          <img src="https://via.placeholder.com/200" class="rounded-lg mb-3" />
          <h3 class="font-semibold">Cashew Pack</h3>
          <p class="text-green-600">₹299</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow hover:shadow-lg transition cursor-pointer">
          <img src="https://via.placeholder.com/201" class="rounded-lg mb-3" />
          <h3 class="font-semibold">Almond Pack</h3>
          <p class="text-green-600">₹399</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow hover:shadow-lg transition cursor-pointer">
          <img src="https://via.placeholder.com/202" class="rounded-lg mb-3" />
          <h3 class="font-semibold">Raisin Pack</h3>
          <p class="text-green-600">₹199</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow hover:shadow-lg transition cursor-pointer">
          <img src="https://via.placeholder.com/203" class="rounded-lg mb-3" />
          <h3 class="font-semibold">Mixed Nuts Box</h3>
          <p class="text-green-600">₹599</p>
        </div>

      </div>
    </div>

  </div>


  <!-- ===== Footer ===== -->
  <?php include("includes/footer.php"); ?>

  <script>
    function changeImage(el) {
      document.getElementById('mainImage').src = el.src;
    }

    const basePrice = 499;

    function addToCart(product_id) {

      let qty = parseInt(document.getElementById('qty').innerText);

      fetch("/Laddoo/add-to-cart.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },
          body: `product_id=${product_id}&qty=${qty}`
        })
        .then(res => res.text())
        .then(data => {

          console.log("SERVER RESPONSE:", data.trim());

          if (data.trim() === "success") {
            alert("Added to cart 🛒");
            updateCartCount(); // 🔥 live update call
          } else if (data.trim() === "invalid_product") {
            alert("Product ID galat hai ❌");
          } else if (data.trim() === "login_required") {
            alert("Login required ⚠️");
            window.location.href = "login.php";
          } else {
            alert("Error: " + data);
          }

        })
        .catch(err => {
          console.log("Fetch Error:", err);
        });
    }

    function buyNow() {

      let qty = parseInt(document.getElementById('qty').innerText);
      let total = basePrice * qty;

      let product = {
        name: "Premium Dry Fruits Mix",
        price: basePrice,
        qty: qty,
        total: total,
        img: document.getElementById('mainImage').src
      };

      // 👉 Buy Now ke liye alag storage (optional but best practice)
      localStorage.setItem("buyNowProduct", JSON.stringify(product));

      // 👉 direct redirect to buy-now page
      window.location.href = "buy_now.php";
    }

    console.assert(document.getElementById('qty').innerText == '1', 'Default quantity should be 1');
    console.assert(document.querySelectorAll('img').length >= 4, 'Images should be present on page');
  </script>


  <script>
    function updateCartCount() {

      fetch("/Laddoo/get-cart-count.php")
        .then(res => res.text())
        .then(count => {

          console.log("Cart Count:", count);

          let cartElement = document.getElementById("cart-count");

          if (cartElement) {
            cartElement.innerText = count;
          }

        })
        .catch(err => {
          console.log("Count Error:", err);
        });
    }

    function updatePrice() {
      let qty = parseInt(document.getElementById('qty').innerText);
      let total = basePrice * qty;
      document.getElementById('price').innerText = "₹" + total;
    }

    function increaseQty() {
      let qty = document.getElementById('qty');
      qty.innerText = parseInt(qty.innerText) + 1;
      updatePrice();
    }

    function decreaseQty() {
      let qty = document.getElementById('qty');
      if (parseInt(qty.innerText) > 1) {
        qty.innerText = parseInt(qty.innerText) - 1;
        updatePrice();
      }
    }


    document.addEventListener("DOMContentLoaded", function() {
      updateCartCount();
    });
  </script>


  <!--  <script>
    const basePrice = <?php echo $product['price']; ?>;
  </script>  -->

</body>

</html>