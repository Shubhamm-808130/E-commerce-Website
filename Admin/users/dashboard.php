<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("location:login.php");
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container">
      <a class="navbar-brand">Admin Panel</a>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </nav>

  <div class="container mt-5">
    <div class="row">
      <div class="col-md-4">
        <div class="card bg-primary text-white mb-3">
          <div class="card-body">
            <h5>Total Users</h5>
            <p>Manage Users</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card bg-success text-white mb-3">
          <div class="card-body">
            <h5>Products</h5>
            <p>Add / Manage Products</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card bg-warning text-dark mb-3">
          <div class="card-body">
            <h5>Orders</h5>
            <p>View Orders</p>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>

</html>
