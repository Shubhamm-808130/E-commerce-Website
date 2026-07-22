<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require_once __DIR__ . '/../config/email_config.php';
require_once __DIR__ . '/../libs/PHPMailer/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/SMTP.php';

/**
 * Sends a password reset OTP email using PHPMailer via Gmail SMTP.
 */
function sendOTPEmail($to, $name, $otp) {
  $mail = new PHPMailer(true);

  try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;

    // Recipients
    $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
    $mail->addAddress($to, $name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Password Reset OTP - Laddoo Homemade Sweets';

    // HTML Message Body
    $mail->Body    = "
      <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);'>
        <div style='text-align: center; border-bottom: 2px solid #f59e0b; padding-bottom: 16px; margin-bottom: 24px;'>
          <h2 style='color: #d97706; margin: 0; text-transform: uppercase; letter-spacing: 1px;'>Laddoo Store 🍬</h2>
        </div>
        <p style='font-size: 16px; color: #1e293b;'>Hello <strong>" . htmlspecialchars($name) . "</strong>,</p>
        <p style='font-size: 15px; color: #475569; line-height: 1.6;'>We received a request to reset the password for your account. Please use the following One-Time Password (OTP) to reset your password:</p>
        <div style='text-align: center; margin: 32px 0;'>
          <span style='display: inline-block; font-family: monospace; font-size: 36px; font-weight: 700; color: #1e293b; background: #fef3c7; border: 2px dashed #fbbf24; padding: 12px 36px; border-radius: 8px; letter-spacing: 4px;'>" . $otp . "</span>
        </div>
        <p style='font-size: 14px; color: #dc2626; font-weight: 500; text-align: center;'>This OTP is valid for 15 minutes. Please do not share this code with anyone.</p>
        <div style='border-top: 1px solid #e2e8f0; padding-top: 16px; margin-top: 24px; font-size: 13px; color: #64748b; text-align: center;'>
          <p style='margin: 0;'>If you did not request a password reset, please ignore this email.</p>
          <p style='margin: 8px 0 0 0;'>&copy; " . date('Y') . " Laddoo Store. All rights reserved.</p>
        </div>
      </div>
    ";

    $mail->AltBody = "Hello " . $name . ",\n\nWe received a request to reset your password. Use this OTP code: " . $otp . "\n\nThis OTP is valid for 15 minutes. If you did not request this, you can ignore this email.";

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("PHPMailer Error: {$mail->ErrorInfo}");
    return false;
  }
}

/**
 * Sends a registration activation OTP email using PHPMailer via Gmail SMTP.
 */
function sendRegistrationOTPEmail($to, $name, $otp) {
  $mail = new PHPMailer(true);

  try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;

    // Recipients
    $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
    $mail->addAddress($to, $name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Verify Your Email - Laddoo Homemade Sweets';

    // HTML Message Body
    $mail->Body    = "
      <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);'>
        <div style='text-align: center; border-bottom: 2px solid #f59e0b; padding-bottom: 16px; margin-bottom: 24px;'>
          <h2 style='color: #d97706; margin: 0; text-transform: uppercase; letter-spacing: 1px;'>Laddoo Store 🍬</h2>
        </div>
        <p style='font-size: 16px; color: #1e293b;'>Hello <strong>" . htmlspecialchars($name) . "</strong>,</p>
        <p style='font-size: 15px; color: #475569; line-height: 1.6;'>Thank you for registering at Laddoo Homemade Sweets! To complete your registration and activate your account, please enter the following 6-digit OTP code on the verification page:</p>
        <div style='text-align: center; margin: 32px 0;'>
          <span style='display: inline-block; font-family: monospace; font-size: 36px; font-weight: 700; color: #1e293b; background: #fef3c7; border: 2px dashed #fbbf24; padding: 12px 36px; border-radius: 8px; letter-spacing: 4px;'>" . $otp . "</span>
        </div>
        <p style='font-size: 14px; color: #dc2626; font-weight: 500; text-align: center;'>This code is valid for 30 minutes. Please do not share this OTP with anyone.</p>
        <div style='border-top: 1px solid #e2e8f0; padding-top: 16px; margin-top: 24px; font-size: 13px; color: #64748b; text-align: center;'>
          <p style='margin: 0;'>If you did not sign up for this account, you can safely ignore this email.</p>
          <p style='margin: 8px 0 0 0;'>&copy; " . date('Y') . " Laddoo Store. All rights reserved.</p>
        </div>
      </div>
    ";

    $mail->AltBody = "Hello " . $name . ",\n\nThank you for registering at Laddoo. Use this OTP code to verify your account: " . $otp . "\n\nThis OTP is valid for 30 minutes.";

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("PHPMailer Error: {$mail->ErrorInfo}");
    return false;
  }
}

