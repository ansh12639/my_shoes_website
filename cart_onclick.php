<?php
session_start();
include "db_connection.php";

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch cart items
$query = "SELECT c.cart_id, p.product_name, p.product_price, c.quantity 
          FROM cart c
          JOIN products p ON c.product_id = p.product_id
          WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Fetch cart item count
$count_query = "SELECT SUM(quantity) as total_items FROM cart WHERE user_id = ?";
$count_stmt = $conn->prepare($count_query);
$count_stmt->bind_param("i", $user_id);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$cart_count = $count_result->fetch_assoc()['total_items'] ?? 0;
$count_stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Your Cart</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="cart_onclick.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css"/>
  <style>
    .btn {
      display: inline-block;
      background: #ff523b;
      color: white;
      padding: 8px 30px;
      margin: 30px 0;
      border-radius: 30px;
      text-decoration: none;
    }
    .btn:hover {
      background: #563434;
    }
  </style>
</head>
<body>
<!-- Header Section -->
<div class="header">
  <div class="container">
    <div class="navbar">
      <div class="logo">
        <a href="index.php"><img src="images/logo.png" width="125px" alt="Logo" /></a>
      </div>
      <div class="search-bar">
        <input type="text" placeholder="Search..." />
        <button type="submit"><i class="fa fa-search"></i></button>
      </div>
      <nav>
        <ul id="MenuItems">
          <li><a href="index.php">Home</a></li>
          <li><a href="products.html">Products</a></li>
          <li><a href="">About</a></li>
          <li><a href="">Contact</a></li>
          <?php if (isset($_SESSION['username'])): ?>
            <li><a href="dashboard.php"><i class="fa fa-user"></i> <?= htmlspecialchars($_SESSION['username']) ?></a></li>
          <?php else: ?>
            <li><a href="login.html"><i class="fa fa-user"></i> Login</a></li>
          <?php endif; ?>
        </ul>
      </nav>
      <a href="cart_onclick.php">
        <img src="images/cart.png" width="30px" height="30px" />
        <span class="cartcount" style="color:red;"><?= $cart_count ?></span>
      </a>
      <img src="images/menu.png" class="menu-icon" onclick="menutoggle()" />
    </div>
  </div>
</div>

<!-- Cart Section -->
<div class="container">
  <h2 class="section-title">Your Cart</h2>

  <?php if ($result->num_rows > 0): ?>
    <table class="cart-table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Price (₹)</th>
          <th>Quantity</th>
          <th>Total</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $grand_total = 0;
        while ($row = $result->fetch_assoc()) {
            $total = $row['product_price'] * $row['quantity'];
            $grand_total += $total;
            ?>
            <tr>
              <td><?= htmlspecialchars($row['product_name']) ?></td>
              <td>₹<?= number_format($row['product_price'], 2) ?></td>
              <td><?= $row['quantity'] ?></td>
              <td>₹<?= number_format($total, 2) ?></td>
              <td>
                <form action='remove_from_cart.php' method='post'>
                  <input type='hidden' name='cart_id' value='<?= $row['cart_id'] ?>'>
                  <button type='submit' class='remove-btn'>Remove</button>
                </form>
              </td>
            </tr>
            <?php
        }
        ?>
        <tr>
          <td colspan="3"><strong>Grand Total</strong></td>
          <td colspan="2"><strong>₹<?= number_format($grand_total, 2) ?></strong></td>
        </tr>
      </tbody>
    </table>
    <div style="margin-top: 20px; text-align: right;">
      <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
    </div>
  <?php else: ?>
    <p style="text-align:center; margin-top: 50px;">Your cart is empty.</p>
    <p style="text-align:center;"><a href="products.html" class="btn">Shop Now</a></p>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

<script src="detailsPage.js"></script>
</body>
</html>