<?php
require_once __DIR__ . '/config/db.php';
include 'upload_validator.php';
include_once __DIR__ . '/../config/session.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

$error = "";
$error_messages = [];
$success_message = "";
$uploadDir = __DIR__ . "/uploads/";

// Fetch categories dynamically
$categories_result = $conn->query("SELECT category_id, name FROM categories ORDER BY name ASC");
$categories = [];
if ($categories_result) {
  while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
  }
}

// ---------------------------------------------
// HANDLE SINGLE PRODUCT UPLOAD
// ---------------------------------------------
if (isset($_POST['add'])) {
  $name = trim($_POST['name']);
  $price = floatval($_POST['price']);
  $stock = intval($_POST['stock']);
  $category_id = intval($_POST['category_id']);
  $offer_price = isset($_POST['offer_price']) && $_POST['offer_price'] !== '' ? floatval($_POST['offer_price']) : null;

  // Image upload
  $image = validateAndSaveImage($_FILES['image'] ?? [], $uploadDir);
  $image2 = validateAndSaveImage($_FILES['image2'] ?? [], $uploadDir);
  $image3 = validateAndSaveImage($_FILES['image3'] ?? [], $uploadDir);
  $image4 = validateAndSaveImage($_FILES['image4'] ?? [], $uploadDir);

  if ($image2 === false || $image2 === null) $image2 = null;
  if ($image3 === false || $image3 === null) $image3 = null;
  if ($image4 === false || $image4 === null) $image4 = null;

  if ($image === false) {
    $error = "Please upload a valid main image file (jpg, jpeg, png, webp or gif, max 5MB).";
  } elseif ($image === null) {
    $error = "Product main image is required.";
  } else {
    $stmt = $conn->prepare("INSERT INTO products (name,price,stock,category_id,image,offer_price,image2,image3,image4) VALUES (?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sdiisdsss", $name, $price, $stock, $category_id, $image, $offer_price, $image2, $image3, $image4);
    $stmt->execute();

    $product_id = $conn->insert_id;

    // Homepage Slider
    if (isset($_POST['show_slider'])) {
      $slider_title = trim($_POST['slider_title']);
      $slider_description = trim($_POST['slider_description']);
      $bg_color = $_POST['bg_color'];
      $sort_order = (int)$_POST['sort_order'];
      $status = 1;

      $left_image = $image;
      $right_image = $image;

      $leftUpload = validateAndSaveImage($_FILES['left_image'] ?? [], $uploadDir);
      if ($leftUpload) {
        $left_image = $leftUpload;
      }

      $rightUpload = validateAndSaveImage($_FILES['right_image'] ?? [], $uploadDir);
      if ($rightUpload) {
        $right_image = $rightUpload;
      }

      $slider = $conn->prepare("
          INSERT INTO sliders
          (product_id, title, description, left_image, right_image, bg_color, sort_order, status)
          VALUES (?,?,?,?,?,?,?,?)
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
    exit();
  }
}

// ---------------------------------------------
// HANDLE MULTIPLE PRODUCTS UPLOAD
// ---------------------------------------------
if (isset($_POST['add_multiple'])) {
  $product_count = (int)$_POST['product_count'];
  $success_count = 0;

  for ($i = 0; $i < $product_count; $i++) {
    // Check if row exists and name is filled
    if (!isset($_POST["name_$i"]) || trim($_POST["name_$i"]) === '') {
      continue;
    }

    $name = trim($_POST["name_$i"]);
    $price = floatval($_POST["price_$i"]);
    $offer_price = isset($_POST["offer_price_$i"]) && $_POST["offer_price_$i"] !== '' ? floatval($_POST["offer_price_$i"]) : null;
    $stock = intval($_POST["stock_$i"]);
    $category_id = intval($_POST["category_id_$i"]);

    $fileKey = "image_$i";
    $imageFile = $_FILES[$fileKey] ?? [];

    $image = validateAndSaveImage($imageFile, $uploadDir);

    if ($image === false) {
      $error_messages[] = "Row " . ($i + 1) . " ($name): Invalid image file (only JPG, JPEG, PNG, WEBP, GIF up to 5MB allowed).";
      continue;
    } elseif ($image === null) {
      $error_messages[] = "Row " . ($i + 1) . " ($name): Product image is required.";
      continue;
    }

    $nullVal = null;
    $stmt = $conn->prepare("INSERT INTO products (name, price, stock, category_id, image, offer_price, image2, image3, image4) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sdiisdsss", $name, $price, $stock, $category_id, $image, $offer_price, $nullVal, $nullVal, $nullVal);

    if ($stmt->execute()) {
      $success_count++;
    } else {
      $error_messages[] = "Row " . ($i + 1) . " ($name): Database error during insert.";
    }
  }

  if ($success_count > 0) {
    $success_message = "Successfully added $success_count products!";
    if (empty($error_messages)) {
      header("Location: products.php");
      exit();
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/dark_mode.css" rel="stylesheet">
  <script src="assets/dark_mode.js"></script>
  <style>
    body {
      background: linear-gradient(135deg, #eef2ff, #f8fafc);
      font-family: 'Segoe UI', sans-serif;
      min-height: 100vh;
    }

    .card {
      margin: auto;
      margin-top: 50px;
      margin-bottom: 50px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      border: none;
      transition: max-width 0.4s ease;
    }

    .form-control, .form-select {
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
      border: 1px solid #ddd;
    }

    .preview-thumb {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 8px;
      display: none;
      margin: 5px auto 0;
      border: 1px solid #ddd;
    }

    h4 {
      font-weight: 600;
    }

    .table th {
      background: #0f172a;
      color: #fff;
      font-weight: 600;
      text-align: center;
      vertical-align: middle;
    }

    .table td {
      vertical-align: middle;
    }

    .btn-action-row {
      padding: 6px 12px;
      border-radius: 8px;
    }
  </style>
</head>
<body>
  <div class="container d-flex justify-content-center">
    <div id="formCard" class="card p-4 w-100" style="max-width: 600px;">
      <div class="mb-3 text-center">
        <h4 class="m-0">Add Product</h4>
      </div>
      <!-- Mode Toggle Switch -->
      <div class="d-flex justify-content-center mb-4">
        <div class="btn-group" role="group">
          <input type="radio" class="btn-check" name="add_mode" id="mode_single" checked onclick="switchMode('single')">
          <label class="btn btn-outline-primary" for="mode_single"><i class="bi bi-file-earmark-plusme-1"></i> Single Product</label>
          <input type="radio" class="btn-check" name="add_mode" id="mode_multiple" onclick="switchMode('multiple')">
          <label class="btn btn-outline-primary" for="mode_multiple"><i class="bi bi-grid-3x3-gap-fill me-1"></i> Multiple Products</label>
        </div>
      </div>
      <!-- Errors/Success Displays -->
      <?php if (!empty($error)) { ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo htmlspecialchars($error); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php } ?>
      <?php if (!empty($success_message)) { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="bi bi-check-circle-fill me-2"></i> <?php echo htmlspecialchars($success_message); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php } ?>
      <?php if (!empty($error_messages)) { ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <h6 class="alert-heading fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> Problems occurred:</h6>
          <ul class="mb-0 ps-3">
            <?php foreach ($error_messages as $err) { ?>
              <li><?php echo htmlspecialchars($err); ?></li>
            <?php } ?>
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php } ?>
      <!-- --------------------------------------------- -->
      <!-- SECTION 1: SINGLE PRODUCT FORM -->
      <!-- --------------------------------------------- -->
      <div id="singleProductSection">
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label fw-bold">Product Name</label>
            <input name="name" class="form-control" placeholder="Enter product name" required value="<?php echo isset($_POST['name']) && !isset($_POST['add_multiple']) ? htmlspecialchars($_POST['name']) : ''; ?>">
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Price</label>
              <input name="price" type="number" step="0.01" class="form-control" placeholder="₹ Price" required value="<?php echo isset($_POST['price']) && !isset($_POST['add_multiple']) ? htmlspecialchars($_POST['price']) : ''; ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Offer Price</label>
              <input name="offer_price" type="number" step="0.01" class="form-control" placeholder="₹ Offer Price" value="<?php echo isset($_POST['offer_price']) && !isset($_POST['add_multiple']) ? htmlspecialchars($_POST['offer_price']) : ''; ?>">
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Stock</label>
              <input name="stock" type="number" class="form-control" placeholder="Stock quantity" required value="<?php echo isset($_POST['stock']) && !isset($_POST['add_multiple']) ? htmlspecialchars($_POST['stock']) : ''; ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Category</label>
              <select name="category_id" class="form-select" required>
                <?php foreach ($categories as $cat) { ?>
                  <option value="<?php echo $cat['category_id']; ?>" <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['category_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['name']); ?>
                  </option>
                <?php } ?>
              </select>
            </div>
          </div>
          <div class="row">
            <div class="col-md-3 col-sm-6 mb-3">
              <label class="form-label fw-bold">Main Product Image *</label>
              <input type="file" name="image" class="form-control" accept="image/*" required onchange="previewProductImage(event, 'preview1')">
              <img id="preview1" class="preview mt-2" style="max-height: 100px; display: none;">
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
              <label class="form-label fw-bold">Gallery Image 2</label>
              <input type="file" name="image2" class="form-control" accept="image/*" onchange="previewProductImage(event, 'preview2')">
              <img id="preview2" class="preview mt-2" style="max-height: 100px; display: none;">
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
              <label class="form-label fw-bold">Gallery Image 3</label>
              <input type="file" name="image3" class="form-control" accept="image/*" onchange="previewProductImage(event, 'preview3')">
              <img id="preview3" class="preview mt-2" style="max-height: 100px; display: none;">
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
              <label class="form-label fw-bold">Gallery Image 4</label>
              <input type="file" name="image4" class="form-control" accept="image/*" onchange="previewProductImage(event, 'preview4')">
              <img id="preview4" class="preview mt-2" style="max-height: 100px; display: none;">
            </div>
          </div>
          <hr>
          <h5 class="mt-4 mb-3">🏠 Homepage Slider (Optional)</h5>
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="show_slider" name="show_slider" value="1" <?php echo isset($_POST['show_slider']) ? 'checked' : ''; ?>>
            <label class="form-check-label" for="show_slider">
              Show this product on Homepage Slider
            </label>
          </div>
          <div id="sliderFields" style="display:<?php echo isset($_POST['show_slider']) ? 'block' : 'none'; ?>;">
            <div class="mb-3">
              <label class="form-label fw-bold">Slider Title</label>
              <input type="text" name="slider_title" class="form-control" placeholder="Slider title" value="<?php echo isset($_POST['slider_title']) ? htmlspecialchars($_POST['slider_title']) : ''; ?>">
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">Slider Description</label>
              <textarea name="slider_description" class="form-control" rows="3" placeholder="Slider description"><?php echo isset($_POST['slider_description']) ? htmlspecialchars($_POST['slider_description']) : ''; ?></textarea>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Left Slider Image</label>
                <input type="file" name="left_image" class="form-control" accept="image/*">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Right Slider Image</label>
                <input type="file" name="right_image" class="form-control" accept="image/*">
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Background Color</label>
                <input type="color" name="bg_color" class="form-control form-control-color w-100" value="<?php echo isset($_POST['bg_color']) ? htmlspecialchars($_POST['bg_color']) : '#FFD700'; ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Slider Order</label>
                <input type="number" name="sort_order" class="form-control" value="<?php echo isset($_POST['sort_order']) ? htmlspecialchars($_POST['sort_order']) : '1'; ?>">
              </div>
            </div>
          </div>
          <button name="add" class="btn btn-primary w-100 mt-3"><i class="bi bi-plus-circle me-1"></i> Add Product</button>
          <a href="products.php" class="btn btn-light w-100 mt-2">Back to Products</a>
        </form>
      </div>
      <!-- --------------------------------------------- -->
      <!-- SECTION 2: MULTIPLE PRODUCTS FORM -->
      <!-- --------------------------------------------- -->
      <div id="multipleProductSection" style="display: none;">
        <form method="POST" enctype="multipart/form-data" id="multipleProductsForm">
          <input type="hidden" name="product_count" id="product_count" value="1">
          <div class="table-responsive">
            <table class="table table-bordered align-middle" id="productsTable">
              <thead>
                <tr>
                  <th style="width: 5%;">#</th>
                  <th style="width: 25%;">Product Name *</th>
                  <th style="width: 15%;">Category *</th>
                  <th style="width: 12%;">Price (₹) *</th>
                  <th style="width: 12%;">Offer Price (₹)</th>
                  <th style="width: 10%;">Stock *</th>
                  <th style="width: 16%;">Image *</th>
                  <th style="width: 5%;">Action</th>
                </tr>
              </thead>
              <tbody>
                <!-- Initial Row -->
                <tr id="row_0">
                  <td class="text-center fw-bold row-index">1</td>
                  <td>
                    <input type="text" name="name_0" class="form-control" placeholder="Product name" required>
                  </td>
                  <td>
                    <select name="category_id_0" class="form-select" required>
                      <?php foreach ($categories as $cat) { ?>
                        <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <input type="number" name="price_0" step="0.01" class="form-control" placeholder="0.00" required min="0.01">
                  </td>
                  <td>
                    <input type="number" name="offer_price_0" step="0.01" class="form-control" placeholder="0.00" min="0.01">
                  </td>
                  <td>
                    <input type="number" name="stock_0" class="form-control" placeholder="0" required min="0">
                  </td>
                  <td>
                    <input type="file" name="image_0" class="form-control" accept="image/*" required onchange="previewRowImage(event, 0)">
                    <img id="preview_0" class="preview-thumb">
                  </td>
                  <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-action-row" onclick="removeRow(0)" title="Delete Row"><i class="bi bi-trash"></i></button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="d-flex justify-content-between align-items-center mt-3">
            <button type="button" class="btn btn-outline-primary" onclick="addRow()"><i class="bi bi-plus"></i> Add Product Row</button>
            <button type="submit" name="add_multiple" class="btn btn-success px-4 fw-bold"><i class="bi bi-save"></i> Save All Products</button>
          </div>
          <a href="products.php" class="btn btn-light w-100 mt-3">Back to Products</a>
        </form>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Mode Switch & Preview Scripts -->
  <script>
    function switchMode(mode) {
      const card = document.getElementById('formCard');
      const singleSection = document.getElementById('singleProductSection');
      const multipleSection = document.getElementById('multipleProductSection');

      if (mode === 'single') {
        card.style.maxWidth = '600px';
        singleSection.style.display = 'block';
        multipleSection.style.display = 'none';
      } else {
        card.style.maxWidth = '1200px';
        singleSection.style.display = 'none';
        multipleSection.style.display = 'block';
      }
    }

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
  </script>
  <!-- Multiple Row dynamic handler -->
  <script>
    let rowIndex = 1;
    const categoriesHtml = `
      <?php foreach ($categories as $cat) { ?>
        <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
      <?php } ?>
    `;

    function addRow() {
      const tableBody = document.querySelector("#productsTable tbody");
      const newRow = document.createElement("tr");
      newRow.id = `row_${rowIndex}`;

      newRow.innerHTML = `
        <td class="text-center fw-bold row-index"></td>
        <td>
          <input type="text" name="name_${rowIndex}" class="form-control" placeholder="Product name" required>
        </td>
        <td>
          <select name="category_id_${rowIndex}" class="form-select" required>
            ${categoriesHtml}
          </select>
        </td>
        <td>
          <input type="number" name="price_${rowIndex}" step="0.01" class="form-control" placeholder="0.00" required min="0.01">
        </td>
        <td>
          <input type="number" name="offer_price_${rowIndex}" step="0.01" class="form-control" placeholder="0.00" min="0.01">
        </td>
        <td>
          <input type="number" name="stock_${rowIndex}" class="form-control" placeholder="0" required min="0">
        </td>
        <td>
          <input type="file" name="image_${rowIndex}" class="form-control" accept="image/*" required onchange="previewRowImage(event, ${rowIndex})">
          <img id="preview_${rowIndex}" class="preview-thumb">
        </td>
        <td class="text-center">
          <button type="button" class="btn btn-outline-danger btn-action-row" onclick="removeRow(${rowIndex})" title="Delete Row"><i class="bi bi-trash"></i></button>
        </td>
      `;

      tableBody.appendChild(newRow);
      rowIndex++;
      updateIndices();
    }

    function removeRow(index) {
      const rows = document.querySelectorAll("#productsTable tbody tr");
      if (rows.length <= 1) {
        alert("At least one product row must be filled.");
        return;
      }
      const row = document.getElementById(`row_${index}`);
      if (row) {
        row.remove();
      }
      updateIndices();
    }

    function updateIndices() {
      const rows = document.querySelectorAll("#productsTable tbody tr");
      rows.forEach((row, i) => {
        row.querySelector(".row-index").textContent = i + 1;
      });
      document.getElementById("product_count").value = rowIndex;
    }

    function previewRowImage(event, index) {
      const reader = new FileReader();
      reader.onload = function() {
        const output = document.getElementById(`preview_${index}`);
        if (output) {
          output.src = reader.result;
          output.style.display = "block";
        }
      }
      if (event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
      }
    }
  </script>
  <!-- Slider Toggle Handler -->
  <script>
    const sliderCheckbox = document.getElementById("show_slider");
    const sliderFields = document.getElementById("sliderFields");

    sliderCheckbox.addEventListener("change", function() {
      if (this.checked) {
        sliderFields.style.display = "block";
      } else {
        sliderFields.style.display = "none";
      }
    });
  </script>
  <!-- Handle server-side redirection/refresh modes -->
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const mode = "<?php echo isset($_POST['add_multiple']) ? 'multiple' : 'single'; ?>";
      switchMode(mode);
      if (mode === 'multiple') {
        document.getElementById('mode_multiple').checked = true;
      } else {
        document.getElementById('mode_single').checked = true;
      }
      updateIndices();
    });
  </script>
</body>
</html>