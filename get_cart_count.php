<?php
session_start();
header("Content-Type: application/json");

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["count" => 0]);  // Return 0 if not logged in
    exit();
}

require 'db_connection.php';
$user_id = $_SESSION['user_id'];

// Prepare and execute the query to get the total quantity of items in the cart
$stmt = $conn->prepare("SELECT SUM(quantity) as `total` FROM `cart` WHERE `user_id` = ?");
$stmt->bind_param("i", $user_id);

// Execute the query and check if successful
if (!$stmt->execute()) {
    echo json_encode(["count" => 0]);  // Return 0 if the query fails
    exit();
}

$result = $stmt->get_result();
$row = $result->fetch_assoc();

// Return the total count in JSON format
echo json_encode(["count" => $row['total'] ?? 0]);
