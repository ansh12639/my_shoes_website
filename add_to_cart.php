<?php
session_start();
require 'db_connection.php';

header('Content-Type: application/json');

// Make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['product_id']) || !isset($data['quantity'])) {
    echo json_encode(['success' => false, 'error' => 'Missing product ID or quantity']);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = intval($data['product_id']);
$quantity = intval($data['quantity']);

// Check if product exists
$check = $conn->prepare("SELECT * FROM `products` WHERE `product_id` = ?");
$check->bind_param("i", $product_id);
$check->execute();
$checkResult = $check->get_result();

if ($checkResult->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Product does not exist']);
    exit;
}

// Check if already in cart
$checkCart = $conn->prepare("SELECT * FROM `cart` WHERE `user_id` = ? AND `product_id` = ?");
$checkCart->bind_param("ii", $user_id, $product_id);
$checkCart->execute();
$cartResult = $checkCart->get_result();

if ($cartResult->num_rows > 0) {
    // Update quantity
    $update = $conn->prepare("UPDATE `cart` SET `quantity` = `quantity` + ? WHERE `user_id` = ? AND `product_id` = ?");
    $update->bind_param("iii", $quantity, $user_id, $product_id);
    $update->execute();
} else {
    // Insert new cart item
    $insert = $conn->prepare("INSERT INTO `cart` (`user_id`, `product_id`, `quantity`) VALUES (?, ?, ?)");
    $insert->bind_param("iii", $user_id, $product_id, $quantity);
    $insert->execute();
}

echo json_encode(['success' => true]);
?>
