
<?php
include('C:\xampp\htdocs\shoes_website\db_connection.php');

// Handle product addition
if (isset($_POST['add_product'])) {
    $name = $_POST['product_name'];
    $price = $_POST['product_price'];
    $description = $_POST['product_description'];
    $info = $_POST['product_info'];
    $category = $_POST['product_category'];
    $quantity = $_POST['product_quantity'];
    $image = $_POST['image_path'];

    $conn->query("INSERT INTO `products` 
        (`product_name`, `product_price`, `product_description`, `product_info`, `product_category`, `product_quantity`, `image_path`) 
        VALUES 
        ('$name', '$price', '$description', '$info', '$category', '$quantity', '$image')");
}

// Handle product deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM `products` WHERE `product_id` = $id");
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
        .form-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .form-container input, .form-container textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .form-container button {
            padding: 10px 20px;
            background-color: #007bff;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }
        .form-container button:hover {
            background-color: #0056b3;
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
    </style>
</head>
<body>

<h1>Product Management</h1>

<div class="form-container">
    <h2>Add New Product</h2>
    <form method="post">
        <input type="text" name="product_name" placeholder="Product Name" required>
        <input type="text" name="product_price" placeholder="Price (e.g., 99.99)" required>
        <textarea name="product_description" placeholder="Description" required></textarea>
        <textarea name="product_info" placeholder="Additional Info"></textarea>
        <input type="text" name="product_category" placeholder="Category" required>
        <input type="number" name="product_quantity" placeholder="Quantity" required>
        <input type="text" name="image_path" placeholder="Image Path (e.g., images/product1.jpg)" required>
        <button type="submit" name="add_product">Add Product</button>
    </form>
</div>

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
                <td><img src="<?= htmlspecialchars($product['image_path']) ?>" alt="Image" class="product-thumb"></td>
                <td><?= htmlspecialchars($product['product_name']) ?></td>
                <td>$<?= number_format($product['product_price'], 2) ?></td>
                <td><?= htmlspecialchars($product['product_info']) ?></td>
                <td><?= htmlspecialchars($product['product_category']) ?></td>
                <td><?= $product['product_quantity'] ?></td>
                <td><?= htmlspecialchars($product['product_description']) ?></td>
                <td class="actions">
                    <a href="edit_product.php?id=<?= $product['product_id'] ?>">Edit</a> |
                    <a href="?delete=<?= $product['product_id'] ?>" onclick="return confirm('Delete this product?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>
