<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("location:../login.php");
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>User Dashboard</title>
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body>

  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <span class="navbar-brand">Welcome <?php echo $_SESSION['user_name']; ?></span>
      <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </nav>

  <div class="container mt-5">
    <div class="alert alert-success">
      <h4>User Dashboard</h4>
      <p>You are successfully logged in 🎉</p>
    </div>
  </div>

</body>

</html>
