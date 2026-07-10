<?php
require_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/../config/session.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

if (isset($_GET['id'])) {

  $id = intval($_GET['id']);
  $uploadDir = __DIR__ . "/uploads/";

  function deleteUploadFile($filename, $uploadDir)
  {
    if (empty($filename) || strpos($filename, '/') !== false || strpos($filename, '..') !== false) {
      return;
    }
    $path = $uploadDir . $filename;
    if (file_exists($path)) {
      unlink($path);
    }
  }

  $res = $conn->prepare("SELECT image FROM products WHERE id=?");
  $res->bind_param("i", $id);
  $res->execute();
  $data = $res->get_result()->fetch_assoc();

  $sliderRes = $conn->prepare("SELECT left_image, right_image FROM sliders WHERE product_id=? LIMIT 1");
  $sliderRes->bind_param("i", $id);
  $sliderRes->execute();
  $sliderData = $sliderRes->get_result()->fetch_assoc();

  if ($sliderData) {
    deleteUploadFile($sliderData['left_image'], $uploadDir);
    deleteUploadFile($sliderData['right_image'], $uploadDir);

    $delSlider = $conn->prepare("DELETE FROM sliders WHERE product_id=?");
    $delSlider->bind_param("i", $id);
    $delSlider->execute();
  }

  if ($data && $data['image']) {
    deleteUploadFile($data['image'], $uploadDir);
  }

  $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();

  header("Location: products.php?deleted=1");
  exit();
}
