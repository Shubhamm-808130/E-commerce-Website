<?php
$servername = "localhost"; // apne server ka naam
$username = "root"; // apne database ka username
$password = "";
$database = "laddoo"; // apne database ka naam_

$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set Indian Standard Time (IST) timezone for PHP and MySQL
date_default_timezone_set('Asia/Kolkata');
mysqli_query($conn, "SET time_zone = '+05:30'");