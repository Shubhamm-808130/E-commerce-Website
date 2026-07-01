<?php
include("../Laddoo/Admin/config/db.php");
session_start();

$msg = "";
if (isset($_POST['login'])) {
  $u = $_POST['username'];
  $p = $_POST['password'];

  $q = mysqli_query($conn, "SELECT * FROM admin WHERE username='$u' AND password='$p'");
  if (mysqli_num_rows($q) > 0) {
    $_SESSION['admin'] = $u;
    header("location:dashboard.php");
  } else {
    $msg = "Invalid Admin Credentials";
  }
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Admin Login</title>
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body class="bg-dark">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow">
          <div class="card-header bg-danger text-white text-center">
            <h4>Admin Login</h4>
          </div>
          <div class="card-body">
            <?php if ($msg) { ?>
              <div class="alert alert-danger"><?php echo $msg; ?></div>
            <?php } ?>
            <form method="post">
              <input class="form-control mb-3" name="username" placeholder="Username" required>
              <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
              <button class="btn btn-danger w-100" name="login">Login</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>

</html>