<?php
include_once __DIR__ . '/../config/session.php';

include(__DIR__ . "/../config/db.php"); // ✅ DB connection

$user = null;
$favIds = [];

if (isset($_SESSION['user_id'])) {
  $user_id = $_SESSION['user_id'];
  $query = "SELECT image, address FROM users WHERE id='$user_id'";
  $result = mysqli_query($conn, $query);

  if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
  }

  // Fetch user favorites
  $favRes = mysqli_query($conn, "SELECT product_id FROM favorites WHERE user_id = '$user_id'");
  if ($favRes) {
    while ($frow = mysqli_fetch_assoc($favRes)) {
      $favIds[] = (int)$frow['product_id'];
    }
  }
}

$current_page = basename($_SERVER['PHP_SELF']); // ✅ ADD KIYA
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laddoo</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/header.css">

  <!-- 🔥 ADD ONLY (NO DELETE) -->
  <style>
    .profile-highlight {
      border: 2px solid #ffca28;
      transition: 0.3s;
    }

    .profile-highlight:hover {
      transform: scale(1.1);
      box-shadow: 0 0 10px rgba(255, 202, 40, 1);
    }

    /* Ensuring card boxes support absolute heart overlays */
    .box,
    .card-box {
      position: relative !important;
    }

    /* Floating Heart overlay */
    .fav-btn {
      position: absolute;
      top: 15px;
      right: 15px;
      background: rgba(255, 255, 255, 0.9);
      border: none;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.2s ease-in-out;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
      z-index: 10;
      padding: 0;
    }

    /* Inline Favorites Button for lists next to cart */
    .fav-btn-inline {
      position: static !important;
      border: 1px solid #ccc !important;
      border-radius: 5px !important;
      width: 38px !important;
      height: 36px !important;
      box-shadow: none !important;
      background: #fff !important;
    }

    .fav-btn-inline:hover {
      background: #f8fafc !important;
      border-color: #cbd5e1 !important;
    }

    .fav-btn i.bi-heart-fill {
      color: #dc3545 !important;
      font-size: 18px;
    }

    .fav-btn i.bi-heart {
      color: #64748b;
      font-size: 18px;
    }

    .fav-btn:hover {
      background: #ffffff;
      transform: scale(1.12);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.12);
    }
  </style>

</head>

