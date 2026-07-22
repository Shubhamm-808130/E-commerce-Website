<?php
require_once __DIR__ . '/config/db.php';
include 'upload_validator.php';
include_once __DIR__ . '/../config/session.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
  header("Location: products.php");
  exit();
}

$isCollectionProduct = in_array($id, [84, 85, 86, 88, 98, 120]);

$sliderStmt = $conn->prepare("SELECT * FROM sliders WHERE product_id=? LIMIT 1");
$sliderStmt->bind_param("i", $id);
$sliderStmt->execute();
$existingSlider = $sliderStmt->get_result()->fetch_assoc();

$categoriesResult = $conn->query("SELECT * FROM categories");
$categories = [];
while ($cat = $categoriesResult->fetch_assoc()) {
  $categories[] = $cat;
}

$uploadDir = __DIR__ . "/uploads/";

function sliderImageSrc($filename)
{
  if (empty($filename)) {
    return '';
  }
  if (strpos($filename, '/') !== false) {
    return '../' . $filename;
  }
  return '../Admin/uploads/' . $filename;
}

if (isset($_POST['update'])) {

  $name = trim($_POST['name']);
  $price = trim($_POST['price']);
  $offer_price = trim($_POST['offer_price']);
  $stock = trim($_POST['stock']);
  $category_id = $_POST['category_id'];

  $image = $product['image'];
  $image2 = $product['image2'] ?? null;
  $image3 = $product['image3'] ?? null;
  $image4 = $product['image4'] ?? null;
  $imageError = false;

  $uploadedImage = validateAndSaveImage($_FILES['image'] ?? [], $uploadDir);
  if ($uploadedImage === false) {
    $imageError = true;
    $error = "Please upload a valid main image file (jpg, jpeg, png, webp or gif, max 5MB).";
  } elseif ($uploadedImage !== null) {
    $image = $uploadedImage;
  }

  // Handle image2
  if (isset($_FILES['image2'])) {
    $uploadedImage2 = validateAndSaveImage($_FILES['image2'], $uploadDir);
    if ($uploadedImage2 === false) {
      $imageError = true;
      $error = "Please upload a valid Image 2 file.";
    } elseif ($uploadedImage2 !== null) {
      $image2 = $uploadedImage2;
    }
  }

  // Handle image3
  if (isset($_FILES['image3'])) {
    $uploadedImage3 = validateAndSaveImage($_FILES['image3'], $uploadDir);
    if ($uploadedImage3 === false) {
      $imageError = true;
      $error = "Please upload a valid Image 3 file.";
    } elseif ($uploadedImage3 !== null) {
      $image3 = $uploadedImage3;
    }
  }

  // Handle image4
  if (isset($_FILES['image4'])) {
    $uploadedImage4 = validateAndSaveImage($_FILES['image4'], $uploadDir);
    if ($uploadedImage4 === false) {
      $imageError = true;
      $error = "Please upload a valid Image 4 file.";
    } elseif ($uploadedImage4 !== null) {
      $image4 = $uploadedImage4;
    }
  }

  if ($imageError) {
    // don't proceed — $error is already set above
  } elseif ($name == "" || $price == "" || $stock == "" || $category_id == "") {
    $error = "All fields required!";
  } else {

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, offer_price=?, stock=?, category_id=?, image=?, image2=?, image3=?, image4=? WHERE id=?");
    $stmt->bind_param("sdiisssssi", $name, $price, $offer_price, $stock, $category_id, $image, $image2, $image3, $image4, $id);
    $stmt->execute();

    $show_slider = isset($_POST['show_slider']);

    if ($show_slider) {

      $slider_title = trim($_POST['slider_title']);
      $slider_description = trim($_POST['slider_description']);
      $bg_color = $_POST['bg_color'];
      $sort_order = (int)$_POST['sort_order'];

      $left_image = $existingSlider['left_image'] ?? $image;
      $right_image = $existingSlider['right_image'] ?? $image;

      if (!empty($_FILES['left_image']['name'])) {
        $leftUpload = validateAndSaveImage($_FILES['left_image'], $uploadDir);
        if ($leftUpload) {
          $left_image = $leftUpload;
        }
      }

      if (!empty($_FILES['right_image']['name'])) {
        $rightUpload = validateAndSaveImage($_FILES['right_image'], $uploadDir);
        if ($rightUpload) {
          $right_image = $rightUpload;
        }
      }

      if ($existingSlider) {
        $upd = $conn->prepare(
          "UPDATE sliders SET title=?, description=?, left_image=?, right_image=?, bg_color=?, sort_order=?, status=1 WHERE product_id=?"
        );
        $upd->bind_param("sssssii", $slider_title, $slider_description, $left_image, $right_image, $bg_color, $sort_order, $id);
        $upd->execute();
      } else {
        $ins = $conn->prepare(
          "INSERT INTO sliders (product_id, title, description, left_image, right_image, bg_color, sort_order, status) VALUES (?,?,?,?,?,?,?,1)"
        );
        $ins->bind_param("isssssi", $id, $slider_title, $slider_description, $left_image, $right_image, $bg_color, $sort_order);
        $ins->execute();
      }
    } elseif ($existingSlider) {
      $del = $conn->prepare("DELETE FROM sliders WHERE product_id=?");
      $del->bind_param("i", $id);
      $del->execute();
    }

    header("Location: products.php?success=updated");
    exit();
  }
}

