<?php
session_start();
include "db_connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cart_onclick.php");
    exit();
}

$user_id = intval($_POST['user_id'] ?? $_SESSION['user_id']);
$grand_total = floatval($_POST['grand_total'] ?? 0);
$payment_method = $_POST['payment_method'] ?? 'Card';

if ($user_id <= 0 || $grand_total <= 0) {
    header("Location: cart_onclick.php");
    exit();
}

// Validate payment method
if (!in_array($payment_method, ['Card', 'COD'])) {
    header("Location: cart_onclick.php");
    exit();
}

// Start transaction
$conn->begin_transaction();

try {
    // Insert order into orders table
    $sql = "INSERT INTO `orders` (`user_id`, `total_amount`, `payment_method`, `order_date`, `status`) VALUES (?, ?, ?, NOW(), 'Pending')";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Prepare failed for order insert: " . $conn->error);
    }
    $stmt->bind_param("ids", $user_id, $grand_total, $payment_method);
    if (!$stmt->execute()) {
        throw new Exception("Order insert failed: " . $stmt->error);
    }
    $order_id = $stmt->insert_id;

    // Insert order items from the cart
    $cart_sql = "SELECT `product_id`, `quantity` FROM `cart` WHERE `user_id` = ?";
    $cart_stmt = $conn->prepare($cart_sql);
    if (!$cart_stmt) {
        throw new Exception("Prepare failed for cart fetch: " . $conn->error);
    }
    $cart_stmt->bind_param("i", $user_id);
    $cart_stmt->execute();
    $result = $cart_stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception("Cart is empty. Cannot place order.");
    }

    $insert_items_sql = "INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`) VALUES (?, ?, ?)";
    $insert_stmt = $conn->prepare($insert_items_sql);
    if (!$insert_stmt) {
        throw new Exception("Prepare failed for order items insert: " . $conn->error);
    }

    while ($row = $result->fetch_assoc()) {
        $insert_stmt->bind_param("iii", $order_id, $row['product_id'], $row['quantity']);
        if (!$insert_stmt->execute()) {
            throw new Exception("Order items insert failed: " . $insert_stmt->error);
        }
    }

    // Clear cart
    $delete_cart_sql = "DELETE FROM `cart` WHERE `user_id` = ?";
    $delete_stmt = $conn->prepare($delete_cart_sql);
    if (!$delete_stmt) {
        throw new Exception("Prepare failed for cart delete: " . $conn->error);
    }
    $delete_stmt->bind_param("i", $user_id);
    if (!$delete_stmt->execute()) {
        throw new Exception("Cart clear failed: " . $delete_stmt->error);
    }

    // Commit transaction
    $conn->commit();

    // Redirect to success page
    header("Location: order_success.php");
    exit();
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    error_log("Order placement error: " . $e->getMessage());
    echo "<h2>Error</h2>";
    echo "<p>Failed to place order: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><a href='cart_onclick.php'>Back to Cart</a></p>";
    exit();
}
?>