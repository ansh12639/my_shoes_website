<?php
session_start();
include "db_connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if (isset($_POST['cart_id'])) {
    $cart_id = $_POST['cart_id'];
    $stmt = $conn->prepare("DELETE FROM `cart` WHERE `cart_id` = ?");
    $stmt->bind_param("i", $cart_id);

    if ($stmt->execute()) {
        header("Location: cart_onclick.php");
    } else {
        echo "Failed to remove item.";
    }
} else {
    echo "No cart item specified.";
}
?>