<body>

  <!-- HEADER -->
  <div class="header">

    <div class="logo">
      <h1><span class="highlight">LADDOO </span><small>Home Made</small></h1>
      <p>Make Your Mood, Just Sweet</p>
    </div>

    <!-- SEARCH -->
    <div class="search-box">
      <input type="text" id="search" placeholder="Search your taste here..." autocomplete="off">
      <img src="https://img.icons8.com/color/48/search--v1.png" class="search-icon" id="search-icon-btn" alt="Search">
      <div id="suggestions"></div>
    </div>

    <!-- ICONS -->
    <div class="icons">

      <!-- ✅ ADD KIYA: HOME -->
      <a href="Myproject.php" class="icon-link">Home</a>

      <!-- ✅ ADD KIYA: FAVORITES -->
      <a href="favorites.php" class="icon-link">Favorites</a>

      <!-- ✅ ADD KIYA: COLLECTION -->
      <div class="dropdown">
        <a href="#" class="icon-link">Collections ▾</a>
        <div class="dropdown-menu-custom">
          <a href="sbsdetail.php">Season best sellers</a>
          <a href="msdetail.php">Makar Sankranti & Lohri</a>
          <a href="bcdetail.php">Best Combo</a>
          <a href="rbcdetail.php">Raksha Bandhan</a>
          <a href="dsdetail.php">Diwali Special</a>
          <a href="hndetail.php">Healthy & Nutritions</a>
        </div>
      </div>

      <?php if (isset($_SESSION['user_name'])) { ?>

        <div style="display:flex;align-items:center;">
          <div style="display:flex;align-items:center;gap:15px;">

            <!-- ❌ Welcome REMOVED -->
            <!-- <span class="welcome-text">Welcome, <?php echo $_SESSION['user_name']; ?></span> -->

            <!-- Logout -->
            <a href="logout.php" class="icon-link">
              <span>Logout</span>
            </a>

            <!-- Cart (MOVED INSIDE) -->
            <div class="cart-container" onclick="goToCart()">
              🛒<span id="cart-count"></span>
            </div>

            <!-- Profile Image (LAST) -->
            <a href="dashboard.php" class="icon-link">

              <?php
              $img = "default.png";

              if ($user && !empty($user['image'])) {
                $img = $user['image'];
              }

              // 🔥 ADD SAFE PATH + VERSION (NO DELETE)
              $path = "uploads/user_image/" . $img;
              $version = file_exists($path) ? filemtime($path) : time();
              ?>

              <!-- 🔥 ONLY MODIFY THIS LINE -->
              <img src="<?php echo $path; ?>?v=<?php echo $version; ?>"
                class="profile-highlight"
                style="width:45px;height:45px;border-radius:50%;object-fit:cover;">


            </a>

          </div>

        </div>

      <?php } else { ?>

        <a href="#" class="icon-link" data-bs-toggle="modal" data-bs-target="#loginSignupModal">
          <span>Login</span>
        </a>

        <a href="#" class="icon-link" data-bs-toggle="modal" data-bs-target="#loginSignupModal">
          <span>Create Account</span>
        </a>

      <?php } ?>
    </div>
  </div>

  <?php if ($user && !empty($user['address'])) { ?>
    <div class="address-bar">
      📍Deliver to: <?php echo $user['address']; ?>
    </div>
  <?php } ?>


  <!-- MARQUEE -->
  <header>
    <p class="p1">
      <marquee behavior="alternate" scrollamount="1">
        Summer Special OFFER! Flat 10% Discount on First Order of Rs.799/ Free Shipping on Order Above Rs. 1499/-
      </marquee>
    </p>
  </header>

  <!-- SEARCH SCRIPT -->
  <script>
    document.addEventListener("DOMContentLoaded", function() {

      const searchInput = document.querySelector("#search");
      const suggestionsBox = document.querySelector("#suggestions");
      const searchIconBtn = document.querySelector("#search-icon-btn");

      if (!searchInput || !suggestionsBox) return;

      if (searchIconBtn) {
        searchIconBtn.addEventListener("click", function(e) {
          let isMobile = window.innerWidth <= 480;
          let searchBox = document.querySelector(".search-box");
          let query = searchInput.value.trim();

          if (isMobile) {
            if (!searchBox.classList.contains("active")) {
              e.preventDefault();
              searchBox.classList.add("active");
              searchInput.focus();
              return;
            }
          }

          if (query !== "") {
            window.location.href = "search_results.php?q=" + encodeURIComponent(query);
          }
        });
      }

      let debounceTimer = null;

      searchInput.addEventListener("keyup", function(e) {

        let query = this.value.trim();

        if (e.key === "Enter") {
          window.location.href = "search_results.php?q=" + encodeURIComponent(query);
          return;
        }

        clearTimeout(debounceTimer);

        if (query === "") {
          suggestionsBox.style.display = "none";
          return;
        }

        debounceTimer = setTimeout(() => {
          fetch("search.php?q=" + encodeURIComponent(query))
            .then(res => res.json())
            .then(data => {

              suggestionsBox.innerHTML = "";

              if (data.length === 0) {
                suggestionsBox.style.display = "none";
                return;
              }

              suggestionsBox.style.display = "block";

              data.forEach(product => {
                let div = document.createElement("div");
                div.classList.add("suggestion-item");

                div.innerHTML = `
                  <img src="${product.image}" width="36" height="36" style="object-fit:cover;">
                  <span>${product.name}</span>
                  <span style="margin-left:auto; color:#888;">₹${product.price}</span>
                `;

                div.onclick = () => {
                  window.location.href = "product.php?id=" + product.id;
                };

                suggestionsBox.appendChild(div);
              });

            })
            .catch(() => {
              suggestionsBox.style.display = "none";
            });
        }, 200);
      });

      document.addEventListener("click", function(e) {
        if (!document.querySelector(".search-box").contains(e.target)) {
          suggestionsBox.style.display = "none";
          document.querySelector(".search-box").classList.remove("active");
        }
      });

    });
  </script>

  <!-- CART SCRIPT -->
  <script>
    function updateCartCount() {

      fetch("/Laddoo/get-cart-count.php")
        .then(res => res.text())
        .then(count => {

          let countElement = document.getElementById("cart-count");

          let isLoggedIn = <?php echo isset($_SESSION['user_name']) ? 'true' : 'false'; ?>;

          if (!isLoggedIn || count == 0) {
            countElement.style.display = "none";
            return;
          }

          countElement.style.display = "inline";
          countElement.innerText = count;

        })
        .catch(err => {
          console.log("Cart count error:", err);
        });
    }

    function goToCart() {
      window.location.href = "/Laddoo/cart.php";
    }

    // Page load
    document.addEventListener("DOMContentLoaded", updateCartCount);

    // Tab switch / back
    window.addEventListener("focus", updateCartCount);
    window.addEventListener("pageshow", updateCartCount);

    // Global Favorites AJAX Event Delegation
    document.addEventListener("DOMContentLoaded", () => {
      document.addEventListener("click", function(e) {
        const btn = e.target.closest(".fav-btn");
        if (btn) {
          e.preventDefault();
          e.stopPropagation();
          const productId = btn.dataset.id;

          const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
          if (!isLoggedIn) {
            const modalEl = document.getElementById("loginSignupModal");
            if (modalEl) {
              const modal = new bootstrap.Modal(modalEl);
              modal.show();
            } else {
              window.location.href = "login.php";
            }
            return;
          }

          fetch("toggle_favorite.php", {
              method: "POST",
              headers: {
                "Content-Type": "application/x-www-form-urlencoded"
              },
              body: "product_id=" + productId
            })
            .then(res => res.json())
            .then(data => {
              if (data.status === "added") {
                const icon = btn.querySelector("i");
                icon.className = "bi bi-heart-fill";
                btn.setAttribute("title", "Remove from Favorites");
              } else if (data.status === "removed") {
                const icon = btn.querySelector("i");
                icon.className = "bi bi-heart";
                btn.setAttribute("title", "Add to Favorites");

                if (window.location.pathname.endsWith("favorites.php")) {
                  window.location.reload();
                }
              }
            })
            .catch(err => console.error("Error toggling favorite:", err));
        }
      });
    });
  </script>

</body>

</html>