/**
 * Sends an account deletion OTP email using PHPMailer via Gmail SMTP.
 */
function sendDeleteAccountOTPEmail($to, $name, $otp) {
  $mail = new PHPMailer(true);

  try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;

    // Recipients
    $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
    $mail->addAddress($to, $name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Confirm Account Deletion - Laddoo Homemade Sweets';

    // HTML Message Body
    $mail->Body    = "
      <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);'>
        <div style='text-align: center; border-bottom: 2px solid #ef4444; padding-bottom: 16px; margin-bottom: 24px;'>
          <h2 style='color: #ef4444; margin: 0; text-transform: uppercase; letter-spacing: 1px;'>Laddoo Store 🍬</h2>
        </div>
        <p style='font-size: 16px; color: #1e293b;'>Hello <strong>" . htmlspecialchars($name) . "</strong>,</p>
        <p style='font-size: 15px; color: #475569; line-height: 1.6;'>We received a request to permanently delete your account. This action cannot be undone. Please use the following One-Time Password (OTP) to confirm the deletion:</p>
        <div style='text-align: center; margin: 32px 0;'>
          <span style='display: inline-block; font-family: monospace; font-size: 36px; font-weight: 700; color: #1e293b; background: #fee2e2; border: 2px dashed #f87171; padding: 12px 36px; border-radius: 8px; letter-spacing: 4px;'>" . $otp . "</span>
        </div>
        <p style='font-size: 14px; color: #dc2626; font-weight: 500; text-align: center;'>This OTP is valid for 10 minutes. Please do not share this code with anyone.</p>
        <div style='border-top: 1px solid #e2e8f0; padding-top: 16px; margin-top: 24px; font-size: 13px; color: #64748b; text-align: center;'>
          <p style='margin: 0;'>If you did not request this deletion, please log in immediately and secure your account.</p>
          <p style='margin: 8px 0 0 0;'>&copy; " . date('Y') . " Laddoo Store. All rights reserved.</p>
        </div>
      </div>
    ";

    $mail->AltBody = "Hello " . $name . ",\n\nWe received a request to permanently delete your account. Use this OTP code to confirm: " . $otp . "\n\nThis OTP is valid for 10 minutes. If you did not request this, please secure your account.";

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("PHPMailer Error: {$mail->ErrorInfo}");
    return false;
  }
}

/**
 * Sends an order confirmation email to the customer.
 */
