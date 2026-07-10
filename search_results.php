<?php
require_once __DIR__ . '/config/db.php';

$q = trim($_GET['q'] ?? '');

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
}
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Search results for <?= htmlspecialchars($q) ?></title>
  <link rel="stylesheet" href="assets/css/header.css">
  <style>
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 16px;
      margin: 20px;
    }

    .product-card {
      border: 1px solid #ddd;
      padding: 12px;
      border-radius: 6px;
      background: #fff;
      text-decoration: none;
      color: inherit;
      display: block;
    }

    .product-card img {
      max-width: 100%;
      height: 150px;
      object-fit: cover;
      display: block;
      margin-bottom: 8px;
      border-radius: 6px;
    }

    main {
      padding: 0 20px 40px;
    }
  </style>
</head>

<body>
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main>
    <h1>Search results for "<?= htmlspecialchars($q) ?>"</h1>

    <?php if (empty($products)): ?>
      <p>No products found.</p>
    <?php else: ?>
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
    <?php endif; ?>
  </main>

</body>

</html>