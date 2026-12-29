<?php
include_once __DIR__ . '/config/session.php';

// ✅ DB CONNECT
include_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/includes/visitor_tracker.php';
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

// If user not found or soft-deleted, destroy session and redirect
if (!$user || !empty($user['deleted_at'])) {
  session_destroy();
  header("Location: login.php");
  exit();
}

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
        compressImageFile($uploadDir . $img_name, 'png');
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
    // Check if gender column exists in users table to prevent crash on unmigrated DB
    $hasGenderCol = false;
    $checkGender = $conn->query("SHOW COLUMNS FROM users LIKE 'gender'");
    if ($checkGender && $checkGender->num_rows > 0) {
      $hasGenderCol = true;
    }

    if ($hasGenderCol) {
      $stmt = $conn->prepare("UPDATE users SET name=?, mobile=?, email=?, image=?, gender=? WHERE id=?");
      $stmt->bind_param("sssssi", $name, $mobile, $email, $img_name, $gender, $user_id);
    } else {
      $stmt = $conn->prepare("UPDATE users SET name=?, mobile=?, email=?, image=? WHERE id=?");
      $stmt->bind_param("ssssi", $name, $mobile, $email, $img_name, $user_id);
    }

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
  <!-- External CSS Asset -->
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
  <div class="dashboard-container">
    <!-- LEFT CARD: User Details & Profile Form -->
    <div class="profile-card">
      <div class="top-bar">
        <a href="Myproject.php" class="back-btn">Back</a>
        <div class="user-info">
          <div>
            <h3 style="margin:0;"><?php echo htmlspecialchars($user['name']); ?></h3>
            <p style="margin:0; font-size: 13px; color: #64748b;"><?php echo htmlspecialchars($user['email']); ?></p>
          </div>
          <?php
          $img = !empty($user['image']) ? $user['image'] : '';
          $gender = !empty($user['gender']) ? $user['gender'] : '';
          $path = "uploads/user_image/" . $img;
          $realPath = __DIR__ . "/" . $path;

          if (!empty($img) && file_exists($realPath)) {
            $version = filemtime($realPath);
            $avatarUrl = $path . "?v=" . $version;
          } else {
            if (strcasecmp($gender, 'Male') === 0) {
              $avatarUrl = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='50' fill='%23bae6fd'/><circle cx='50' cy='37' r='18' fill='%230284c7'/><path d='M50 60c-18 0-30 11-30 27h60c0-16-12-27-30-27z' fill='%230284c7'/><path d='M32 37c0-12 10-18 18-18s18 6 18 18c0 1-1 2-2 2h-32c-1 0-2-1-2-2z' fill='%230369a1'/></svg>";
            } elseif (strcasecmp($gender, 'Female') === 0) {
              $avatarUrl = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='50' fill='%23fbcfe8'/><circle cx='50' cy='37' r='17' fill='%23db2777'/><path d='M50 59c-16 0-27 10-27 25h54c0-15-11-25-27-25z' fill='%23db2777'/><path d='M32 37c0-8 6-17 18-17s18 9 18 17c0 8 0 14-4 14s-4-6-4-6s-4 4-10 4s-10-4-10-4s0 6-4 6s-4-6-4-14z' fill='%239d174d'/></svg>";
            } else {
              $avatarUrl = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='50' fill='%23e2e8f0'/><circle cx='50' cy='37' r='20' fill='%2394a3b8'/><path d='M50 62c-20 0-33 12-33 30h66c0-18-13-30-33-30z' fill='%2394a3b8'/></svg>";
            }
          }
          ?>
          <img src="<?php echo $avatarUrl; ?>">
        </div>
      </div>
      <?php if (!empty($error)) { ?>
        <div style="background:#ffe0e0; color:#b30000; padding:10px 15px; border-radius:8px; margin-bottom:15px;">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php } ?>
      <form id="profileForm" method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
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
      </div>
      <!-- Update Profile button moved to bottom of the card, linked to form id="profileForm" -->
      <button type="submit" name="update" form="profileForm" style="display: block; width: 100%; margin-top: 30px; padding: 12px 20px; background: linear-gradient(135deg, #ff7a18, #ffaf40); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 1rem; box-shadow: 0 4px 12px rgba(255, 122, 24, 0.2); transition: all 0.3s ease;">Update Profile</button>

      <!-- Danger Zone: Delete Account -->
      <div style="margin-top: 35px; border-top: 1px dashed #ef4444; padding-top: 25px; text-align: left;">
        <h4 style="margin: 0 0 10px 0; color: #dc2626; font-size: 16px; font-weight: bold; display: flex; align-items: center; gap: 8px;">
          ⚠️ Danger Zone
        </h4>
        <p style="color: #64748b; font-size: 13px; margin: 0 0 15px 0; line-height: 1.5;">
          Permanently delete your account and all profile data. This action is irreversible. Your orders history will be archived for system records.
        </p>
        <button type="button" onclick="openDeleteAccountModal()" style="display: block; width: 100%; padding: 12px 20px; background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 0.95rem; transition: all 0.2s ease; text-align: center;">
          Delete My Account
        </button>
      </div>
    </div>
    <!-- RIGHT CARD: View Orders & History Card + Promo Coupons -->
    <div style="flex: 0.7; display: flex; flex-direction: column; gap: 30px; align-self: flex-start;">
      <!-- Orders Card -->
      <div class="orders-card" style="width: 100%;">
        <div style="font-size: 64px; margin-bottom: 20px;">📦</div>
        <h2 style="margin: 0 0 15px 0; color: #0f172a; font-size: 22px;">Track Orders & Invoices</h2>
        <p style="color: #64748b; font-size: 14px; margin-bottom: 30px; line-height: 1.6; max-width: 280px;">View your complete purchase history, track shipments, and print/download invoices for delivered products.</p>
        <a href="order_history.php" style="background: #ffca28; color: #000; text-decoration: none; padding: 14px 30px; border-radius: 8px; font-weight: bold; display: inline-block; transition: background 0.2s; text-align: center; width: 100%; box-sizing: border-box;">
          View My Order History & Invoices
        </a>
      </div>
      <!-- Coupons Card -->
      <div class="orders-card" style="width: 100%;">
        <div style="font-size: 64px; margin-bottom: 20px;">🎟️</div>
        <h2 style="margin: 0 0 15px 0; color: #0f172a; font-size: 22px;">My Promo Coupons</h2>
        <div style="width: 100%;">
          <?php
          // Query active unused coupons for this user (expires_at > NOW() AND is_used = 0)
          $couponStmt = $conn->prepare("
            SELECT uc.coupon_code, uc.expires_at, c.discount, c.type, c.min_order_amount
            FROM user_coupons uc
            JOIN coupons c ON uc.coupon_id = c.id
            WHERE uc.user_id = ? AND uc.is_used = 0 AND uc.expires_at > NOW()
            ORDER BY uc.expires_at ASC
          ");
          $couponStmt->bind_param("i", $user_id);
          $couponStmt->execute();
          $coupons_result = $couponStmt->get_result();

          if ($coupons_result->num_rows === 0) {
              if (isset($user['has_spun']) && (int)$user['has_spun'] === 0) {
                  echo '<p style="color: #64748b; font-size: 14px; margin-bottom: 15px; line-height: 1.5;">You haven\'t used your exclusive welcome spin yet!</p>';
                  echo '<button type="button" class="btn btn-warning fw-bold w-100" data-bs-toggle="modal" data-bs-target="#spinWheelModal" style="background: #ffca28; color: #000; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 14px;">🎁 Spin the Lucky Wheel</button>';
              } else {
                  echo '<p style="color: #64748b; font-size: 14px; font-style: italic; margin: 0; line-height: 1.5;">No coupons available.</p>';
              }
          } else {
              while ($cRow = $coupons_result->fetch_assoc()) {
                  $expiryTimestamp = strtotime($cRow['expires_at']);
                  $remainingSeconds = $expiryTimestamp - time();
                  $hours = floor($remainingSeconds / 3600);
                  $minutes = floor(($remainingSeconds % 3600) / 60);

                  $discountText = ($cRow['type'] === 'percentage') ? ((float)$cRow['discount'] . '%') : ('Rs. ' . (float)$cRow['discount']);
                  ?>
                  <div style="background: #fffbeb; border: 1px dashed #fbbf24; border-radius: 10px; padding: 15px; margin-bottom: 12px; position: relative; width: 100%; box-sizing: border-box;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                      <span style="font-weight: bold; font-size: 18px; color: #d97706; font-family: monospace; letter-spacing: 1px;">
                        <?php echo htmlspecialchars($cRow['coupon_code']); ?>
                      </span>
                      <button onclick="copyCouponCode('<?php echo htmlspecialchars($cRow['coupon_code']); ?>', this)" style="background: none; border: none; color: #d97706; cursor: pointer; padding: 2px; font-size: 13px; font-weight: bold; display: flex; align-items: center; gap: 4px; outline: none;" title="Copy Code">
                        <i class="bi bi-clipboard"></i> Copy
                      </button>
                    </div>
                    <div style="font-size: 14px; color: #78350f; font-weight: 600; margin-bottom: 8px;">
                      <?php echo $discountText; ?> OFF (Min Order: Rs. <?php echo (float)$cRow['min_order_amount']; ?>)
                    </div>
                    <div style="font-size: 12px; color: #dc2626; font-weight: bold;" class="coupon-timer" data-expire="<?php echo $expiryTimestamp; ?>">
                      <i class="bi bi-clock-history"></i> Expires in: <?php echo $hours; ?>h <?php echo $minutes; ?>m
                    </div>
                  </div>
                  <?php
              }
          }
          ?>
        </div>
      </div>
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
  <!-- DELETE ACCOUNT MODAL -->
  <div id="deleteAccountModal" style="
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.6);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    backdrop-filter: blur(4px);
  ">
    <div style="background: #fff; padding: 25px; border-radius: 12px; width: 90%; max-width: 450px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-top: 5px solid #ef4444; text-align: left;">
      <h3 style="margin: 0 0 12px 0; color: #1e293b; font-size: 18px; font-weight: bold;">Confirm Account Deletion</h3>
      <p style="color: #64748b; font-size: 14px; margin-bottom: 20px; line-height: 1.6;">
        To proceed with deleting your account, please request a verification OTP code. We will send a 6-digit verification code to your registered email: <strong><?php echo htmlspecialchars($user['email']); ?></strong>
      </p>

      <!-- Step 1: Send OTP -->
      <div id="deleteStep1">
        <button onclick="sendDeleteOTP(this)" style="width: 100%; padding: 12px; background: #ef4444; color: #fff; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; transition: background 0.2s;">
          Send Verification OTP
        </button>
      </div>

      <!-- Step 2: Verify OTP (Hidden by default) -->
      <div id="deleteStep2" style="display: none;">
        <div style="margin-bottom: 15px;">
          <label style="font-size: 13px; font-weight: 600; display: block; margin-bottom: 5px; color: #475569;">Enter 6-Digit OTP</label>
          <input type="text" id="deleteOtpInput" maxlength="6" placeholder="Enter OTP code" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; text-align: center; font-size: 18px; font-family: monospace; letter-spacing: 4px;">
        </div>
        <button onclick="confirmDeleteAccount(this)" style="width: 100%; padding: 12px; background: #dc2626; color: #fff; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; transition: background 0.2s; margin-bottom: 10px;">
          Confirm Delete Permanently
        </button>
        <button onclick="sendDeleteOTP(this)" id="resendDeleteOtpBtn" style="background: none; border: none; color: #4f46e5; cursor: pointer; font-size: 13px; font-weight: bold; width: 100%; text-align: center; text-decoration: underline;">
          Resend OTP
        </button>
      </div>

      <div style="display: flex; gap: 10px; margin-top: 20px; border-top: 1px solid #edf2f7; padding-top: 15px; justify-content: flex-end;">
        <button onclick="closeDeleteAccountModal()" style="background: #e2e8f0; color: #334155; padding: 8px 16px; font-size: 13px; border-radius: 6px; border: none; cursor: pointer; font-weight: bold;">
          Cancel
        </button>
      </div>
    </div>
  </div>

  <!-- External JS Asset -->
  <script src="assets/js/dashboard.js"></script>
  <script>
    function openDeleteAccountModal() {
      document.getElementById('deleteAccountModal').style.display = 'flex';
      document.getElementById('deleteStep1').style.display = 'block';
      document.getElementById('deleteStep2').style.display = 'none';
      document.getElementById('deleteOtpInput').value = '';
    }

    function closeDeleteAccountModal() {
      document.getElementById('deleteAccountModal').style.display = 'none';
    }

    function sendDeleteOTP(btn) {
      const origText = btn.innerText;
      btn.innerText = 'Sending...';
      btn.disabled = true;

      fetch('send_delete_otp.php', { method: 'POST' })
        .then(response => response.json())
        .then(data => {
          btn.innerText = origText;
          btn.disabled = false;
          if (data.status === 'success') {
            alert(data.message);
            document.getElementById('deleteStep1').style.display = 'none';
            document.getElementById('deleteStep2').style.display = 'block';
          } else {
            alert(data.message);
          }
        })
        .catch(err => {
          btn.innerText = origText;
          btn.disabled = false;
          alert('Network error. Failed to send OTP.');
        });
    }

    function confirmDeleteAccount(btn) {
      const otpVal = document.getElementById('deleteOtpInput').value.trim();
      if (otpVal.length < 6) {
        alert('Please enter a valid 6-digit OTP.');
        return;
      }

      const origText = btn.innerText;
      btn.innerText = 'Deleting Account...';
      btn.disabled = true;

      const formData = new FormData();
      formData.append('otp', otpVal);

      fetch('confirm_delete_account.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          btn.innerText = origText;
          btn.disabled = false;
          if (data.status === 'success') {
            alert(data.message);
            window.location.href = 'login.php';
          } else {
            alert(data.message);
          }
        })
        .catch(err => {
          btn.innerText = origText;
          btn.disabled = false;
          alert('Network error. Failed to confirm deletion.');
        });
    }
  </script>
  </body>
  </html>