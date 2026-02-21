<?php
session_start();
include "db_connection.php";

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Validate payment data
$required_fields = ['grand_total', 'payment_method', 'user_id'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field])) {
        header("Location: payment.php?error=Missing payment information");
        exit();
    }
}

$grand_total = floatval($_POST['grand_total']);
$payment_method = htmlspecialchars($_POST['payment_method']);
$user_id = intval($_POST['user_id']);

// Validate session user matches form user and input data
if ($user_id !== $_SESSION['user_id'] || $grand_total <= 0 || $user_id <= 0) {
    header("Location: payment.php?error=Invalid payment details");
    exit();
}

// Begin transaction
$conn->begin_transaction();

try {
    // 1. Insert order record
    $stmt = $conn->prepare("INSERT INTO `orders` 
                          (`user_id`, `total_amount`, `payment_method`, `order_date`, `status`) 
                          VALUES (?, ?, ?, CURRENT_TIMESTAMP, ?)");
    
    if ($stmt === false) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $status = 'Pending';
    $stmt->bind_param("idss", $user_id, $grand_total, $payment_method, $status);
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $order_id = $conn->insert_id;
    $stmt->close();

    // 2. Get cart items and insert into order_items table
    $cart_items = $conn->prepare("SELECT product_id, quantity FROM cart WHERE user_id = ?");
    $cart_items->bind_param("i", $user_id);
    $cart_items->execute();
    $items = $cart_items->get_result();
    
    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
    if ($item_stmt === false) {
        throw new Exception("Prepare failed for order_items: " . $conn->error);
    }
    while ($item = $items->fetch_assoc()) {
        $item_stmt->bind_param("iii", $order_id, $item['product_id'], $item['quantity']);
        if (!$item_stmt->execute()) {
            throw new Exception("Failed to insert order item: " . $item_stmt->error);
        }
    }
    $item_stmt->close();
    $cart_items->close();

    // 3. Clear cart
    $stmt = $conn->prepare("DELETE FROM `cart` WHERE `user_id` = ?");
    
    if ($stmt === false) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("i", $user_id);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to clear cart: " . $stmt->error);
    }
    
    $stmt->close();

    // Commit transaction
    $conn->commit();

    // Redirect to success page
    header("Location: success.php?order_id=" . $order_id);
    exit();

} catch (Exception $e) {
    // Rollback on error
    if (isset($conn) && method_exists($conn, 'rollback')) {
        $conn->rollback();
    }
    error_log("Payment Error: " . $e->getMessage());
    header("Location: payment.php?error=" . urlencode("Payment processing failed. Please try again."));
    exit();
}
?>