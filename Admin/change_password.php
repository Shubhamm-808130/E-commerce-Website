<?php
include_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/config/db.php';

// login check
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

$msg = "";

if (isset($_POST['change'])) {

  $username = $_SESSION['admin'];
  $old_pass = $_POST['old_password'];
  $new_pass = $_POST['new_password'];

  // fetch current password
  $stmt = mysqli_prepare($conn, "SELECT password FROM admin WHERE username=?");
  mysqli_stmt_bind_param($stmt, "s", $username);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $admin = mysqli_fetch_assoc($result);

  // verify old password
  if ($admin && password_verify($old_pass, $admin['password'])) {

    // hash new password
    $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);

    // update password
    $update = mysqli_prepare($conn, "UPDATE admin SET password=? WHERE username=?");
    mysqli_stmt_bind_param($update, "ss", $new_hash, $username);
    mysqli_stmt_execute($update);

    $msg = "Password changed successfully ✅";
  } else {
    $msg = "Old password is incorrect ❌";
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <title>Change Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/dark_mode.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">

  <div class="container mt-5">
    <div class="col-md-4 mx-auto">
      <div class="card p-4">

        <h4 class="text-center">Change Password</h4>

        <?php if ($msg) { ?>
          <div class="alert alert-info"><?php echo $msg; ?></div>
        <?php } ?>

        <form method="post">
          <input type="password" name="old_password" class="form-control mb-2" placeholder="Old Password" required>
          <input type="password" name="new_password" class="form-control mb-2" placeholder="New Password" required>
          <button name="change" class="btn btn-primary w-100">Change Password</button>
        </form>

      </div>
    </div>
  </div>

  <script src="assets/dark_mode.js"></script>
</body>

</html>