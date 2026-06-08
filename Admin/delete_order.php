<?php
include '../config/db.php';

$id = $_POST['id'];

$conn->query("DELETE FROM orders WHERE order_id='$id'");
