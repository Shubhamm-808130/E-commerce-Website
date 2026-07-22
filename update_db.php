<?php
require_once __DIR__ . '/config/db.php';

echo "=== Running Database Schema Updates ===<br><br>";

// 1. Add deleted_at column if it doesn't exist
$check = $conn->query("SHOW COLUMNS FROM users LIKE 'deleted_at'");
if ($check && $check->num_rows === 0) {
  $sql = "ALTER TABLE users ADD COLUMN deleted_at datetime DEFAULT NULL";
  if ($conn->query($sql)) {
    echo "✅ Success: Added 'deleted_at' column to 'users' table.<br>";
  } else {
    echo "❌ Error adding column: " . $conn->error . "<br>";
  }
} else {
  echo "ℹ️ Information: 'deleted_at' column already exists in 'users' table.<br>";
}

echo "<br>Done.";
?>