$hasSlider = !empty($existingSlider);
$sliderBgColor = $existingSlider['bg_color'] ?? '#FFD700';
if ($sliderBgColor && $sliderBgColor[0] !== '#') {
  $sliderBgColor = '#FFD700';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/dark_mode.css" rel="stylesheet">
  <script src="assets/dark_mode.js"></script>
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

    .preview {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 10px;
    }

    h4 {
      font-weight: 600;
    }
  </style>
</head>
<body>
  <div class="card p-4">
    <h4 class="mb-3 text-center">Edit Product</h4>
    <?php if (isset($error)) { ?>
      <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label>Product Name</label>
        <input type="text" name="name" class="form-control"
          value="<?php echo htmlspecialchars($product['name']); ?>" required>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label>Price</label>
          <input type="number" name="price" class="form-control"
            value="<?php echo htmlspecialchars($product['price']); ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label>Offer Price</label>
          <input type="number" name="offer_price" class="form-control"
            value="<?php echo htmlspecialchars($product['offer_price']); ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label>Stock</label>
          <input type="number" name="stock" class="form-control"
            value="<?php echo htmlspecialchars($product['stock']); ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label>Category</label>
          <select name="category_id" class="form-control" required>
            <option value="">-- Select Category --</option>
            <?php foreach ($categories as $cat) { ?>
              <option value="<?php echo $cat['category_id']; ?>"
                <?php if ($cat['category_id'] == $product['category_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($cat['name']); ?>
              </option>
            <?php } ?>
          </select>
        </div>
      </div>
      <div class="row">
        <!-- Main Image -->
        <div class="col-md-3 col-sm-6 mb-3">
          <label class="fw-bold">Main Product Image *</label><br>
          <?php if (!empty($product['image'])) { ?>
            <img src="<?php echo sliderImageSrc($product['image']); ?>" class="preview mb-2" alt="Product" style="max-height: 100px; display: block;">
          <?php } ?>
          <input type="file" name="image" class="form-control" onchange="previewProductImage(event, 'preview1')">
          <img id="preview1" class="preview mt-2" style="max-height: 100px; display: none;">
        </div>
        <?php if (!$isCollectionProduct) { ?>
          <!-- Image 2 -->
          <div class="col-md-3 col-sm-6 mb-3">
            <label class="fw-bold">Gallery Image 2</label><br>
            <?php if (!empty($product['image2'])) { ?>
              <img src="<?php echo sliderImageSrc($product['image2']); ?>" class="preview mb-2" alt="Gallery 2" style="max-height: 100px; display: block;">
            <?php } ?>
            <input type="file" name="image2" class="form-control" onchange="previewProductImage(event, 'preview2')">
            <img id="preview2" class="preview mt-2" style="max-height: 100px; display: none;">
          </div>
          <!-- Image 3 -->
          <div class="col-md-3 col-sm-6 mb-3">
            <label class="fw-bold">Gallery Image 3</label><br>
            <?php if (!empty($product['image3'])) { ?>
              <img src="<?php echo sliderImageSrc($product['image3']); ?>" class="preview mb-2" alt="Gallery 3" style="max-height: 100px; display: block;">
            <?php } ?>
            <input type="file" name="image3" class="form-control" onchange="previewProductImage(event, 'preview3')">
            <img id="preview3" class="preview mt-2" style="max-height: 100px; display: none;">
          </div>
          <!-- Image 4 -->
          <div class="col-md-3 col-sm-6 mb-3">
            <label class="fw-bold">Gallery Image 4</label><br>
            <?php if (!empty($product['image4'])) { ?>
              <img src="<?php echo sliderImageSrc($product['image4']); ?>" class="preview mb-2" alt="Gallery 4" style="max-height: 100px; display: block;">
            <?php } ?>
            <input type="file" name="image4" class="form-control" onchange="previewProductImage(event, 'preview4')">
            <img id="preview4" class="preview mt-2" style="max-height: 100px; display: none;">
          </div>
        <?php } ?>
      </div>
      <hr>
      <h5 class="mt-4 mb-3">Homepage Slider (Optional)</h5>
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox"
          id="show_slider"
          name="show_slider"
          value="1"
          <?php if ($hasSlider) echo 'checked'; ?>>
        <label class="form-check-label" for="show_slider">
          Show this product on Homepage Slider
        </label>
      </div>
      <div id="sliderFields" style="display:<?php echo $hasSlider ? 'block' : 'none'; ?>;">
        <div class="mb-3">
          <label>Slider Title</label>
          <input type="text"
            name="slider_title"
            class="form-control"
            placeholder="Slider title"
            value="<?php echo htmlspecialchars($existingSlider['title'] ?? ''); ?>">
        </div>
        <div class="mb-3">
          <label>Slider Description</label>
          <textarea
            name="slider_description"
            class="form-control"
            rows="3"
            placeholder="Slider description"><?php echo htmlspecialchars($existingSlider['description'] ?? ''); ?></textarea>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label>Left Slider Image</label>
            <?php if (!empty($existingSlider['left_image'])) { ?>
              <img src="<?php echo sliderImageSrc($existingSlider['left_image']); ?>" class="preview" alt="Left slider">
            <?php } ?>
            <input type="file"
              name="left_image"
              class="form-control"
              onchange="previewImage(event, 'leftPreview')">
            <img id="leftPreview" class="preview" style="display:none;">
          </div>
          <div class="col-md-6 mb-3">
            <label>Right Slider Image</label>
            <?php if (!empty($existingSlider['right_image'])) { ?>
              <img src="<?php echo sliderImageSrc($existingSlider['right_image']); ?>" class="preview" alt="Right slider">
            <?php } ?>
            <input type="file"
              name="right_image"
              class="form-control"
              onchange="previewImage(event, 'rightPreview')">
            <img id="rightPreview" class="preview" style="display:none;">
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label>Background Color</label>
            <input type="color"
              name="bg_color"
              class="form-control form-control-color"
              value="<?php echo htmlspecialchars($sliderBgColor); ?>">
          </div>
          <div class="col-md-6 mb-3">
            <label>Slider Order</label>
            <input type="number"
              name="sort_order"
              class="form-control"
              value="<?php echo htmlspecialchars($existingSlider['sort_order'] ?? '1'); ?>">
          </div>
        </div>
      </div>
      <button name="update" class="btn btn-success w-100">Update Product</button>
      <a href="products.php" class="btn btn-light w-100 mt-2">Back</a>
    </form>
  </div>
  <script>
    function previewProductImage(event, targetId) {
      let reader = new FileReader();
      reader.onload = function() {
        let output = document.getElementById(targetId);
        output.src = reader.result;
        output.style.display = "block";
      }
      if (event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
      }
    }

    const sliderCheckbox = document.getElementById("show_slider");
    const sliderFields = document.getElementById("sliderFields");

    sliderCheckbox.addEventListener("change", function() {
      sliderFields.style.display = this.checked ? "block" : "none";
    });
  </script>
</body>
</html>