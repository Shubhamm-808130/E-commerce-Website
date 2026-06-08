<?php
include '../config/db.php';

$order_id = $_POST['order_id'];
$status = $_POST['status'];

$conn->query("UPDATE orders SET order_status='$status' WHERE order_id='$id'");
