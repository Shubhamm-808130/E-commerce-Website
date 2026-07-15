<?php
include_once __DIR__ . '/config/session.php';
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = (int) $_SESSION['user_id'];
$order_id = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;

if ($order_id <= 0) {
  header("Location: Myproject.php");
  exit;
}

// Fetch the order — must belong to the logged-in user (prevents viewing others' orders)
$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
  header("Location: Myproject.php");
  exit;
}

// Fetch items for this order
$itemStmt = $conn->prepare("
  SELECT oi.*, p.name, p.image
  FROM order_items oi
  JOIN products p ON oi.product_id = p.id
  WHERE oi.order_id = ?
");
$itemStmt->bind_param("i", $order_id);
$itemStmt->execute();
$items = $itemStmt->get_result();

// Fetch delivery address for this order
$addrStmt = $conn->prepare("SELECT * FROM order_addresses WHERE order_id = ?");
$addrStmt->bind_param("i", $order_id);
$addrStmt->execute();
$addr = $addrStmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Order Confirmed - Laddoo</title>

  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ffecd2, #fcb69f);
    }

    .wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    .success-card {
      width: 600px;
      max-width: 100%;
      background: white;
      border-radius: 20px;
      padding: 35px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }

    .tick {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      background: #28a745;
      color: white;
      font-size: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 15px;
    }

    h2 {
      text-align: center;
      margin: 0 0 5px;
    }

    .sub {
      text-align: center;
      color: #666;
      margin-bottom: 25px;
    }

    .order-box {
      background: #fafafa;
      border-radius: 12px;
      padding: 15px;
      margin-bottom: 15px;
    }

    .item-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 8px 0;
      border-bottom: 1px solid #eee;
    }

    .item-row img {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 8px;
      margin-right: 10px;
    }

    .item-left {
      display: flex;
      align-items: center;
    }

    .total-row {
      display: flex;
      justify-content: space-between;
      font-weight: bold;
      font-size: 18px;
      margin-top: 10px;
    }

    .address-text {
      color: #444;
      font-size: 14px;
      line-height: 1.5;
    }

    h4 {
      margin: 0 0 10px;
    }

    .btn-home {
      display: block;
      width: 100%;
      text-align: center;
      background: #ff7a18;
      color: white;
      text-decoration: none;
      padding: 14px;
      border-radius: 12px;
      margin-top: 20px;
      font-weight: 600;
    }
  </style>
</head>

<body>

  <div class="wrapper">
    <div class="success-card">

      <div class="tick">✓</div>
      <h2>Order Placed Successfully!</h2>
      <p class="sub">Order ID: #<?php echo $order['order_id']; ?> &middot; Status: <?php echo htmlspecialchars($order['order_status']); ?></p>

      <div class="order-box">
        <h4>Items</h4>
        <?php while ($item = $items->fetch_assoc()) { ?>
          <div class="item-row">
            <div class="item-left">
              <img src="Admin/uploads/<?php echo htmlspecialchars($item['image']); ?>">
              <span><?php echo htmlspecialchars($item['name']); ?> &times; <?php echo (int) $item['quantity']; ?></span>
            </div>
            <span>₹<?php echo htmlspecialchars($item['price'] * $item['quantity']); ?></span>
          </div>
        <?php } ?>

        <div class="total-row">
          <span>Total (<?php echo htmlspecialchars($order['payment_method']); ?>)</span>
          <span>₹<?php echo htmlspecialchars($order['total_amount']); ?></span>
        </div>
      </div>

      <div class="order-box">
        <h4>Delivery Address</h4>
        <div class="address-text">
          <?php if ($addr) { ?>
            <strong><?php echo htmlspecialchars($addr['name']); ?></strong><br>
            <?php echo htmlspecialchars($addr['address']); ?><br>
            <?php echo htmlspecialchars($addr['city'] . ', ' . $addr['state'] . ' - ' . $addr['pincode']); ?><br>
            📞 <?php echo htmlspecialchars($addr['mobile']); ?>
          <?php } else { ?>
            <?php echo htmlspecialchars($order['address']); ?>
          <?php } ?>
        </div>
      </div>

      <a href="order_history.php" class="btn-home">View My Orders</a>
      <a href="Myproject.php" class="btn-home" style="background:#666; margin-top:10px;">Continue Shopping</a>

    </div>
  </div>

</body>

</html>