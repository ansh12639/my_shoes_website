<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
$username = $_SESSION['username'];
$payment_confirmation = $_SESSION['payment_confirmation'] ?? null;

// Clear payment confirmation from session
unset($_SESSION['payment_confirmation']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Order Success</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <style>
    .success-container {
      text-align: center;
      padding: 100px 20px;
      max-width: 600px;
      margin: 50px auto;
      background-color: white;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .btn {
      display: inline-block;
      background: #ff523b;
      color: white;
      padding: 8px 30px;
      margin-top: 20px;
      border-radius: 30px;
      text-decoration: none;
    }
    .btn:hover {
      background: #563434;
    }
  </style>
</head>
<body>
  <div class="success-container">
    <h2>Thank you, <?= htmlspecialchars($username) ?>!</h2>
    <p>Your order has been placed successfully.</p>
    <?php if ($payment_confirmation): ?>
      <p>Payment of <strong>₹<?= number_format($payment_confirmation['amount'], 2) ?></strong> completed successfully.</p>
      <p>Card ending in <strong><?= htmlspecialchars($payment_confirmation['card_last4']) ?></strong> at <?= htmlspecialchars($payment_confirmation['timestamp']) ?>.</p>
    <?php endif; ?>
    <a href="index.php" class="btn">Continue Shopping</a>
  </div>

  <div class="footer">
    <div class="container">
      <p class="copyright">Copyright 2021 - Apurba Kr. Pramanik</p>
    </div>
  </div>
</body>
</html>