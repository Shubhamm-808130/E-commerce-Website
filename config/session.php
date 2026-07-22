<?php
// Keep user sessions alive until logout instead of expiring after the default inactivity window.
$lifetime = 60 * 60 * 24 * 30; // 30 days
session_set_cookie_params([
  'lifetime' => $lifetime,
  'path' => '/',
  'domain' => '',
  'secure' => true,      // Cookie sent only over HTTPS
  'httponly' => true,    // Prevents JavaScript cookie theft (XSS Protection)
  'samesite' => 'Lax'    // Protects against CSRF (Cross-Site Request Forgery)
]);

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}