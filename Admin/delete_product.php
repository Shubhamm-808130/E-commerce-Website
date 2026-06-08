<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

if (isset($_GET['id'])) {

  $id = intval($_GET['id']);

  // Delete image also (optional)
  $res = $conn->query("SELECT image FROM products WHERE id=$id");
  $data = $res->fetch_assoc();

  if ($data && $data['image']) {
    unlink("../uploads/" . $data['image']);
  }

  // Delete product
  $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();

  header("Location: products.php?deleted=1");
  exit();
}
