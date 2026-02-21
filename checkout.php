<?php
session_start();
include "db_connection.php";

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$loggedIn = true;
$username = $_SESSION['username'];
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

$grand_total = 0;
$items = [];
while ($row = $result->fetch_assoc()) {
    $row_total = $row['product_price'] * $row['quantity'];
    $grand_total += $row_total;
    $items[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Checkout</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />
</head>
<body>
<!-- Header/Navbar -->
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
          <li><a href="#">About</a></li>
          <li><a href="#">Contact</a></li>
          <li><a href="dashboard.php"><i class="fa fa-user"></i> <?= htmlspecialchars($username) ?></a></li>
        </ul>
      </nav>
      <a href="cart_onclick.php"><img src="images/cart.png" width="30px" height="30px" alt="Cart" /></a>
      <img src="images/menu.png" class="menu-icon" onclick="menutoggle()" />
    </div>
  </div>
</div>

<!-- Checkout Table -->
<div class="small-container cart-page">
  <h2 style="text-align:center;">Checkout</h2>
  <?php if (!empty($items)): ?>
    <table>
      <tr>
        <th>Product</th>
        <th>Quantity</th>
        <th>Price (₹)</th>
        <th>Total</th>
      </tr>
      <?php foreach ($items as $item): 
          $total = $item['product_price'] * $item['quantity'];
      ?>
      <tr>
        <td><?= htmlspecialchars($item['product_name']) ?></td>
        <td><?= $item['quantity'] ?></td>
        <td>₹<?= number_format($item['product_price'], 2) ?></td>
        <td>₹<?= number_format($total, 2) ?></td>
      </tr>
      <?php endforeach; ?>
      <tr>
        <td colspan="3" style="text-align:right;"><strong>Grand Total:</strong></td>
        <td><strong>₹<?= number_format($grand_total, 2) ?></strong></td>
      </tr>
    </table>
    <form id="paymentForm" method="post" action="payment.php" style="text-align:center; margin-top: 20px;">
      <input type="hidden" name="user_id" value="<?= $user_id ?>">
      <input type="hidden" name="grand_total" value="<?= $grand_total ?>">
      <button type="submit" class="btn">Proceed to Payment</button>
    </form>
  <?php else: ?>
    <p style="text-align:center; margin-top: 50px;">Your cart is empty.</p>
    <p style="text-align:center;"><a href="products.html" class="btn">Shop Now</a></p>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

<script>
    function menutoggle() {
        var MenuItems = document.getElementById("MenuItems");
        MenuItems.style.maxHeight = MenuItems.style.maxHeight === "0px" ? "200px" : "0px";
    }
</script>
</body>
</html>