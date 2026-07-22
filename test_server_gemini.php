<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/plain; charset=utf-8');

echo "=== Gemini Live Server Connection Test ===\n\n";

$helper_file = __DIR__ . '/includes/gemini_helper.php';
if (!file_exists($helper_file)) {
  die("Error: includes/gemini_helper.php not found.\n");
}
include_once $helper_file;

$config_file = __DIR__ . '/config/ai_config.php';
if (!file_exists($config_file)) {
  die("Error: config/ai_config.php not found.\n");
}

echo "1. Checking API Key Configuration:\n";
if (!defined('GEMINI_API_KEY')) {
  echo " - GEMINI_API_KEY: NOT DEFINED\n\n";
} else {
  $key = GEMINI_API_KEY;
  echo " - GEMINI_API_KEY: DEFINED\n";
  echo " - Key Prefix: " . substr($key, 0, 8) . "...\n";
  echo " - Key Length: " . strlen($key) . " chars\n";
  if (strpos($key, 'AIzaSy') !== 0) {
    echo " - WARNING: Key does not start with standard 'AIzaSy' Google API key prefix!\n";
  }
  echo "\n";
}

echo "2. Making test request to Gemini API (using includes/gemini_helper.php):\n";
$response = callGeminiAPI("Hello, reply with only the word 'YES'.");

if ($response === null) {
  echo " - Status: FAILED (callGeminiAPI returned null)\n";
  echo " - Check if your API Key in config/ai_config.php is active and correct.\n";
} else {
  echo " - Status: SUCCESS\n";
  echo " - Response: '{$response}'\n";
}

echo "\nTest Complete.\n";
?>