function sendOrderConfirmationEmail($order_id) {
  global $conn;

  // 1. Fetch order details
  $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
  $stmt->bind_param("i", $order_id);
  $stmt->execute();
  $order = $stmt->get_result()->fetch_assoc();
  if (!$order) return false;

  $user_id = $order['user_id'];
  $total_amount = $order['total_amount'];
  $payment_method = $order['payment_method'];
  $payment_status = $order['payment_status'];
  $order_date = $order['order_date'];
  $address_text = $order['address'];
  $mobile_text = $order['mobile'];

  // 2. Fetch user details
  $userStmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
  $userStmt->bind_param("i", $user_id);
  $userStmt->execute();
  $user = $userStmt->get_result()->fetch_assoc();
  if (!$user) return false;

  $email = $user['email'];
  $name = $user['name'];

  // 3. Fetch order items
  $itemsStmt = $conn->prepare("
    SELECT oi.*, p.name as product_name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
  ");
  $itemsStmt->bind_param("i", $order_id);
  $itemsStmt->execute();
  $itemsResult = $itemsStmt->get_result();

  $itemsHtml = '';
  while ($item = $itemsResult->fetch_assoc()) {
    $subtotal = $item['price'] * $item['quantity'];
    $itemsHtml .= "
      <tr>
        <td style='padding: 10px; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 14px;'>{$item['product_name']}</td>
        <td style='padding: 10px; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 14px; text-align: center;'>{$item['quantity']}</td>
        <td style='padding: 10px; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 14px; text-align: right;'>Rs. {$item['price']}</td>
        <td style='padding: 10px; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 14px; text-align: right;'>Rs. {$subtotal}</td>
      </tr>
    ";
  }

  // 4. Send Email via PHPMailer
  $mail = new PHPMailer(true);
  try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;

    $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
    $mail->addAddress($email, $name);
    $mail->isHTML(true);
    $mail->Subject = "Order Placed Successfully! (Order ID: #{$order_id})";

    $mail->Body = "
      <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);'>
        <div style='text-align: center; border-bottom: 2px solid #f59e0b; padding-bottom: 16px; margin-bottom: 24px;'>
          <h2 style='color: #d97706; margin: 0; text-transform: uppercase; letter-spacing: 1px;'>Laddoo Store 🍬</h2>
          <p style='color: #64748b; font-size: 14px; margin: 4px 0 0 0;'>Order Confirmation</p>
        </div>
        
        <p style='font-size: 16px; color: #1e293b;'>Hello <strong>" . htmlspecialchars($name) . "</strong>,</p>
        <p style='font-size: 15px; color: #475569; line-height: 1.6;'>Thank you for your purchase! Your order has been successfully placed. Here are the details of your order:</p>
        
        <div style='background: #f8fafc; border: 1px solid #e2e8f0; padding: 15px; border-radius: 8px; margin: 20px 0;'>
          <table style='width: 100%; border-collapse: collapse;'>
            <tr>
              <td style='color: #64748b; font-size: 13px; padding-bottom: 5px;'>Order ID</td>
              <td style='color: #1e293b; font-size: 13px; font-weight: bold; text-align: right; padding-bottom: 5px;'>#{$order_id}</td>
            </tr>
            <tr>
              <td style='color: #64748b; font-size: 13px; padding-bottom: 5px;'>Order Date</td>
              <td style='color: #1e293b; font-size: 13px; text-align: right; padding-bottom: 5px;'>{$order_date}</td>
            </tr>
            <tr>
              <td style='color: #64748b; font-size: 13px; padding-bottom: 5px;'>Payment Method</td>
              <td style='color: #1e293b; font-size: 13px; text-align: right; padding-bottom: 5px;'>{$payment_method}</td>
            </tr>
            <tr>
              <td style='color: #64748b; font-size: 13px;'>Payment Status</td>
              <td style='color: #1e293b; font-size: 13px; text-align: right; font-weight: bold;'>{$payment_status}</td>
            </tr>
          </table>
        </div>

        <h3 style='color: #0f172a; font-size: 16px; border-bottom: 1px solid #cbd5e1; padding-bottom: 8px; margin-bottom: 12px;'>Order Summary</h3>
        <table style='width: 100%; border-collapse: collapse; margin-bottom: 20px;'>
          <thead>
            <tr style='background: #f1f5f9;'>
              <th style='padding: 10px; text-align: left; font-size: 12px; color: #475569; font-weight: 600;'>Product</th>
              <th style='padding: 10px; text-align: center; font-size: 12px; color: #475569; font-weight: 600;'>Qty</th>
              <th style='padding: 10px; text-align: right; font-size: 12px; color: #475569; font-weight: 600;'>Price</th>
              <th style='padding: 10px; text-align: right; font-size: 12px; color: #475569; font-weight: 600;'>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            {$itemsHtml}
            <tr>
              <td colspan='3' style='padding: 12px 10px; text-align: right; font-weight: bold; color: #1e293b;'>Total Amount</td>
              <td style='padding: 12px 10px; text-align: right; font-weight: bold; color: #d97706; font-size: 16px;'>Rs. {$total_amount}</td>
            </tr>
          </tbody>
        </table>

        <h3 style='color: #0f172a; font-size: 16px; border-bottom: 1px solid #cbd5e1; padding-bottom: 8px; margin-bottom: 12px;'>Shipping Address</h3>
        <p style='font-size: 14px; color: #334155; line-height: 1.5; background: #fffbeb; border: 1px solid #fde68a; padding: 12px; border-radius: 8px; margin: 0 0 24px 0;'>
          " . nl2br(htmlspecialchars($address_text)) . "<br>
          <strong>Mobile:</strong> " . htmlspecialchars($mobile_text) . "
        </p>

        <div style='border-top: 1px solid #e2e8f0; padding-top: 16px; margin-top: 24px; font-size: 13px; color: #64748b; text-align: center;'>
          <p style='margin: 0;'>If you have any questions, feel free to contact us.</p>
          <p style='margin: 8px 0 0 0;'>&copy; " . date('Y') . " Laddoo Store. All rights reserved.</p>
        </div>
      </div>
    ";

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("PHPMailer sendOrderConfirmationEmail Error: {$mail->ErrorInfo}");
    return false;
  }
}

/**
 * Sends an order delivery confirmation email containing an invoice download link.
 */
