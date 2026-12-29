<?php
// Dynamic Visitor Tracking Helper Script

if (session_status() === PHP_SESSION_NONE) {
  include_once __DIR__ . '/../config/session.php';
}
include_once __DIR__ . '/../config/db.php';

$visitor_ip = $_SERVER['REMOTE_ADDR'] ?? '';
$visitor_ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
$visitor_url = $_SERVER['REQUEST_URI'] ?? '';
$visitor_ref = $_SERVER['HTTP_REFERER'] ?? '';
$visitor_sess = session_id();
$visitor_user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

// 1. Create table dynamically if not exists (runs once per session to save load)
if (!isset($_SESSION['visitor_table_checked'])) {
  $conn->query("CREATE TABLE IF NOT EXISTS visitor_logs (
      id INT AUTO_INCREMENT PRIMARY KEY,
      session_id VARCHAR(100) NOT NULL,
      ip_address VARCHAR(45) NOT NULL,
      user_agent VARCHAR(255) DEFAULT NULL,
      page_url VARCHAR(255) NOT NULL,
      user_id INT DEFAULT NULL,
      referrer VARCHAR(255) DEFAULT NULL,
      latitude DECIMAL(10, 8) DEFAULT NULL,
      longitude DECIMAL(11, 8) DEFAULT NULL,
      visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )");
  
  // Alter existing table if columns are missing
  $checkGeoCol = $conn->query("SHOW COLUMNS FROM visitor_logs LIKE 'latitude'");
  if ($checkGeoCol && $checkGeoCol->num_rows === 0) {
    $conn->query("ALTER TABLE visitor_logs ADD COLUMN latitude DECIMAL(10, 8) DEFAULT NULL, ADD COLUMN longitude DECIMAL(11, 8) DEFAULT NULL");
  }
  
  $_SESSION['visitor_table_checked'] = true;
}

// 2. Link previous guest sessions to user ID if they just logged in/registered
if ($visitor_user_id !== null && !isset($_SESSION['session_linked_to_uid'])) {
  $linkStmt = $conn->prepare("UPDATE visitor_logs SET user_id = ? WHERE session_id = ? AND user_id IS NULL");
  if ($linkStmt) {
    $linkStmt->bind_param("is", $visitor_user_id, $visitor_sess);
    $linkStmt->execute();
    $linkStmt->close();
  }
  $_SESSION['session_linked_to_uid'] = true;
}

// 3. Reset logged pages cache if user login status changes (e.g. guest logs in)
if (!isset($_SESSION['last_tracked_user_id']) || $_SESSION['last_tracked_user_id'] !== $visitor_user_id) {
  $_SESSION['logged_pages'] = [];
  $_SESSION['last_tracked_user_id'] = $visitor_user_id;
}

// Log the visit only if not already logged in this page session (limits DB writes)
if (!isset($_SESSION['logged_pages']) || !is_array($_SESSION['logged_pages'])) {
  $_SESSION['logged_pages'] = [];
}
if (!in_array($visitor_url, $_SESSION['logged_pages'])) {
  $logStmt = $conn->prepare("INSERT INTO visitor_logs (session_id, ip_address, user_agent, page_url, user_id, referrer) VALUES (?, ?, ?, ?, ?, ?)");
  if ($logStmt) {
    $logStmt->bind_param("ssssis", $visitor_sess, $visitor_ip, $visitor_ua, $visitor_url, $visitor_user_id, $visitor_ref);
    $logStmt->execute();
    $logStmt->close();
  }
  $_SESSION['logged_pages'][] = $visitor_url;
}
