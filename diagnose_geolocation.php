<?php
require_once __DIR__ . '/config/db.php';

echo "<h1>Geolocation Diagnostics</h1>";

// 1. Check table existence
$tableCheck = $conn->query("SHOW TABLES LIKE 'visitor_logs'");
if ($tableCheck && $tableCheck->num_rows > 0) {
  echo "<p style='color:green; font-weight:bold;'>✓ Table 'visitor_logs' exists.</p>";
} else {
  echo "<p style='color:red; font-weight:bold;'>✗ Table 'visitor_logs' does not exist.</p>";
}

// 2. Check and force add columns
$checkCol = $conn->query("SHOW COLUMNS FROM visitor_logs LIKE 'latitude'");
if ($checkCol && $checkCol->num_rows === 0) {
  echo "<p>Attempting to add latitude and longitude columns...</p>";
  $alter = $conn->query("ALTER TABLE visitor_logs ADD COLUMN latitude DECIMAL(10, 8) DEFAULT NULL, ADD COLUMN longitude DECIMAL(11, 8) DEFAULT NULL");
  if ($alter) {
    echo "<p style='color:green; font-weight:bold;'>✓ Columns added successfully!</p>";
  } else {
    echo "<p style='color:red; font-weight:bold;'>✗ Failed to add columns: " . $conn->error . "</p>";
  }
} else {
  echo "<p style='color:green; font-weight:bold;'>✓ Columns 'latitude' and 'longitude' already exist in the database.</p>";
}

// 3. Show current table columns
$desc = $conn->query("DESCRIBE visitor_logs");
if ($desc) {
  echo "<h3>Current Table Structure:</h3><pre>";
  while ($r = $desc->fetch_assoc()) {
    echo $r['Field'] . " - " . $r['Type'] . " (Null: " . $r['Null'] . ")\n";
  }
  echo "</pre>";
} else {
  echo "<p style='color:red;'>Failed to fetch table structure.</p>";
}
