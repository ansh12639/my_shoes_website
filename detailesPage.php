<?php
session_start();
$loggedIn = isset($_SESSION['username']);
$username = $loggedIn ? $_SESSION['username'] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Product Details</title>
  <link rel="stylesheet" href="detailesPage.css" />
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />
</head>

<body>
  <div class="header">
    <div class="container">
      <div class="navbar">
        <div class="logo">
          <a href="index.php"><img src="images/logo.png" width="125px" /></a>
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
            <?php if ($loggedIn): ?>
              <li><a href="dashboard.php"><i class="fa fa-user"></i> <?= htmlspecialchars($username) ?></a></li>
            <?php else: ?>
              <li><a href="login.html"><i class="fa fa-user"></i> Login</a></li>
            <?php endif; ?>
          </ul>
        </nav>
        <a href="cart_onclick.php">
          <img src="images/cart.png" width="30px" height="30px" />
          <span class="cartcount" style="color:red;"></span>
        </a>
        <img src="images/menu.png" class="menu-icon" onClick="menutoggle()" />
      </div>
    </div>
  </div>

  <!-- Product Display Area -->
  <div id="loading" style="text-align:center;">Loading...</div>
  <div id="error-message" style="color:red;text-align:center;"></div>
  <div id="product-container" class="cart"></div>

  <!-- Footer -->
  <div class="footer">
    <div class="container">
    <div class="row">
          <div class="footer-col-1">
            <h3>Download Our App</h3>
            <p>Download App for Android and ios mobile phone.</p>
            <div class="app-logo">
              <img src="images/play-store.png" alt="" />
              <img src="images/app-store.png" alt="" />
            </div>
          </div>
          <div class="footer-col-2">
            <img src="images/logo-white.png" />
            <p>
              Our Purpose Is To Sustainably Make the Pleasure and Benefits of
              Sports Accessible to the Many.
            </p>
          </div>
          <div class="footer-col-3">
            <h3>Useful Links</h3>
            <ul>
              <li>Coupons</li>
              <li>Blog Post</li>
              <li>Return Policy</li>
              <li>Join Affiliate</li>
            </ul>
          </div>
          <div class="footer-col-4">
            <h3>Follow us</h3>
            <ul>
              <li>Facebook</li>
              <li>Twitter</li>
              <li>Instagram</li>
              <li>Youtube</li>
            </ul>
          </div>
        </div>
      <hr />
      <p class="copyright">Copyright 2021 - Apurba Kr. Pramanik</p>
    </div>
  </div>

  <script src="detailsPage.js"></script>
</body>
</html>
