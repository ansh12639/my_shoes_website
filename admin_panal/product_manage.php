<?php
session_start();
include('C:\xampp\htdocs\shoes_website\db_connection.php');

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

// Handle product deletion
if (isset($_GET['delete'])) {
    $id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $conn->prepare("DELETE FROM `products` WHERE `product_id` = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: product_manage.php");
    exit;
}

// Fetch all products
$product_result = $conn->query("SELECT * FROM `products`");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Management</title>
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
            margin-right: 10px;
            color: #007bff;
            text-decoration: none;
        }
        .actions a:hover {
            text-decoration: underline;
        }
        img.product-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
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

<h1>Product Management</h1>

<h2>Existing Products</h2>
<table>
    <thead>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Info</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($product = $product_result->fetch_assoc()) { ?>
            <tr>
                <td><img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="Image" class="product-thumb"></td>
                <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                <td>$<?php echo number_format($product['product_price'], 2); ?></td>
                <td><?php echo htmlspecialchars($product['product_info']); ?></td>
                <td><?php echo htmlspecialchars($product['product_category']); ?></td>
                <td><?php echo $product['product_quantity']; ?></td>
                <td><?php echo htmlspecialchars($product['product_description']); ?></td>
                <td class="actions">
                    <a href="edit_product.php?id=<?php echo $product['product_id']; ?>">Edit</a> |
                    <a href="?delete=<?php echo $product['product_id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>