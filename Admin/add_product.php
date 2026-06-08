<?php
include '../config/db.php';

if (isset($_POST['add'])) {

  $name = $_POST['name'];
  $price = $_POST['price'];
  $stock = $_POST['stock'];
  $category = $_POST['category'];
  $offer_price = $_POST['offer_price'];

  // Image upload
  $image = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];
  move_uploaded_file($tmp, "../Admin/uploads/" . $image);

  $stmt = $conn->prepare("INSERT INTO products (name,price,stock,category,image,offer_price) VALUES (?,?,?,?,?,?)");
  $stmt->bind_param("sdiisd", $name, $price, $stock, $category, $image, $offer_price);
  $stmt->execute();

  header("Location: products.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Add Product</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #eef2ff, #f8fafc);
      font-family: 'Segoe UI', sans-serif;
    }

    .card {
      max-width: 600px;
      margin: auto;
      margin-top: 50px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      border: none;
    }

    .form-control {
      border-radius: 10px;
      padding: 10px;
    }

    .btn-primary {
      border-radius: 10px;
      padding: 10px;
      font-weight: 600;
    }

    .preview {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 12px;
      display: none;
      margin-top: 10px;
    }

    h4 {
      font-weight: 600;
    }
  </style>
</head>

<body>

  <div class="card p-4">

    <h4 class="mb-3 text-center">Add New Product</h4>

    <form method="POST" enctype="multipart/form-data">

      <div class="mb-3">
        <label>Product Name</label>
        <input name="name" class="form-control" placeholder="Enter product name" required>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label>Price</label>
          <input name="price" type="number" class="form-control" placeholder="₹ Price" required>
        </div>

        <div class="col-md-6 mb-3">
          <label>Offer Price</label>
          <input name="offer_price" type="number" class="form-control" placeholder="₹ Offer Price">
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label>Stock</label>
          <input name="stock" type="number" class="form-control" placeholder="Stock quantity" required>
        </div>

        <div class="col-md-6 mb-3">
          <label>Category</label>
          <select name="category" class="form-control">
            <option value="Sweets">Sweets</option>
            <option value="Dry Fruits">Dry Fruits</option>
          </select>
        </div>
      </div>

      <div class="mb-3">
        <label>Product Image</label>
        <input type="file" name="image" class="form-control" onchange="previewImage(event)">
        <img id="preview" class="preview">
      </div>

      <button name="add" class="btn btn-primary w-100">Add Product</button>

      <a href="products.php" class="btn btn-light w-100 mt-2">Back</a>

    </form>

  </div>

  <!-- JS -->
  <script>
    function previewImage(event) {
      let reader = new FileReader();
      reader.onload = function() {
        let output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = "block";
      }
      reader.readAsDataURL(event.target.files[0]);
    }
  </script>

</body>

</html>