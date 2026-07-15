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
  $gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';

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
    $stmt = $conn->prepare("UPDATE users SET name=?, mobile=?, email=?, image=?, gender=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $mobile, $email, $img_name, $gender, $user_id);

    if ($stmt->execute()) {
      header("Location: dashboard.php");
      exit();
    } else {
      $error = "Update failed. Please try again.";
    }
  }
}

// ✅ SYNC USER DEFAULT ADDRESS FUNCTION
function syncUserDefaultAddress($conn, $user_id) {
  $q = $conn->prepare("SELECT house_no, road_name, city, state, pincode, landmark FROM user_addresses WHERE user_id = ? AND is_default = 1 LIMIT 1");
  $q->bind_param("i", $user_id);
  $q->execute();
  $res = $q->get_result();
  if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $full = $row['house_no'] . ", " . $row['road_name'];
    if (!empty($row['landmark'])) {
      $full .= " (Near " . $row['landmark'] . ")";
    }
    $full .= ", " . $row['city'] . ", " . $row['state'] . " - " . $row['pincode'];
    
    $up = $conn->prepare("UPDATE users SET address = ? WHERE id = ?");
    $up->bind_param("si", $full, $user_id);
    $up->execute();
    $up->close();
  } else {
    $up = $conn->prepare("UPDATE users SET address = '' WHERE id = ?");
    $up->bind_param("i", $user_id);
    $up->execute();
    $up->close();
  }
  $q->close();
}

