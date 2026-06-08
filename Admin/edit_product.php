<?php
include '../config/db.php';
session_start();

// GET ID SAFE
$id = intval($_GET['id']);

// FETCH PRODUCT
$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

// FETCH CATEGORIES
$categories = $conn->query("SELECT * FROM categories");

// UPDATE
if (isset($_POST['update'])) {

  $name = trim($_POST['name']);
  $price = trim($_POST['price']);
  $offer_price = trim($_POST['offer_price']);
  $stock = trim($_POST['stock']);
  $category_id = $_POST['category_id'];

  // IMAGE UPLOAD
  $image = $product['image']; // default old image

  if (!empty($_FILES['image']['name'])) {
    $image = time() . "_" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../Admin/uploads/" . $image);
  }

  // Validation
  if ($name == "" || $price == "" || $stock == "" || $category_id == "") {
    $error = "All fields required!";
  } else {

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, offer_price=?, stock=?, category_id=?, image=? WHERE id=?");
    $stmt->bind_param("sdiissi", $name, $price, $offer_price, $stock, $category_id, $image, $id);
    $stmt->execute();

    header("Location: products.php?success=updated");
    exit();
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <title>Edit Product</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f1f5f9;
    }

    .card {
      max-width: 500px;
      margin: auto;
      margin-top: 60px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    img.preview {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 10px;
    }
  </style>

</head>

<body>

  <div class="card p-4">

    <h4>Edit Product</h4>

    <?php if (isset($error)) { ?>
      <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

      <!-- NAME -->
      <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control"
          value="<?php echo $product['name']; ?>">
      </div>

      <!-- PRICE -->
      <div class="mb-3">
        <label>Price</label>
        <input type="number" name="price" class="form-control"
          value="<?php echo $product['price']; ?>">
      </div>

      <!-- OFFER PRICE -->
      <div class="mb-3">
        <label>Offer Price</label>
        <input type="number" name="offer_price" class="form-control"
          value="<?php echo $product['offer_price']; ?>">
      </div>

      <!-- STOCK -->
      <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control"
          value="<?php echo $product['stock']; ?>">
      </div>

      <!-- CATEGORY -->
      <div class="mb-3">
        <label>Category</label>
        <select name="category_id" class="form-control">

          <option value="">-- Select Category --</option>

          <?php while ($cat = $categories->fetch_assoc()) { ?>
            <option value="<?php echo $cat['category_id']; ?>"
              <?php if ($cat['category_id'] == $product['category_id']) echo 'selected'; ?>>
              <?php echo $cat['name']; ?>
            </option>
          <?php } ?>

        </select>
      </div>

      <!-- IMAGE -->
      <div class="mb-3">
        <label>Product Image</label><br>

        <!-- OLD IMAGE -->
        <img src="../Admin/uploads/<?php echo $product['image']; ?>" class="preview">

        <input type="file" name="image" class="form-control">
      </div>

      <button name="update" class="btn btn-success w-100">Update Product</button>

      <a href="products.php" class="btn btn-secondary w-100 mt-2">Back</a>

    </form>

  </div>

</body>

</html>