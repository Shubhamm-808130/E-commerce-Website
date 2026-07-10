<?php
include_once __DIR__ . '/config/session.php';

// ✅ DB CONNECT
include_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/Admin/upload_validator.php';

if (!$conn) {
  die("Database connection failed");
}

// ✅ CHECK LOGIN
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// ✅ FETCH USER
$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $sql);

if (!$result) {
  die("User fetch error: " . mysqli_error($conn));
}

$user = mysqli_fetch_assoc($result);

// ✅ FETCH ORDERS
$orderStmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_id DESC");
$orderStmt->bind_param("i", $user_id);
$orderStmt->execute();
$order_result = $orderStmt->get_result();

// ✅ UPDATE PROFILE
if (isset($_POST['update'])) {
  $name = trim($_POST['name']);
  $mobile = trim($_POST['mobile']);
  $email = trim($_POST['email']);
  $address = trim($_POST['address']);

  $uploadDir = __DIR__ . "/uploads/user_image/";
  if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
  }

  $profileError = "";
  $img_name = $user['image']; // default: keep existing image unless a valid new one is provided

  if (!empty($_POST['cropped_image'])) {

    $data = $_POST['cropped_image'];
    $data = str_replace('data:image/png;base64,', '', $data);
    $data = str_replace(' ', '+', $data);
    $decoded = base64_decode($data, true);

    if ($decoded === false) {
      $profileError = "Invalid image data.";
    } else {
      // Verify the decoded bytes are actually a real image before saving
      $tmpCheck = tempnam(sys_get_temp_dir(), 'crop');
      file_put_contents($tmpCheck, $decoded);
      $isValidImage = @getimagesize($tmpCheck) !== false;
      unlink($tmpCheck);

      if (!$isValidImage) {
        $profileError = "Uploaded image is not valid.";
      } else {
        $img_name = time() . '_cropped.png';
        file_put_contents($uploadDir . $img_name, $decoded);
      }
    }
  } elseif (!empty($_FILES['image']['name'])) {

    $uploadedImage = validateAndSaveImage($_FILES['image'], $uploadDir);

    if ($uploadedImage === false) {
      $profileError = "Please upload a valid image file (jpg, jpeg, png, webp or gif, max 5MB).";
    } elseif ($uploadedImage !== null) {
      $img_name = $uploadedImage;
    }
  }

  if ($profileError !== "") {
    $error = $profileError;
  } else {
    $stmt = $conn->prepare("UPDATE users SET name=?, mobile=?, email=?, address=?, image=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $mobile, $email, $address, $img_name, $user_id);

    if ($stmt->execute()) {
      header("Location: dashboard.php");
      exit();
    } else {
      $error = "Update failed. Please try again.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>User Dashboard</title>

  <!-- ✅ FIXED CDN -->
  <link rel="stylesheet" href="https://unpkg.com/cropperjs@1.6.1/dist/cropper.min.css">
  <script src="https://unpkg.com/cropperjs@1.6.1/dist/cropper.min.js"></script>

  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .back-btn {
      font-size: 20px;
      text-decoration: none;
      background: #ffca28;
      padding: 8px 12px;
      border-radius: 8px;
      color: #000;
      font-weight: bold;
    }

    .user-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .user-info img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #ffca28;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      transition: 0.3s;
    }

    .user-info img:hover {
      transform: scale(1.08);
    }

    .dashboard {
      max-width: 900px;
      margin: 50px auto;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      padding: 30px;
    }

    form {
      margin-top: 20px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    .form-group textarea {
      resize: none;
      height: 80px;
    }

    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    button {
      background: #ffca28;
      border: none;
      padding: 12px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
    }

    button:hover {
      background: #ffc107;
    }

    .orders {
      margin-top: 20px;
    }

    .order-card {
      background: #f9f9f9;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 15px;
    }

    .badge {
      padding: 5px 10px;
      border-radius: 5px;
      color: #fff;
    }

    .badge.ordered,
    .badge.pending {
      background: #ff9800;
    }

    .badge.confirmed {
      background: #9c27b0;
    }

    .badge.shipped {
      background: #2196f3;
    }

    .badge.delivered {
      background: #4caf50;
    }

    .badge.cancelled {
      background: #dc3545;
    }

    .cancel-btn {
      background: #dc3545 !important;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      margin-top: 12px;
    }

    .cancel-btn:hover {
      background: #c82333 !important;
    }

    .order-items-list {
      margin: 8px 0;
      font-size: 14px;
      color: #444;
    }

    .order-items-list div {
      padding: 3px 0;
    }

    .tracking {
      display: flex;
      gap: 10px;
      margin-top: 10px;
    }

    .step {
      flex: 1;
      text-align: center;
      padding: 8px;
      border-radius: 5px;
      background: #ddd;
    }

    .step.active {
      background: #4caf50;
      color: #fff;
    }

    #cropImage {
      max-width: 100%;
      max-height: 400px;
      display: block;
    }

    .cropper-container {
      width: 100% !important;
    }

    #cropModal {
      backdrop-filter: blur(5px);
    }
  </style>
</head>

<body>

  <div class="dashboard">

    <div class="top-bar">

      <a href="javascript:history.back()" class="back-btn">Back</a>

      <div class="user-info">
        <div>
          <h3 style="margin:0;"><?php echo htmlspecialchars($user['name']); ?></h3>
          <p style="margin:0;"><?php echo htmlspecialchars($user['email']); ?></p>
        </div>

        <?php
        $img = $user['image'] ?: 'default.png';
        $path = "uploads/user_image/" . $img;
        $version = file_exists($path) ? filemtime($path) : time();
        ?>

        <img src="<?php echo $path; ?>?v=<?php echo $version; ?>">
      </div>

    </div>

    <?php if (!empty($error)) { ?>
      <div style="background:#ffe0e0; color:#b30000; padding:10px 15px; border-radius:8px; margin-bottom:15px;">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>">
      </div>

      <div class="form-group">
        <label>Mobile Number</label>
        <input type="number" name="mobile" value="<?php echo htmlspecialchars($user['mobile']); ?>">
      </div>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
      </div>

      <div class="form-group">
        <label>Address</label>
        <textarea name="address"><?php echo htmlspecialchars($user['address']); ?></textarea>
      </div>

      <div class="form-group">
        <label>Profile Image</label>
        <input type="file" id="imageInput" accept="image/*">
        <input type="hidden" name="cropped_image" id="cropped_image">
      </div>

      <button type="submit" name="update">Update Profile</button>

    </form>

    <hr style="margin:40px 0;">

    <h2>🛒 Order History</h2>

    <div class="orders">

      <?php if ($order_result && mysqli_num_rows($order_result) > 0) { ?>

        <?php while ($order = mysqli_fetch_assoc($order_result)) { ?>

          <?php
          $status = strtolower($order['order_status'] ?? 'pending');

          // Fetch items belonging to this order
          $itemStmt = $conn->prepare("
            SELECT oi.quantity, oi.price, p.name
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
          ");
          $itemStmt->bind_param("i", $order['order_id']);
          $itemStmt->execute();
          $orderItems = $itemStmt->get_result();

          // User can only cancel while order hasn't shipped yet
          $canCancel = in_array($status, ['pending', 'confirmed'], true);
          ?>

          <div class="order-card">

            <h3>Order #<?php echo (int) $order['order_id']; ?></h3>

            <div class="order-items-list">
              <?php while ($item = $orderItems->fetch_assoc()) { ?>
                <div>
                  <?php echo htmlspecialchars($item['name']); ?>
                  &times; <?php echo (int) $item['quantity']; ?>
                  — ₹<?php echo htmlspecialchars($item['price']); ?> each
                </div>
              <?php } ?>
            </div>

            <p>Total: ₹<?php echo htmlspecialchars($order['total_amount']); ?></p>
            <p>Date: <?php echo htmlspecialchars($order['order_date']); ?></p>

            <div class="status">
              Status:
              <span class="badge <?php echo htmlspecialchars($status); ?>">
                <?php echo ucfirst($status); ?>
              </span>
            </div>

            <div class="tracking">
              <div class="step <?php if ($status != 'cancelled') echo 'active'; ?>">Ordered</div>
              <div class="step <?php if (in_array($status, ['shipped', 'delivered'], true)) echo 'active'; ?>">Shipped</div>
              <div class="step <?php if ($status == 'delivered') echo 'active'; ?>">Delivered</div>
            </div>

            <?php if ($canCancel) { ?>
              <button type="button" class="cancel-btn" onclick="cancelOrder(<?php echo (int) $order['order_id']; ?>, this)">
                Cancel Order
              </button>
            <?php } ?>

          </div>

        <?php } ?>

      <?php } else { ?>
        <p>No orders found 😢</p>
      <?php } ?>

    </div>

  </div>

  <!-- MODAL SAME -->
  <div id="cropModal" style="
position:fixed;
top:0; left:0;
width:100%; height:100%;
background:rgba(0,0,0,0.8);
display:none;
justify-content:center;
align-items:center;
z-index:9999;
">

    <div style="background:#fff; padding:20px; border-radius:10px; width:90%; max-width:800px;">

      <h3>Crop Image</h3>

      <img id="cropImage" style="width:100%; max-height:70vh; object-fit:contain;">

      <div style="margin-top:10px; text-align:right;">
        <button onclick="closeModal()">Cancel</button>
        <button onclick="doneCrop()">Done</button>
      </div>

    </div>
  </div>

  <script>
    let cropper;

    document.getElementById('imageInput').addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (!file) return;

      const reader = new FileReader();

      reader.onload = function(event) {
        const img = document.getElementById('cropImage');
        img.src = event.target.result;

        document.getElementById('cropModal').style.display = 'flex';

        if (cropper) cropper.destroy();

        setTimeout(() => {
          cropper = new Cropper(img, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 0.8,
            responsive: true
          });
        }, 200);
      };

      reader.readAsDataURL(file);
    });

    function doneCrop() {
      const canvas = cropper.getCroppedCanvas({
        width: 300,
        height: 300
      });

      document.getElementById('cropped_image').value = canvas.toDataURL('image/png');

      document.getElementById('cropModal').style.display = 'none';
    }

    function closeModal() {
      document.getElementById('cropModal').style.display = 'none';
      document.getElementById('cropped_image').value = '';
    }

    // ======================
    // CANCEL ORDER
    // ======================
    function cancelOrder(orderId, btn) {
      if (!confirm("Are you sure you want to cancel this order?")) {
        return;
      }

      btn.disabled = true;
      btn.innerText = "Cancelling...";

      fetch("cancel_order.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },
          body: "order_id=" + encodeURIComponent(orderId)
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            location.reload();
          } else {
            alert(data.message || "Could not cancel order.");
            btn.disabled = false;
            btn.innerText = "Cancel Order";
          }
        })
        .catch(() => {
          alert("Something went wrong. Please try again.");
          btn.disabled = false;
          btn.innerText = "Cancel Order";
        });
    }
  </script>

</body>

</html>