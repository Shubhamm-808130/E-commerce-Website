<?php
require_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/config/session.php';

if (isset($_POST['register'])) {

  $name = $_POST['name'];
  $email = $_POST['email'];
  $mobile = $_POST['mobile'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  // Check email already exists
  $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {

    echo "<script>alert('Email already registered');</script>";
  } else {

    $stmt = $conn->prepare("INSERT INTO users(name,email,mobile,password) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss", $name, $email, $mobile, $password);

    if ($stmt->execute()) {

      // 👉 Get inserted user ID
      $user_id = $stmt->insert_id;

      // 👉 AUTO LOGIN
      $_SESSION['user_id'] = $user_id;
      $_SESSION['user_name'] = $name;

      // 👉 Redirect to HOME PAGE
      header("Location: Myproject.php");
      exit();
    } else {
      echo "Error: " . $conn->error;
    }
  }
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>User Register</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>

<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow">
          <div class="card-header bg-primary text-white text-center">
            <h4>User Registration</h4>
          </div>
          <div class="card-body">
            <form method="post">
              <input class="form-control mb-3" name="name" placeholder="Full Name" required>
              <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>

              <!-- FIXED -->
              <input class="form-control mb-3" name="mobile" type="text" placeholder="Mobile Number" required>

              <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
              <button class="btn btn-primary w-100" name="register">Register</button>
            </form>
            <p class="text-center mt-3">
              Already have an account? <a href="login.php">Login</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>

</html>