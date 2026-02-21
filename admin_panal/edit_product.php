<?php
session_start();
include('C:\xampp\htdocs\shoes_website\db_connection.php');

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

// Get product data
$product = null;
if (isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM `products` WHERE `product_id` = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            die("Product not found.");
        }
        $product = $result->fetch_assoc();
        $stmt->close();
    } else {
        die("Invalid product ID.");
    }
} else {
    die("No product ID provided.");
}

// Update product
if (isset($_POST['update_product'])) {
    $name = filter_input(INPUT_POST, 'product_name', FILTER_SANITIZE_STRING);
    $price = filter_input(INPUT_POST, 'product_price', FILTER_VALIDATE_FLOAT);
    $description = filter_input(INPUT_POST, 'product_description', FILTER_SANITIZE_STRING);
    $info = filter_input(INPUT_POST, 'product_info', FILTER_SANITIZE_STRING);
    $category = filter_input(INPUT_POST, 'product_category', FILTER_SANITIZE_STRING);
    $quantity = filter_input(INPUT_POST, 'product_quantity', FILTER_VALIDATE_INT);
    $image = filter_input(INPUT_POST, 'image_path', FILTER_SANITIZE_STRING);

    // Validation checks
    if (!$name || !$price || !$description || !$category || !$quantity || !$image) {
        $error_message = "All required fields must be filled correctly.";
    } elseif ($price <= 0) {
        $error_message = "Price must be a positive number.";
    } elseif ($quantity < 0) {
        $error_message = "Quantity cannot be negative.";
    } else {
        $stmt = $conn->prepare("UPDATE `products` SET 
            `product_name` = ?, `product_price` = ?, `product_description` = ?, 
            `product_info` = ?, `product_category` = ?, `product_quantity` = ?, 
            `image_path` = ? WHERE `product_id` = ?");
        $stmt->bind_param("sdsssisi", $name, $price, $description, $info, $category, $quantity, $image, $id);

        if ($stmt->execute()) {
            header("Location: product_manage.php");
            exit;
        } else {
            $error_message = "Failed to update product. Please try again.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f8f9fa;
        }
        .form-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            width: 600px;
            margin: 0 auto;
        }
        .form-container h2 {
            font-size: 24px;
            margin-bottom: 20px;
        }
        .form-container label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        .form-container input, 
        .form-container textarea {
            width: 100%;
            margin: 8px 0;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .form-container textarea {
            resize: vertical;
            min-height: 80px;
        }
        .form-container input[type="number"] {
            -moz-appearance: textfield;
            appearance: textfield;
        }
        .form-container input::-webkit-outer-spin-button,
        .form-container input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .form-container button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .form-container button:hover {
            background-color: #218838;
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
        .error {
            color: #721c24;
            background-color: #f8d7da;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

<a href="product_manage.php" class="back-link">← Back to Product Management</a>

<div class="form-container">
    <h2>Edit Product</h2>
    <?php if (isset($error_message)) { ?>
        <div class="error"><?= htmlspecialchars($error_message) ?></div>
    <?php } ?>
    <form method="post">
        <label for="product_name">Product Name</label>
        <input type="text" id="product_name" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required>

        <label for="product_price">Price (e.g., 99.99)</label>
        <input type="number" id="product_price" name="product_price" step="0.01" value="<?= htmlspecialchars($product['product_price']) ?>" required>

        <label for="product_description">Description</label>
        <textarea id="product_description" name="product_description" required><?= htmlspecialchars($product['product_description']) ?></textarea>

        <label for="product_info">Additional Info</label>
        <textarea id="product_info" name="product_info"><?= htmlspecialchars($product['product_info']) ?></textarea>

        <label for="product_category">Category</label>
        <input type="text" id="product_category" name="product_category" value="<?= htmlspecialchars($product['product_category']) ?>" required>

        <label for="product_quantity">Quantity</label>
        <input type="number" id="product_quantity" name="product_quantity" value="<?= htmlspecialchars($product['product_quantity']) ?>" required>

        <label for="image_path">Image Path (e.g., images/product1.jpg)</label>
        <input type="text" id="image_path" name="image_path" value="<?= htmlspecialchars($product['image_path']) ?>" required>

        <button type="submit" name="update_product">Update Product</button>
    </form>
</div>

</body>
</html>