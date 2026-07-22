<?php
// Enable error reporting to diagnose 500 errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once __DIR__ . '/config/session.php';

if (!isset($_SESSION['admin'])) {
  header('HTTP/1.1 403 Forbidden');
  die("Access denied. Please login to the Admin Dashboard first.");
}

header('Content-Type: text/plain; charset=utf-8');

echo "====================================================\n";
echo "       Laddoo Store Complete Site Diagnostics       \n";
echo "====================================================\n\n";

// --------------------------------------------------
// 1. PHP SERVER ENVIRONMENT
// --------------------------------------------------
echo "=== [1/6] PHP & Server Environment Check ===\n";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "\n";
echo "OS Version: " . PHP_OS . "\n";

$extensions = [
  'curl' => 'cURL (Required for Postal API Check)',
  'mysqli' => 'MySQLi (Required for Database connection)',
  'gd' => 'GD (Required for image resizing/compression)',
  'openssl' => 'OpenSSL (Required for secure mail / APIs)',
  'session' => 'Session (Required for logins & cart)',
  'json' => 'JSON (Required for ajax API responses)'
];

foreach ($extensions as $ext => $label) {
  $loaded = extension_loaded($ext);
  echo "Extension '$label': " . ($loaded ? '[ PASS ] Loaded' : '[ FAIL ] MISSING') . "\n";
}

echo "Post Max Size: " . ini_get('post_max_size') . "\n";
echo "Upload Max Filesize: " . ini_get('upload_max_filesize') . "\n";
echo "Memory Limit: " . ini_get('memory_limit') . "\n";
echo "Default Timezone: " . date_default_timezone_get() . "\n";
echo "Session Save Path Writeable: " . (is_writable(session_save_path() ?: sys_get_temp_dir()) ? '[ PASS ]' : '[ WARNING ] Non-writeable') . "\n\n";

// --------------------------------------------------
// 2. CRITICAL FILES & DIRECTORIES INTEGRITY
// --------------------------------------------------
echo "=== [2/6] File and Directory Structure Check ===\n";
$critical_files = [
  'config/db.php' => 'Database Credentials file',
  'config/session.php' => 'Session Init file',
  'includes/header.php' => 'Public header template',
  'includes/footer.php' => 'Public footer template',
  'includes/email_helper.php' => 'Email SMTP helper',
  'Myproject.php' => 'Sweets Store Homepage',
  'login.php' => 'User login page',
  'register.php' => 'User signup page',
  'verify_register.php' => 'Email activation page',
  'checkout_cart.php' => 'Multi-item Checkout page',
  'order_now.php' => 'Single-item Buy Now checkout page',
  'order_history.php' => 'User Order status panel',
  'Admin/dashboard.php' => 'Admin dashboard',
  'Admin/pincodes.php' => 'Allowed States controller'
];

foreach ($critical_files as $file => $desc) {
  $path = __DIR__ . '/' . $file;
  echo "File '$file' ($desc): " . (file_exists($path) ? '[ PASS ] Found' : '[ FAIL ] MISSING') . "\n";
}

$dirs = ['uploads', 'uploads/products', 'libs', 'libs/PHPMailer'];
foreach ($dirs as $dir) {
  $path = __DIR__ . '/' . $dir;
  if (file_exists($path)) {
    echo "Directory '$dir': EXISTS & " . (is_writable($path) ? 'WRITEABLE [ PASS ]' : 'READ-ONLY [ WARNING ]') . "\n";
  } else {
    echo "Directory '$dir': [ FAIL ] MISSING\n";
  }
}
echo "\n";

// --------------------------------------------------
// 3. DATABASE CONNECTION & INTEGRITY
// --------------------------------------------------
echo "=== [3/6] Database Integrity Check ===\n";
$db_file = __DIR__ . '/config/db.php';
if (!file_exists($db_file)) {
  echo "[ FAIL ] Cannot test database, config/db.php not found.\n\n";
} else {
  include $db_file;
  if (!isset($conn) || !$conn) {
    echo "[ FAIL ] Database connection variable \$conn is not initialized.\n\n";
  } else {
    echo "Database Server Connection: [ PASS ] Successful\n";
    $server_info = $conn->server_info;
    echo "MySQL Server Version: " . $server_info . "\n";
    
    // Check all project tables
    $tables = [
      'admin' => 'Admin accounts',
      'admin_password_resets' => 'Admin reset keys',
      'allowed_states' => 'Serviceable States list',
      'cart' => 'User shopping carts',
      'categories' => 'Product categories',
      'contact_inquiries' => 'User contact forms',
      'coupons' => 'Promo discount codes',
      'favorites' => 'User product wishlists',
      'orders' => 'Order headers',
      'order_items' => 'Order item specifics',
      'order_addresses' => 'Order delivery addresses',
      'products' => 'Sweets item records',
      'reviews' => 'Product stars & testimonials',
      'sliders' => 'Homepage promotional sliders',
      'users' => 'Customer registration accounts',
      'user_addresses' => 'Saved address profiles',
      'user_coupons' => 'Used/assigned coupon mappings'
    ];
    
    echo "\nTable Status & Record Counts:\n";
    foreach ($tables as $table => $desc) {
      $check = $conn->query("SHOW TABLES LIKE '$table'");
      if ($check && $check->num_rows > 0) {
        $countRes = $conn->query("SELECT COUNT(*) as cnt FROM `$table`");
        $count = $countRes ? $countRes->fetch_assoc()['cnt'] : 'Error';
        echo " - '$table' ($desc): [ EXISTS ] - $count records\n";
      } else {
        echo " - '$table' ($desc): [ FAIL ] MISSING FROM DATABASE\n";
      }
    }
    
    // Check old table dropped status
    $old_table = $conn->query("SHOW TABLES LIKE 'delivery_pincodes'");
    if ($old_table && $old_table->num_rows > 0) {
      echo "\n[ WARNING ] Old table 'delivery_pincodes' still exists. It should be dropped to clean up database space.\n";
    } else {
      echo "\nOld table 'delivery_pincodes' dropped successfully: [ PASS ]\n";
    }
  }
}
echo "\n";

