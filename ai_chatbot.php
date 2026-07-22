<?php
include_once __DIR__ . '/config/session.php';
include_once __DIR__ . '/config/db.php';
include_once __DIR__ . '/includes/gemini_helper.php';

header('Content-Type: application/json');

$message = trim($_POST['message'] ?? '');

if (empty($message)) {
  echo json_encode(['reply' => "Please say something!"]);
  exit();
}

if (strlen($message) > 400) {
  echo json_encode(['reply' => "Aapka message kaafi lamba hai! 🍬 Please isse thoda chhota kijiye (max 400 characters)."]);
  exit();
}

// Rate Limiting: Max 10 messages per minute
if (!isset($_SESSION['ai_chat_requests'])) {
  $_SESSION['ai_chat_requests'] = [];
}
$now = time();
$_SESSION['ai_chat_requests'] = array_filter($_SESSION['ai_chat_requests'], function($t) use ($now) {
  return ($now - $t) < 60;
});
if (count($_SESSION['ai_chat_requests']) >= 10) {
  echo json_encode(['reply' => "Too many messages! 🍬 Please wait a minute before messaging again."]);
  exit();
}
$_SESSION['ai_chat_requests'][] = $now;

// 1. Gather dynamic catalog context from DB
$catalogContext = "Available sweets & dry fruits catalog:\n";
$catRes = $conn->query("SELECT id, name, price, offer_price, description FROM products WHERE status = 1");
if ($catRes && $catRes->num_rows > 0) {
  while ($p = $catRes->fetch_assoc()) {
    $price = (!empty($p['offer_price']) && $p['offer_price'] > 0) ? $p['offer_price'] : $p['price'];
    $catalogContext .= "- {$p['name']} (ID: {$p['id']}): Rs. {$price}. Description: {$p['description']}\n";
  }
}

// 2. Gather user session context
$userContext = "User is browsing as guest.";
if (isset($_SESSION['user_id'])) {
  $uid = intval($_SESSION['user_id']);
  $uName = $_SESSION['user_name'] ?? 'Customer';
  $userContext = "Logged-in user: {$uName} (User ID: {$uid}).\n";

  // Get last order
  $orderRes = $conn->query("SELECT order_id, total_amount, payment_status, order_status, order_date FROM orders WHERE user_id = $uid ORDER BY order_id DESC LIMIT 1");
  if ($orderRes && $orderRes->num_rows > 0) {
    $o = $orderRes->fetch_assoc();
    $userContext .= "User's last order: Order ID #{$o['order_id']}, Total: Rs. {$o['total_amount']}, Payment: {$o['payment_status']}, Status: {$o['order_status']}, Date: {$o['order_date']}.";
  } else {
    $userContext .= "User hasn't placed any orders yet.";
  }
}

// 3. Define Shop policies
$shopPolicies = "
General Shop Policies:
- Flat 10% Discount on First Order of Rs.799/- (Promo Code automatically won/found in lucky wheel).
- Free Shipping on orders above Rs. 1499/-.
- Standard delivery timeline: Deliver to home by Tomorrow.
- Returns: Allowed within 24 hours of delivery.
";

// 4. Construct System Instruction
$systemInstruction = "
You are the sweet, polite, and helpful AI assistant for the 'Online Sweets & Dry Fruit Store' (Laddoo Store).
Your job is to assist users in selecting sweets/dry fruits, recommending products, guiding them on gift combos, and answering order status queries.

Guidelines:
- Keep your answers concise, warm, and helpful (maximum 2-3 sentences where possible).
- Use sweets emojis (🍬, 🎁, 📦, 🚚, 🛍️) to make it friendly.
- Always refer to products from the provided catalog. Use the catalog product names.
- If the user asks about their order, use the provided order context.
- Translate/talk in a mix of Hindi and English (Hinglish) if appropriate, as the store is popular in India.
- If you don't know or if a product is not in our list, recommend a similar sweet from our catalog.

" . $userContext . "\n\n" . $catalogContext . "\n\n" . $shopPolicies;

// 5. Call Gemini
$aiResponse = callGeminiAPI($message, $systemInstruction);

if ($aiResponse === null) {
  // Graceful fallback response when API key is missing or failed
  $fallbackReplies = [
    "Dhanyawad sweets store par inquiry karne ke liye! 🍬 Hamare paas premium Laddoos, Kaju Katli aur dry fruits available hain. Aap shop explore kar ke add to cart karein aur order place karein! Agar aapko koi personal support chahiye, toh contact page use karein.",
    "Hello! 🍭 Hamare store par aapko Best Combo Laddoos, Dry fruits aur Special hampers milenge. Abhi hamara AI system server updates par hai, par aap normal shopping continue kar sakte hain! FREE delivery Rs. 1499 se upar par hai. 🚚",
    "Welcome to Laddoo Store! 🎁 Aap hamari website se easily order place kar sakte hain. Delivery kal tak aapke address par ho jayegi. Kisi specific help ke liye contact page se message send karein!"
  ];
  $aiResponse = $fallbackReplies[array_rand($fallbackReplies)];
}

echo json_encode(['reply' => $aiResponse]);