<?php
include "db_connection.php";

if (!isset($_GET['product_id'])) {
    echo json_encode(["error" => "Product ID is required."]);
    exit();
}

$id = intval($_GET['product_id']);
$sql = "SELECT `product_id`, `image_path`, `product_name`, `product_price`, `product_info` FROM `products` WHERE `product_id` = '$id'";
$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    echo json_encode($row);
} else {
    echo json_encode(["error" => "Product not found."]);
}

$conn->close();
?>