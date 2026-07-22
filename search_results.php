<?php
require_once __DIR__ . '/config/db.php';

$q = trim($_GET['q'] ?? '');
$original_q = $q;

$products = [];
if ($q !== '') {
  $like = '%' . $q . '%';
  $sql = "SELECT id, name, price, offer_price, image, description FROM products WHERE name LIKE ? AND status = 1 ORDER BY name ASC LIMIT 200";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $like);
  $stmt->execute();
  $res = $stmt->get_result();
  while ($row = $res->fetch_assoc()) {
    $products[] = $row;
  }
  $stmt->close();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Search results for "<?= htmlspecialchars($q) ?>"</title>
  <link rel="stylesheet" href="assets/css/header.css">
  <link rel="stylesheet" href="assets/css/footer.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8fafc;
      margin: 0;
      color: #1e293b;
    }

    main {
      max-width: 1200px;
      margin: 0 auto;
      padding: 40px 20px;
    }

    h1 {
      font-size: 24px;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 24px;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .product-card {
      border: 1px solid #e2e8f0;
      padding: 16px;
      border-radius: 12px;
      background: #fff;
      text-decoration: none;
      color: inherit;
      display: flex;
      flex-direction: column;
      transition: transform 0.2s, box-shadow 0.2s;
      box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }

    .product-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.05);
      border-color: #cbd5e1;
    }

    .product-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      display: block;
      margin-bottom: 12px;
      border-radius: 8px;
    }

    .product-card h3 {
      font-size: 15px;
      font-weight: 600;
      margin: 0 0 6px 0;
      color: #334155;
    }

    .product-card .price {
      font-size: 16px;
      font-weight: 700;
      color: #f57c00;
      margin: auto 0 0 0;
    }

    /* AI Loading and Banner Styles */
    .ai-banner {
      background: #fffbeb;
      border: 1px solid #fef3c7;
      color: #b45309;
      padding: 12px 18px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 14px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .status-container {
      background: #fff;
      border: 1px solid #e2e8f0;
      padding: 20px;
      border-radius: 12px;
      text-align: center;
      color: #64748b;
      font-size: 14px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }

    .spinner {
      width: 24px;
      height: 24px;
      border: 3px solid #e2e8f0;
      border-top-color: #f57c00;
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin: 0 auto 12px auto;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/includes/header.php'; ?>
  <main>
    <h1 id="search-title">Search results for "<?= htmlspecialchars($q) ?>"</h1>
    <div id="ai-banner-container" style="display: none;"></div>
    <div id="search-results-wrapper">
      <?php if (!empty($products)): ?>
        <!-- Synchronous DB matches found -->
        <div class="product-grid">
          <?php foreach ($products as $p): ?>
            <?php $price = (!empty($p['offer_price']) && $p['offer_price'] > 0) ? $p['offer_price'] : $p['price']; ?>
            <a class="product-card" href="product.php?id=<?= (int) $p['id'] ?>">
              <?php if (!empty($p['image'])): ?>
                <img src="Admin/uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
              <?php endif; ?>
              <h3><?= htmlspecialchars($p['name']) ?></h3>
              <p class="price">₹<?= htmlspecialchars($price) ?></p>
            </a>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <!-- Empty state, trigger async AI check -->
        <div id="loading-status-box" class="status-container">
          <div class="spinner"></div>
          <div>Checking with AI smart search for spelling corrections...</div>
        </div>
        <div id="empty-state-box" class="status-container" style="display: none;">
          <div>No products found matching your search. Please try a different query! 🍬</div>
        </div>
        <div class="product-grid" id="async-product-grid"></div>
      <?php endif; ?>
    </div>
  </main>
  <?php if (empty($products) && $q !== ''): ?>
    <script>
      document.addEventListener("DOMContentLoaded", function() {
        const query = <?= json_encode($original_q) ?>;
        const loadingBox = document.getElementById("loading-status-box");
        const emptyBox = document.getElementById("empty-state-box");
        const grid = document.getElementById("async-product-grid");
        const bannerContainer = document.getElementById("ai-banner-container");
        const titleHeader = document.getElementById("search-title");

        fetch("ai_search_suggest.php?q=" + encodeURIComponent(query))
          .then(res => res.json())
          .then(data => {
            loadingBox.style.display = "none";

            if (data.corrected && data.products.length > 0) {
              // Show AI Suggestion Banner
              titleHeader.innerText = 'Search results for "' + data.corrected_q + '"';
              bannerContainer.innerHTML = `
                <div class="ai-banner">
                  🔍 AI Smart Search: Showing results for <strong>"${data.corrected_q}"</strong> instead of "${query}".
                </div>
              `;
              bannerContainer.style.display = "block";

              // Append products dynamically
              data.products.forEach(p => {
                let imgHtml = p.image ? `<img src="Admin/uploads/${p.image}" alt="${p.name}">` : '';
                grid.innerHTML += `
                  <a class="product-card" href="product.php?id=${p.id}">
                    ${imgHtml}
                    <h3>${p.name}</h3>
                    <p class="price">₹${p.price}</p>
                  </a>
                `;
              });
            } else {
              emptyBox.style.display = "block";
            }
          })
          .catch(() => {
            loadingBox.style.display = "none";
            emptyBox.style.display = "block";
          });
      });
    </script>
  <?php endif; ?>
  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>