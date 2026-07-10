<?php
// Keep user sessions alive until logout instead of expiring after the default inactivity window.
$lifetime = 60 * 60 * 24 * 30; // 30 days
session_set_cookie_params($lifetime, '/');
ini_set('session.gc_maxlifetime', (string) $lifetime);
ini_set('session.cookie_lifetime', (string) $lifetime);

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
