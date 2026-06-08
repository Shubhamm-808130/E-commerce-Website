<?php
include 'config/db.php';

$pincode = $_POST['pincode'];

$query = $conn->query("SELECT * FROM delivery_pincodes WHERE pincode='$pincode'");

if ($query->num_rows > 0) {
  echo "available";
} else {
  echo "not_available";
}