// --------------------------------------------------
// 4. API CONNECTIVITY
// --------------------------------------------------
echo "=== [4/6] Third-Party API Integration Check ===\n";
$test_pin = "110001"; // New Delhi
$api_url = "https://api.postalpincode.in/pincode/" . $test_pin;
echo "Testing India Post API connectivity via url: $api_url\n";

if (function_exists('curl_init')) {
  $ch = curl_init();
  curl_setopt($ch, CURLOPT_URL, $api_url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_TIMEOUT, 6);
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  $response = curl_exec($ch);
  $err = curl_error($ch);
  curl_close($ch);
  
  if ($err) {
    echo "cURL API Request Failed: $err\n";
    echo "[ WARNING ] India Post API could not be reached via cURL. Your server host might be blocking outgoing HTTPS ports.\n";
  } else {
    echo "cURL API Connection: [ PASS ] Successful\n";
    $json = json_decode($response, true);
    if (is_array($json) && isset($json[0]['Status'])) {
      echo "API Status Code: " . $json[0]['Status'] . " (District: " . ($json[0]['PostOffice'][0]['District'] ?? 'Unknown') . ")\n";
      echo "[ PASS ] API Integration is fully functional on your server!\n";
    } else {
      echo "[ WARNING ] API returned unexpected data structure.\n";
    }
  }
} else {
  $response = @file_get_contents($api_url);
  if ($response) {
    echo "file_get_contents Connection: [ PASS ] Successful\n";
  } else {
    echo "[ FAIL ] Outgoing connections are completely blocked. allow_url_fopen and cURL are disabled.\n";
  }
}
echo "\n";

// --------------------------------------------------
// 5. MAILING SYSTEM & PHPMailer
// --------------------------------------------------
echo "=== [5/6] Mailing System Check ===\n";
$phpmailer_path = __DIR__ . '/libs/PHPMailer/';
$files_needed = ['PHPMailer.php', 'SMTP.php', 'Exception.php'];
$all_mail_files_exist = true;

foreach ($files_needed as $f) {
  if (file_exists($phpmailer_path . $f)) {
    echo "PHPMailer Core File '$f': [ PASS ] Found\n";
  } else {
    echo "PHPMailer Core File '$f': [ FAIL ] MISSING\n";
    $all_mail_files_exist = false;
  }
}

if ($all_mail_files_exist) {
  echo "PHPMailer Libraries Status: [ PASS ] Complete\n";
} else {
  echo "PHPMailer Libraries Status: [ FAIL ] INCOMPLETE. Email verification will not work.\n";
}

$email_helper = __DIR__ . '/includes/email_helper.php';
if (file_exists($email_helper)) {
  include_once $email_helper;
  // Check defined constants without leaking password value
  echo "SMTP Configuration Constants check:\n";
  echo " - SMTP_HOST: " . (defined('SMTP_HOST') && SMTP_HOST !== '' ? '[ CONFIGURED ]' : '[ MISSING ]') . "\n";
  echo " - SMTP_USER: " . (defined('SMTP_USER') && SMTP_USER !== '' ? '[ CONFIGURED ]' : '[ MISSING ]') . "\n";
  echo " - SMTP_PORT: " . (defined('SMTP_PORT') && SMTP_PORT !== '' ? '[ CONFIGURED ]' : '[ MISSING ]') . "\n";
  echo " - SMTP_PASS: " . (defined('SMTP_PASS') && SMTP_PASS !== '' ? '[ CONFIGURED ]' : '[ MISSING ]') . "\n";
} else {
  echo "[ FAIL ] email_helper.php not found.\n";
}
echo "\n";

// --------------------------------------------------
// 6. SESSION STATE DIAGNOSTIC
// --------------------------------------------------
echo "=== [6/6] Session & Active Logins Check ===\n";
echo "Session Status: ACTIVE\n";
echo "Active Session Keys: ";
if (!empty($_SESSION)) {
  echo implode(', ', array_keys($_SESSION)) . "\n";
  if (isset($_SESSION['user_id'])) {
    echo " - Logged in User ID: " . $_SESSION['user_id'] . "\n";
  }
  if (isset($_SESSION['admin'])) {
    echo " - Logged in Admin: " . $_SESSION['admin'] . "\n";
  }
} else {
  echo "EMPTY (No active user/admin session cookies found)\n";
}

echo "\n====================================================\n";
echo "          Diagnostics Complete - All Audited        \n";
echo "====================================================\n";
?>
