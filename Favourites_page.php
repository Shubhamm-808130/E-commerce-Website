<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Favourites - Laddoo</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #fafafa;
    }
    header {
      position: sticky;
      top: 0;
      background: #fff;
      border-bottom: 1px solid #ddd;
      z-index: 1000;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 { margin: 0; font-size: 20px; }
    header nav a {
      margin: 0 10px;
      text-decoration: none;
      color: #333;
    }
    .container {
      max-width: 900px;
      margin: auto;
      padding: 20px;
    }
    .products {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
    .product-card {
      border: 1px solid #ddd;
      border-radius: 10px;
      background: #fff;
      text-align: center;
      overflow: hidden;
      position: relative;
      padding-bottom: 10px;
    }
    .product-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .product-info {
      padding: 10px;
    }
    .product-info h3 { margin: 5px 0; }
    .fav-icon {
      position: absolute;
      top: 10px;
      right: 10px;
      font-size: 20px;
      cursor: pointer;
      transition: 0.3s;
      user-select: none;
      color: red;
    }
    footer {
      background: #333;
      color: #fff;
      text-align: center;
      padding: 15px;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <h1>Laddoo</h1>
    <nav>
      <a href="Myproject.php">Home</a>
    </nav>
  </header>

  <div class="container">
    <h2>My Favourite Products ❤️</h2>
    <section class="products" id="fav-products"></section>
  </div>

  <footer>
    <p>&copy; 2025 Laddoo. All rights reserved.</p>
  </footer>

  <script>
    const productsData = {
      cashew: { name: "Cashew", price: 200, image: "images/cashew.jpg" },
      almond: { name: "Almond", price: 300, image: "images/almond.jpg" },
      raisin: { name: "Raisin", price: 150, image: "images/raisin.jpg" },
      walnut: { name: "Walnut", price: 400, image: "images/walnut.jpg" }
    };

    function loadFavourites() {
      let favs = JSON.parse(localStorage.getItem("favourites")) || [];
      const container = document.getElementById("fav-products");
      container.innerHTML = "";

      if (favs.length === 0) {
        container.innerHTML = "<p>No favourites added yet.</p>";
        return;
      }

      favs.forEach(id => {
        const product = productsData[id];
        if (product) {
          container.innerHTML += `
            <div class="product-card">
              <span class="fav-icon" onclick="removeFromFavourites('${id}')">❤️</span>
              <img src="${product.image}" alt="${product.name}" onclick="goToDetail('${id}')">
              <div class="product-info" onclick="goToDetail('${id}')">
                <h3>${product.name}</h3>
                <p>₹${product.price}</p>
              </div>
            </div>
          `;
        }
      });
    }

    function goToDetail(product) {
      window.location.href = product + "-detail.php";
    }

    function removeFromFavourites(productId) {
      let favs = JSON.parse(localStorage.getItem("favourites")) || [];
      favs = favs.filter(item => item !== productId);
      localStorage.setItem("favourites", JSON.stringify(favs));
      loadFavourites(); // refresh list
    }

    loadFavourites();
  </script>
</body>
</html>
