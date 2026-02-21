<?php
session_start();
include('C:\xampp\htdocs\shoes_website\db_connection.php');

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background-color: #f8f9fa;
            color: #343a40;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            height: 100%;
            background-color: #343a40;
            padding-top: 20px;
            color: #fff;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .sidebar a {
            display: block;
            color: #ccc;
            padding: 12px 20px;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background-color: #495057;
            color: #fff;
        }
        .main-content {
            margin-left: 240px;
            padding: 40px;
        }
        h1 {
            margin-bottom: 20px;
        }
        .dashboard-box {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .card {
            background: #fff;
            padding: 25px;
            border-radius: 16px;
            width: 220px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card h2 {
            font-size: 18px;
            margin-bottom: 10px;
            color: #495057;
        }
        .card p {
            font-size: 22px;
            font-weight: bold;
            margin: 0;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="product_manage.php">View Products</a>
    <a href="manage_orders.php">Manage Orders</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="users_cart_items.php">Users Cart Items</a>
    <a href="sales_reports.php">Sales Report</a>
    <a href="admin_login.php">Logout</a>
</div>

<div class="main-content">
    <h1>Dashboard Overview</h1>

    <?php
    // Fetch total products
    $result_products = $conn->query("SELECT COUNT(*) AS `total_products` FROM `products`");
    $total_products = $result_products->fetch_assoc()['total_products'];

    // Fetch total orders
    $result_orders = $conn->query("SELECT COUNT(*) AS `total_orders` FROM `orders`");
    $total_orders = $result_orders->fetch_assoc()['total_orders'];

    // Fetch total sales amount
    $result_sales = $conn->query("SELECT SUM(total_amount) AS `total_sales` FROM `orders`");
    $total_sales = $result_sales->fetch_assoc()['total_sales'] ?? 0.00;

    // Fetch pending orders
    $result_pending = $conn->query("SELECT COUNT(*) AS `pending_orders` FROM `orders` WHERE `status` = 'Pending'");
    $pending_orders = $result_pending->fetch_assoc()['pending_orders'];
    ?>

    <div class="dashboard-box">
        <div class="card">
            <h2>Total Products</h2>
            <p><?= htmlspecialchars($total_products) ?></p>
        </div>
        <div class="card">
            <h2>Total Orders</h2>
            <p><?= htmlspecialchars($total_orders) ?></p>
        </div>
        <div class="card">
            <h2>Total Revenue</h2>
            <p>$<?= number_format($total_sales, 2) ?></p>
        </div>
        <div class="card">
            <h2>Pending Orders</h2>
            <p><?= htmlspecialchars($pending_orders) ?></p>
        </div>
    </div>
</div>

</body>
</html>