function sendOrderDeliveredEmail($order_id) {
  global $conn;

  // 1. Fetch order details
  $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
  $stmt->bind_param("i", $order_id);
  $stmt->execute();
  $order = $stmt->get_result()->fetch_assoc();
  if (!$order) return false;

  $user_id = $order['user_id'];
  $total_amount = $order['total_amount'];
  $order_date = $order['order_date'];
  $address_text = $order['address'];

  // 2. Fetch user details
  $userStmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
  $userStmt->bind_param("i", $user_id);
  $userStmt->execute();
  $user = $userStmt->get_result()->fetch_assoc();
  if (!$user) return false;

  $email = $user['email'];
  $name = $user['name'];

  // 3. Generate Dynamic Domain URL
  $isLocal = ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['SERVER_ADDR'] === '127.0.0.1');
  $domain = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];
  if ($isLocal) {
    $domain .= "/Laddoo";
  }
  $invoiceUrl = $domain . "/invoice.php?order_id=" . $order_id;

  // 4. Send Email via PHPMailer
  $mail = new PHPMailer(true);
  try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;

    $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
    $mail->addAddress($email, $name);
    $mail->isHTML(true);
    $mail->Subject = "Your Order Has Been Delivered! (Order ID: #{$order_id})";

    $mail->Body = "
      <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);'>
        <div style='text-align: center; border-bottom: 2px solid #10b981; padding-bottom: 16px; margin-bottom: 24px;'>
          <h2 style='color: #10b981; margin: 0; text-transform: uppercase; letter-spacing: 1px;'>Laddoo Store 🍬</h2>
          <p style='color: #64748b; font-size: 14px; margin: 4px 0 0 0;'>Delivery Confirmation</p>
        </div>
        
        <p style='font-size: 16px; color: #1e293b;'>Hello <strong>" . htmlspecialchars($name) . "</strong>,</p>
        <p style='font-size: 15px; color: #475569; line-height: 1.6;'>Great news! Your order has been delivered successfully to the registered delivery address. We hope you love your sweet treats!</p>
        
        <div style='background: #ecfdf5; border: 1px solid #a7f3d0; padding: 15px; border-radius: 8px; margin: 20px 0;'>
          <table style='width: 100%; border-collapse: collapse;'>
            <tr>
              <td style='color: #065f46; font-size: 14px; padding-bottom: 5px; font-weight: bold;'>Order ID</td>
              <td style='color: #065f46; font-size: 14px; font-weight: bold; text-align: right; padding-bottom: 5px;'>#{$order_id}</td>
            </tr>
            <tr>
              <td style='color: #065f46; font-size: 13px; padding-bottom: 5px;'>Delivery Date</td>
              <td style='color: #065f46; font-size: 13px; text-align: right; padding-bottom: 5px;'>" . date('d M Y h:i A') . "</td>
            </tr>
            <tr>
              <td style='color: #065f46; font-size: 13px;'>Total Amount Paid</td>
              <td style='color: #065f46; font-size: 14px; text-align: right; font-weight: bold;'>Rs. {$total_amount}</td>
            </tr>
          </table>
        </div>

        <p style='font-size: 15px; color: #475569; line-height: 1.6; text-align: center; margin: 30px 0;'>
          A dynamic digital invoice is now available for download. You can download and save it for your records by clicking the button below:
        </p>

        <div style='text-align: center; margin: 25px 0;'>
          <a href='{$invoiceUrl}' target='_blank' style='display: inline-block; background: #10b981; color: #ffffff; text-decoration: none; padding: 14px 28px; border-radius: 8px; font-weight: bold; font-size: 15px; box-shadow: 0 4px 10px rgba(16,185,129,0.2);'>
            📥 Download PDF Invoice
          </a>
        </div>

        <p style='font-size: 13px; color: #94a3b8; text-align: center; margin-bottom: 24px;'>
          Note: You will need to log in to your Laddoo Store account to safely access and print your invoice.
        </p>

        <div style='border-top: 1px solid #e2e8f0; padding-top: 16px; margin-top: 24px; font-size: 13px; color: #64748b; text-align: center;'>
          <p style='margin: 0;'>Thank you for choosing Laddoo Homemade Sweets!</p>
          <p style='margin: 8px 0 0 0;'>&copy; " . date('Y') . " Laddoo Store. All rights reserved.</p>
        </div>
      </div>
    ";

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("PHPMailer sendOrderDeliveredEmail Error: {$mail->ErrorInfo}");
    return false;
  }
}
?>