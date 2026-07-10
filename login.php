<?php
require_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/config/session.php';

$msg = "";

if (isset($_POST['login'])) {

  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

      session_regenerate_id(true);

      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['name'];

      header("Location: Myproject.php");
      exit();
    } else {
      $msg = "Invalid Email or Password";
    }
  } else {
    $msg = "Invalid Email or Password";
  }
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>User Login</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow">
          <div class="card-header bg-success text-white text-center">
            <h4>User Login</h4>
          </div>
          <div class="card-body">
            <?php if ($msg) { ?>
              <div class="alert alert-danger"><?php echo $msg; ?></div>
            <?php } ?>
            <form method="post">
              <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
              <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
              <button class="btn btn-success w-100" name="login">Login</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>

</html>