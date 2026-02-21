<?php
session_start();
include "db_connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<h2>Invalid Request</h2>";
    echo "<p>Only POST method is allowed.</p>";
    echo "<p><a href='cart_onclick.php'>Back to Cart</a></p>";
    exit();
}

$user_id = intval($_SESSION['user_id']);
$grand_total = floatval($_POST['grand_total'] ?? 0);

if ($grand_total <= 0) {
    fail("Invalid order total.");
}

// Send data to place_order.php via cURL (COD flag)
$post_data = [
    'user_id' => $user_id,
    'grand_total' => $grand_total,
    'payment_method' => 'COD'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/place_order.php');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$response_data = json_decode($response, true);

if ($http_code === 200 && isset($response_data['success']) && $response_data['success']) {
    $_SESSION['payment_confirmation'] = [
        'card_last4' => 'COD',
        'amount' => $grand_total,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    header("Location: order_success.php");
    exit();
} else {
    $error_message = $response_data['message'] ?? 'Order failed. Try again.';
    fail($error_message);
}

// Error handling
function fail($message) {
    echo "<h2>Order Failed</h2>";
    echo "<p>" . htmlspecialchars($message) . "</p>";
    echo "<p><a href='cart_onclick.php'>Back to Cart</a></p>";
    exit();
}
?>
