<?php
session_start();
include('C:\xampp\htdocs\shoes_website\db_connection.php');

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

// Handle cart item deletion
if (isset($_GET['delete'])) {
    $cart_id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT);
    if ($cart_id) {
        $stmt = $conn->prepare("DELETE FROM `cart` WHERE `cart_id` = ?");
        $stmt->bind_param("i", $cart_id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: users_cart_items.php");
    exit;
}

// Fetch all cart items with user and product details
$cart_result = $conn->query("
    SELECT c.cart_id, c.user_id, c.product_id, c.quantity, c.added_at, 
           u.username, p.product_name 
    FROM `cart` c
    JOIN `signup_db` u ON c.user_id = u.user_id
    JOIN `products` p ON c.product_id = p.product_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users Cart Items</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f8f9fa;
        }
        h1 {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        table th, table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        table th {
            background-color: #f1f1f1;
        }
        .actions a {
            color: #007bff;
            text-decoration: none;
        }
        .actions a:hover {
            text-decoration: underline;
        }
        a.back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #007bff;
            text-decoration: none;
        }
        a.back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>

<h1>Users Cart Items</h1>

<table>
    <thead>
        <tr>
            <th>Cart ID</th>
            <th>User</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Added At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($cart_item = $cart_result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($cart_item['cart_id']) ?></td>
                <td><?= htmlspecialchars($cart_item['username']) ?> (ID: <?= htmlspecialchars($cart_item['user_id']) ?>)</td>
                <td><?= htmlspecialchars($cart_item['product_name']) ?> (ID: <?= htmlspecialchars($cart_item['product_id']) ?>)</td>
                <td><?= htmlspecialchars($cart_item['quantity']) ?></td>
                <td><?= htmlspecialchars($cart_item['added_at']) ?></td>
                <td class="actions">
                    <a href="?delete=<?= htmlspecialchars($cart_item['cart_id']) ?>" onclick="return confirm('Remove this item from the cart?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>