// ✅ SAVE OR UPDATE ADDRESS
if (isset($_POST['save_address'])) {
  $addr_id = isset($_POST['address_id']) ? intval($_POST['address_id']) : 0;
  $pincode = trim($_POST['pincode']);
  $state = trim($_POST['state']);
  $city = trim($_POST['city']);
  $house_no = trim($_POST['house_no']);
  $road_name = trim($_POST['road_name']);
  $landmark = trim($_POST['landmark']);
  $address_type = trim($_POST['address_type']);
  $is_default = isset($_POST['is_default']) ? 1 : 0;

  if (empty($pincode) || empty($state) || empty($city) || empty($house_no) || empty($road_name)) {
    $error = "Please fill in all required address fields.";
  } else {
    // If no other address exists, set this one as default automatically
    $checkCount = $conn->prepare("SELECT COUNT(*) FROM user_addresses WHERE user_id = ?");
    $checkCount->bind_param("i", $user_id);
    $checkCount->execute();
    $countRes = 0;
    $checkCount->bind_result($countRes);
    $checkCount->fetch();
    $checkCount->close();

    if ($countRes == 0) {
      $is_default = 1;
    }

    if ($is_default == 1) {
      // Reset other addresses default status
      $resetDef = $conn->prepare("UPDATE user_addresses SET is_default = 0 WHERE user_id = ?");
      $resetDef->bind_param("i", $user_id);
      $resetDef->execute();
      $resetDef->close();
    }

    if ($addr_id > 0) {
      // Update existing address
      $updateAddr = $conn->prepare("UPDATE user_addresses SET pincode=?, state=?, city=?, house_no=?, road_name=?, landmark=?, address_type=?, is_default=? WHERE id=? AND user_id=?");
      $updateAddr->bind_param("sssssssiii", $pincode, $state, $city, $house_no, $road_name, $landmark, $address_type, $is_default, $addr_id, $user_id);
      $updateAddr->execute();
      $updateAddr->close();
    } else {
      // Insert new address
      $insertAddr = $conn->prepare("INSERT INTO user_addresses (user_id, pincode, state, city, house_no, road_name, landmark, address_type, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
      $insertAddr->bind_param("isssssssi", $user_id, $pincode, $state, $city, $house_no, $road_name, $landmark, $address_type, $is_default);
      $insertAddr->execute();
      $insertAddr->close();
    }

    // Sync users.address for backward compatibility
    syncUserDefaultAddress($conn, $user_id);

    header("Location: dashboard.php");
    exit();
  }
}

// ✅ DELETE ADDRESS
if (isset($_POST['delete_address'])) {
  $addr_id = intval($_POST['delete_address_id']);
  
  // Check if this address is default before deleting
  $checkDef = $conn->prepare("SELECT is_default FROM user_addresses WHERE id = ? AND user_id = ?");
  $checkDef->bind_param("ii", $addr_id, $user_id);
  $checkDef->execute();
  $is_def = 0;
  $checkDef->bind_result($is_def);
  $checkDef->fetch();
  $checkDef->close();

  $delStmt = $conn->prepare("DELETE FROM user_addresses WHERE id = ? AND user_id = ?");
  $delStmt->bind_param("ii", $addr_id, $user_id);
  $delStmt->execute();
  $delStmt->close();

  // If default was deleted, set another one as default
  if ($is_def == 1) {
    $nextAddr = $conn->query("SELECT id FROM user_addresses WHERE user_id = '$user_id' LIMIT 1");
    if ($nextAddr && $nextAddr->num_rows > 0) {
      $newDefId = $nextAddr->fetch_assoc()['id'];
      $conn->query("UPDATE user_addresses SET is_default = 1 WHERE id = '$newDefId'");
    }
  }

  // Sync users.address fallback
  syncUserDefaultAddress($conn, $user_id);

  header("Location: dashboard.php");
  exit();
}

// Fetch user addresses for display in list
$addrQuery = $conn->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC");
$addrQuery->bind_param("i", $user_id);
$addrQuery->execute();
$addresses = $addrQuery->get_result();
$addrQuery->close();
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
      flex-direction: column;
      align-items: center;
      position: relative;
      padding-top: 15px;
      margin-bottom: 25px;
    }

    .back-btn {
      position: absolute;
      left: 0;
      top: 0;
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
      flex-direction: column;
      align-items: center;
      text-align: center;
      gap: 12px;
    }

    .user-info img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #ffca28;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      transition: 0.3s;
      order: -1;
    }

    .user-info img:hover {
      transform: scale(1.08);
    }

    .dashboard-container {
      display: flex;
      gap: 30px;
      width: 100%;
      max-width: 1100px;
      margin: 50px auto;
      align-items: stretch;
    }

    .profile-card {
      flex: 1.5;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      padding: 40px;
      box-sizing: border-box;
    }

    .orders-card {
      flex: 0.7;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      padding: 40px 30px;
      box-sizing: border-box;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      text-align: left;
      align-self: flex-start;
    }

    @media (max-width: 850px) {
      .dashboard-container {
        flex-direction: column;
        padding: 0 20px;
      }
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

    .profile-card form > button {
      display: block;
      width: fit-content;
      margin: 20px auto 0 auto;
    }

    /* Address items action buttons */
    .addr-btn {
      display: inline-block !important;
      padding: 6px 12px !important;
      font-size: 12px !important;
      font-weight: bold !important;
      border-radius: 5px !important;
      border: none !important;
      cursor: pointer !important;
      transition: background 0.2s !important;
      width: auto !important;
      height: auto !important;
      margin: 0 !important;
      line-height: normal !important;
      text-decoration: none !important;
    }
    .addr-btn-edit {
      background: #e2e8f0 !important;
      color: #334155 !important;
    }
    .addr-btn-edit:hover {
      background: #cbd5e1 !important;
    }
    .addr-btn-delete {
      background: #ffe5e5 !important;
      color: #c53030 !important;
    }
    .addr-btn-delete:hover {
      background: #fed7d7 !important;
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

  <div class="dashboard-container">



    <!-- LEFT CARD: User Details & Profile Form -->
    <div class="profile-card">
      <div class="top-bar">
        <a href="javascript:history.back()" class="back-btn">Back</a>
        <div class="user-info">
          <div>
            <h3 style="margin:0;"><?php echo htmlspecialchars($user['name']); ?></h3>
            <p style="margin:0; font-size: 13px; color: #64748b;"><?php echo htmlspecialchars($user['email']); ?></p>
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

      <form method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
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
          <label>Gender</label>
          <div style="display: flex; gap: 25px; align-items: center; margin-top: 8px;">
            <label style="font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; font-size: 14px; color: #475569;">
              <input type="radio" name="gender" value="Male" <?php if ($user['gender'] == 'Male') echo 'checked'; ?> style="width: auto; margin: 0; cursor: pointer;"> Male
            </label>
            <label style="font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; font-size: 14px; color: #475569;">
              <input type="radio" name="gender" value="Female" <?php if ($user['gender'] == 'Female') echo 'checked'; ?> style="width: auto; margin: 0; cursor: pointer;"> Female
            </label>
          </div>
        </div>

        <div class="form-group">
          <label>Profile Image</label>
          <input type="file" id="imageInput" accept="image/*">
          <input type="hidden" name="cropped_image" id="cropped_image">
        </div>

        <button type="submit" name="update">Update Profile</button>
      </form>

      <!-- 📍 Saved Delivery Addresses Section -->
      <div class="addresses-section" style="margin-top: 30px; border-top: 1px solid #edf2f7; padding-top: 25px; text-align: left;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
          <h3 style="margin: 0; color: #0f172a; font-size: 18px; font-weight: bold;">📍 Saved Delivery Addresses</h3>
          <button type="button" id="addNewAddrBtn" style="background: #4caf50; color: #fff; padding: 8px 16px; font-size: 13px; border-radius: 6px; border: none; cursor: pointer; font-weight: bold; transition: background 0.2s;">
            + Add New Address
          </button>
        </div>

        <div class="addresses-list">
          <?php if ($addresses->num_rows == 0) { ?>
            <p style="color: #64748b; font-size: 14px; font-style: italic; background: #f8fafc; border: 1px dashed #cbd5e1; padding: 15px; border-radius: 8px; text-align: center;">
              No addresses saved. Please add an address to proceed with orders.
            </p>
          <?php } else {
            $addresses->data_seek(0);
            while ($addr = $addresses->fetch_assoc()) {
              $isDef = $addr['is_default'] == 1;
          ?>
            <div class="address-item-card" style="background: #f8fafc; border: 1px solid <?php echo $isDef ? '#ffca28' : '#e2e8f0'; ?>; padding: 15px; border-radius: 10px; margin-bottom: 12px; position: relative; box-shadow: 0 2px 4px rgba(0,0,0,0.02); transition: border-color 0.2s;">
              <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                <span style="font-weight: bold; font-size: 12px; background: <?php echo $addr['address_type'] == 'Home' ? '#e2f0fd' : ($addr['address_type'] == 'Work' ? '#e6fffa' : '#fffaf0'); ?>; color: <?php echo $addr['address_type'] == 'Home' ? '#3182ce' : ($addr['address_type'] == 'Work' ? '#319795' : '#dd6b20'); ?>; padding: 3px 8px; border-radius: 5px; text-transform: uppercase; letter-spacing: 0.5px;">
                  <?php echo htmlspecialchars($addr['address_type']); ?>
                </span>
                <?php if ($isDef) { ?>
                  <span style="font-size: 11px; background: #fff3cd; color: #856404; padding: 2px 8px; border-radius: 4px; font-weight: bold; border: 1px solid #ffeeba;">Default Address</span>
                <?php } ?>
              </div>
              
              <div style="font-size: 14px; color: #334155; line-height: 1.5; margin-bottom: 12px;">
                <strong><?php echo htmlspecialchars($addr['house_no']); ?></strong>, <?php echo htmlspecialchars($addr['road_name']); ?><br>
                <?php if (!empty($addr['landmark'])) { ?>
                  <span style="font-size: 13px; color: #64748b;">Landmark: <?php echo htmlspecialchars($addr['landmark']); ?></span><br>
                <?php } ?>
                <?php echo htmlspecialchars($addr['city']); ?>, <?php echo htmlspecialchars($addr['state']); ?> - <strong><?php echo htmlspecialchars($addr['pincode']); ?></strong>
              </div>

              <div style="display: flex; gap: 10px; border-top: 1px solid #edf2f7; padding-top: 10px;">
                <!-- EDIT BUTTON -->
                <button type="button" class="addr-btn addr-btn-edit edit-addr-btn" 
                        data-id="<?php echo $addr['id']; ?>"
                        data-pincode="<?php echo htmlspecialchars($addr['pincode']); ?>"
                        data-state="<?php echo htmlspecialchars($addr['state']); ?>"
                        data-city="<?php echo htmlspecialchars($addr['city']); ?>"
                        data-house="<?php echo htmlspecialchars($addr['house_no']); ?>"
                        data-road="<?php echo htmlspecialchars($addr['road_name']); ?>"
                        data-landmark="<?php echo htmlspecialchars($addr['landmark']); ?>"
                        data-type="<?php echo htmlspecialchars($addr['address_type']); ?>"
                        data-default="<?php echo $addr['is_default']; ?>">
                  ✏️ Edit
                </button>

                <!-- DELETE BUTTON -->
                <form method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Are you sure you want to delete this address?');">
                  <input type="hidden" name="delete_address_id" value="<?php echo $addr['id']; ?>">
                  <button type="submit" name="delete_address" class="addr-btn addr-btn-delete">
                    🗑️ Delete
                  </button>
                </form>
              </div>
            </div>
          <?php 
            }
          } 
          ?>
        </div>
      </div>

      <!-- Address Form Container (Add / Edit Address Form) -->
      <div id="addressFormContainer" style="display: none; background: #f8fafc; border: 1px solid #cbd5e1; padding: 20px; border-radius: 12px; margin-top: 25px; text-align: left; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
        <h4 id="addressFormTitle" style="margin: 0 0 15px 0; color: #0f172a; font-size: 16px; font-weight: bold; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px;">Add New Address</h4>
        
        <form method="POST" id="addressActualForm" style="margin-top: 0;">
          <input type="hidden" name="address_id" id="form_address_id" value="">
          
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div class="form-group" style="margin-bottom: 0;">
              <label style="font-size: 13px; font-weight: 600; display: block; margin-bottom: 5px; text-align: left;">Pincode <span style="color:red;">*</span></label>
              <input type="text" name="pincode" id="form_pincode" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box;" placeholder="6-digit Pincode">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
              <label style="font-size: 13px; font-weight: 600; display: block; margin-bottom: 5px; text-align: left;">State <span style="color:red;">*</span></label>
              <input type="text" name="state" id="form_state" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box;" placeholder="State">
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 15px;">
            <label style="font-size: 13px; font-weight: 600; display: block; margin-bottom: 5px; text-align: left;">City <span style="color:red;">*</span></label>
            <input type="text" name="city" id="form_city" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box;" placeholder="City">
          </div>

          <div class="form-group" style="margin-bottom: 15px;">
            <label style="font-size: 13px; font-weight: 600; display: block; margin-bottom: 5px; text-align: left;">House No. / Building Name <span style="color:red;">*</span></label>
            <input type="text" name="house_no" id="form_house_no" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box;" placeholder="Flat / House No., Floor, Building Name">
          </div>

          <div class="form-group" style="margin-bottom: 15px;">
            <label style="font-size: 13px; font-weight: 600; display: block; margin-bottom: 5px; text-align: left;">Road Name / Area / Colony <span style="color:red;">*</span></label>
            <input type="text" name="road_name" id="form_road_name" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box;" placeholder="Road, Colony, Sector, Street Address">
          </div>

          <div class="form-group" style="margin-bottom: 15px;">
            <label style="font-size: 13px; font-weight: 600; display: block; margin-bottom: 5px; text-align: left;">Nearby Famous Landmark / Shop / Mall</label>
            <input type="text" name="landmark" id="form_landmark" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box;" placeholder="e.g. Near Big Bazaar (optional)">
          </div>

          <div class="form-group" style="margin-bottom: 15px;">
            <label style="font-size: 13px; font-weight: 600; display: block; margin-bottom: 8px; text-align: left;">Address Type <span style="color:red;">*</span></label>
            <div style="display: flex; gap: 20px; align-items: center; justify-content: flex-start;">
              <label style="font-weight: normal; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; margin-bottom: 0;">
                <input type="radio" name="address_type" value="Home" id="type_home" checked style="margin: 0;"> Home
              </label>
              <label style="font-weight: normal; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; margin-bottom: 0;">
                <input type="radio" name="address_type" value="Work" id="type_work" style="margin: 0;"> Work
              </label>
              <label style="font-weight: normal; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; margin-bottom: 0;">
                <input type="radio" name="address_type" value="Office" id="type_office" style="margin: 0;"> Office
              </label>
            </div>
          </div>

          <div class="form-group" id="defaultCheckboxContainer" style="margin-bottom: 20px;">
            <label style="font-weight: normal; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 0; font-size: 13px;">
              <input type="checkbox" name="is_default" id="form_is_default" value="1" style="margin: 0;"> Set as Default Address
            </label>
          </div>

          <div style="display: flex; gap: 10px; justify-content: flex-end;">
            <button type="button" id="cancelAddrBtn" style="background: #e2e8f0; color: #334155; padding: 10px 20px; font-size: 13px; border-radius: 8px; border: none; cursor: pointer; font-weight: bold; transition: background 0.2s;">
              Cancel
            </button>
            <button type="submit" name="save_address" style="background: #ffca28; color: #000; padding: 10px 20px; font-size: 13px; border-radius: 8px; border: none; cursor: pointer; font-weight: bold; transition: background 0.2s;">
              Save Address
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- RIGHT CARD: View Orders & History Card -->
    <div class="orders-card">
      <div style="font-size: 64px; margin-bottom: 20px;">📦</div>
      <h2 style="margin: 0 0 15px 0; color: #0f172a; font-size: 22px;">Track Orders & Invoices</h2>
      <p style="color: #64748b; font-size: 14px; margin-bottom: 30px; line-height: 1.6; max-width: 280px;">View your complete purchase history, track shipments, and print/download invoices for delivered products.</p>
      <a href="order_history.php" style="background: #ffca28; color: #000; text-decoration: none; padding: 14px 30px; border-radius: 8px; font-weight: bold; display: inline-block; transition: background 0.2s; width: 100%; box-sizing: border-box;">
        View My Order History & Invoices
      </a>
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
    // ==========================================
    // MULTI-ADDRESS MANAGEMENT SYSTEM SCRIPTS
    // ==========================================
    document.addEventListener('DOMContentLoaded', function() {
      const addNewAddrBtn = document.getElementById('addNewAddrBtn');
      const addressFormContainer = document.getElementById('addressFormContainer');
      const addressFormTitle = document.getElementById('addressFormTitle');
      const cancelAddrBtn = document.getElementById('cancelAddrBtn');
      const defaultCheckboxContainer = document.getElementById('defaultCheckboxContainer');

      // Fields
      const formAddressId = document.getElementById('form_address_id');
      const formPincode = document.getElementById('form_pincode');
      const formState = document.getElementById('form_state');
      const formCity = document.getElementById('form_city');
      const formHouseNo = document.getElementById('form_house_no');
      const formRoadName = document.getElementById('form_road_name');
      const formLandmark = document.getElementById('form_landmark');
      const typeHome = document.getElementById('type_home');
      const typeWork = document.getElementById('type_work');
      const typeOffice = document.getElementById('type_office');
      const formIsDefault = document.getElementById('form_is_default');

      function resetForm() {
        formAddressId.value = '';
        formPincode.value = '';
        formState.value = '';
        formCity.value = '';
        formHouseNo.value = '';
        formRoadName.value = '';
        formLandmark.value = '';
        typeHome.checked = true;
        formIsDefault.checked = false;
        defaultCheckboxContainer.style.display = 'block';
      }

      if (addNewAddrBtn) {
        addNewAddrBtn.addEventListener('click', function() {
          resetForm();
          addressFormTitle.textContent = 'Add New Address';
          addressFormContainer.style.display = 'block';
          addressFormContainer.scrollIntoView({ behavior: 'smooth' });
        });
      }

      if (cancelAddrBtn) {
        cancelAddrBtn.addEventListener('click', function() {
          addressFormContainer.style.display = 'none';
        });
      }

      // Edit button click handlers
      document.querySelectorAll('.edit-addr-btn').forEach(btn => {
        btn.addEventListener('click', function() {
          resetForm();
          const id = this.getAttribute('data-id');
          const pincode = this.getAttribute('data-pincode');
          const state = this.getAttribute('data-state');
          const city = this.getAttribute('data-city');
          const house = this.getAttribute('data-house');
          const road = this.getAttribute('data-road');
          const landmark = this.getAttribute('data-landmark');
          const type = this.getAttribute('data-type');
          const isDef = this.getAttribute('data-default') === '1';

          formAddressId.value = id;
          formPincode.value = pincode;
          formState.value = state;
          formCity.value = city;
          formHouseNo.value = house;
          formRoadName.value = road;
          formLandmark.value = landmark;

          if (type === 'Home') typeHome.checked = true;
          else if (type === 'Work') typeWork.checked = true;
          else if (type === 'Office') typeOffice.checked = true;

          formIsDefault.checked = isDef;
          if (isDef) {
            defaultCheckboxContainer.style.display = 'none';
          } else {
            defaultCheckboxContainer.style.display = 'block';
          }

          addressFormTitle.textContent = 'Edit Address';
          addressFormContainer.style.display = 'block';
          addressFormContainer.scrollIntoView({ behavior: 'smooth' });
        });
      });
    });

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