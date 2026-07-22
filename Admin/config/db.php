<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "laddoo";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
  die("Database connection failed: " . mysqli_connect_error());
}

// Set Indian Standard Time (IST) timezone for PHP and MySQL
date_default_timezone_set('Asia/Kolkata');
mysqli_query($conn, "SET time_zone = '+05:30'");