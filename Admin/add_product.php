<?php
include '../config/db.php';

if (isset($_POST['add'])) {

  $name = $_POST['name'];
  $price = $_POST['price'];
  $stock = $_POST['stock'];
  $category_id = $_POST['category_id'];
  $offer_price = $_POST['offer_price'];

  // Image upload
  $image = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];
  move_uploaded_file($tmp, "../Admin/uploads/" . $image);

  $stmt = $conn->prepare("INSERT INTO products (name,price,stock,category_id,image,offer_price) VALUES (?,?,?,?,?,?)");
  $stmt->bind_param("sdiisd", $name, $price, $stock, $category_id, $image, $offer_price);
  $stmt->execute();

  // Product ID
  $product_id = $conn->insert_id;

  // Homepage Slider
  if (isset($_POST['show_slider'])) {

    // Slider Data
    $slider_title = $_POST['slider_title'];
    $slider_description = $_POST['slider_description'];
    $bg_color = $_POST['bg_color'];
    $sort_order = (int)$_POST['sort_order'];
    $status = 1;

    // Default Product Image
    $left_image = $image;
    $right_image = $image;

    // Left Image Upload
    if (!empty($_FILES['left_image']['name'])) {

      $left_image = time() . "_" . $_FILES['left_image']['name'];

      move_uploaded_file(
        $_FILES['left_image']['tmp_name'],
        "../Admin/uploads/" . $left_image
      );
    }

    // Right Image Upload
    if (!empty($_FILES['right_image']['name'])) {

      $right_image = time() . "_" . $_FILES['right_image']['name'];

      move_uploaded_file(
        $_FILES['right_image']['tmp_name'],
        "../Admin/uploads/" . $right_image
      );
    }

    $slider = $conn->prepare("
        INSERT INTO sliders
        (
            product_id,
            title,
            description,
            left_image,
            right_image,
            bg_color,
            sort_order,
            status
        )
        VALUES
        (?,?,?,?,?,?,?,?)
    ");

    $slider->bind_param(
      "isssssii",
      $product_id,
      $slider_title,
      $slider_description,
      $left_image,
      $right_image,
      $bg_color,
      $sort_order,
      $status
    );

    $slider->execute();
  }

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
          <select name="category_id" class="form-control">
            <option value="1">Sweets</option>
            <option value="2">Dry Fruits</option>
          </select>
        </div>
      </div>

      <div class="mb-3">
        <label>Product Image</label>
        <input type="file" name="image" class="form-control" onchange="previewImage(event)">
        <img id="preview" class="preview">
      </div>

      <hr>

      <h5 class="mt-4 mb-3">🏠 Homepage Slider (Optional)</h5>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox"
          id="show_slider"
          name="show_slider"
          value="1">

        <label class="form-check-label" for="show_slider">
          Show this product on Homepage Slider
        </label>
      </div>

      <div id="sliderFields" style="display:none;">

        <div class="mb-3">
          <label>Slider Title</label>
          <input type="text"
            name="slider_title"
            class="form-control"
            placeholder="Slider title">
        </div>

        <div class="mb-3">
          <label>Slider Description</label>
          <textarea
            name="slider_description"
            class="form-control"
            rows="3"
            placeholder="Slider description"></textarea>
        </div>

        <div class="row">

          <div class="col-md-6 mb-3">
            <label>Left Slider Image</label>
            <input type="file"
              name="left_image"
              class="form-control">
          </div>

          <div class="col-md-6 mb-3">
            <label>Right Slider Image</label>
            <input type="file"
              name="right_image"
              class="form-control">
          </div>

        </div>

        <div class="row">

          <div class="col-md-6 mb-3">
            <label>Background Color</label>
            <input type="color"
              name="bg_color"
              class="form-control form-control-color"
              value="#FFD700">
          </div>

          <div class="col-md-6 mb-3">
            <label>Slider Order</label>
            <input type="number"
              name="sort_order"
              class="form-control"
              value="1">
          </div>

        </div>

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

  <script>
    const sliderCheckbox =
      document.getElementById("show_slider");

    const sliderFields =
      document.getElementById("sliderFields");

    sliderCheckbox.addEventListener("change", function() {

      if (this.checked) {

        sliderFields.style.display = "block";

      } else {

        sliderFields.style.display = "none";

      }

    });
  </script>

</body>

</html>