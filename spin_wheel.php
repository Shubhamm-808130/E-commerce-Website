<?php
include_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized: Please log in first.']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Check if user has already spun the wheel
$userStmt = $conn->prepare("SELECT has_spun FROM users WHERE id = ?");
$userStmt->bind_param("i", $user_id);
$userStmt->execute();
$userRes = $userStmt->get_result()->fetch_assoc();

if (!$userRes) {
    echo json_encode(['success' => false, 'message' => 'User not found.']);
    exit;
}

if ((int)$userRes['has_spun'] === 1) {
    echo json_encode(['success' => false, 'message' => 'You have already used your spin!']);
    exit;
}

// Ensure there is at least one active coupon in the system. If not, auto-create a welcome coupon.
$checkCoupon = $conn->query("SELECT id FROM coupons WHERE status = 1 AND (expiry_date >= CURDATE() OR expiry_date IS NULL) LIMIT 1");
if ($checkCoupon->num_rows === 0) {
    $code = 'WELCOME10';
    $type = 'percentage';
    $discount = 10.00;
    $min_amount = 200.00;
    $expiry = date('Y-m-d', strtotime('+1 year'));

    $insertCoupon = $conn->prepare("INSERT INTO coupons (code, type, discount, min_order_amount, status, expiry_date) VALUES (?, ?, ?, ?, 1, ?)");
    $insertCoupon->bind_param("ssdds", $code, $type, $discount, $min_amount, $expiry);
    $insertCoupon->execute();
}

// Fetch active coupons
$couponsRes = $conn->query("SELECT id, code, discount, type FROM coupons WHERE status = 1 AND (expiry_date >= CURDATE() OR expiry_date IS NULL) LIMIT 4");
$activeCoupons = [];
while ($row = $couponsRes->fetch_assoc()) {
    $activeCoupons[] = $row;
}

// Build 8 segments dynamically (4 coupons and 4 blanks, alternating for an exact 50% / 50% split)
$segments = [];
$defaultCoupons = [
    ['id' => 0, 'code' => 'NEWUSER20', 'discount' => 20.00, 'type' => 'percentage'],
    ['id' => 0, 'code' => 'WELCOME10', 'discount' => 10.00, 'type' => 'percentage'],
    ['id' => 0, 'code' => 'NEWUSER20', 'discount' => 20.00, 'type' => 'percentage'],
    ['id' => 0, 'code' => 'WELCOME10', 'discount' => 10.00, 'type' => 'percentage']
];

for ($i = 0; $i < 8; $i++) {
    if ($i % 2 === 0) {
        // Even indices (0, 2, 4, 6): Coupons
        $couponIdx = $i / 2;
        if (isset($activeCoupons[$couponIdx])) {
            $segments[$i] = [
                'type' => 'coupon',
                'data' => $activeCoupons[$couponIdx]
            ];
        } else {
            // Fallback
            $segments[$i] = [
                'type' => 'coupon',
                'data' => (count($activeCoupons) > 0) ? $activeCoupons[0] : $defaultCoupons[$couponIdx]
            ];
        }
    } else {
        // Odd indices (1, 3, 5, 7): Loss
        $segments[$i] = [
            'type' => 'loss',
            'label' => 'Better Luck Next Time'
        ];
    }
}

// Pre-determine the spin outcome securely on the server (1 in 8 chance per segment, 50% overall win/loss rate)
$winning_index = rand(0, 7);
$outcome = $segments[$winning_index];

$conn->begin_transaction();

try {
    if ($outcome['type'] === 'coupon') {
        $coupon = $outcome['data'];
        $coupon_id = (int)$coupon['id'];

        // If the coupon was the default fallback (not in db yet), look it up or resolve ID
        if ($coupon_id === 0) {
            $lookup = $conn->query("SELECT id FROM coupons WHERE code = 'WELCOME10' LIMIT 1")->fetch_assoc();
            $coupon_id = $lookup ? (int)$lookup['id'] : 1;
        }

        // Expiry date set to exactly 24 hours from now
        $expires_at = date('Y-m-d H:i:s', strtotime('+24 hours'));

        // Insert into user_coupons
        $insertUserCoupon = $conn->prepare("INSERT INTO user_coupons (user_id, coupon_id, coupon_code, expires_at) VALUES (?, ?, ?, ?)");
        $insertUserCoupon->bind_param("iiss", $user_id, $coupon_id, $coupon['code'], $expires_at);
        $insertUserCoupon->execute();
    }

    // Set has_spun = 1 in users table
    $updateUser = $conn->prepare("UPDATE users SET has_spun = 1 WHERE id = ?");
    $updateUser->bind_param("i", $user_id);
    $updateUser->execute();

    $conn->commit();

    // Prepare response data
    $response = [
        'success' => true,
        'winning_index' => $winning_index,
        'prize_type' => $outcome['type']
    ];

    if ($outcome['type'] === 'coupon') {
        $response['prize_name'] = $outcome['data']['code'];
        $response['discount'] = $outcome['data']['discount'];
        $response['discount_type'] = $outcome['data']['type'];
        $response['expires_at'] = date('d M Y h:i A', strtotime('+24 hours'));
    } else {
        $response['prize_name'] = 'Better Luck Next Time';
    }

    echo json_encode($response);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'An error occurred while processing the spin: ' . $e->getMessage()]);
}
?>