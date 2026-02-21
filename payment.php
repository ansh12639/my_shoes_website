<?php

define('UPI_ID', 'your-upi-id@bank'); // Placeholder UPI ID
define('PAYEE_NAME', 'Your Payee Name'); // Placeholder Payee Name

session_start();
include "db_connection.php";
// include "config.php"; // Removed since config.php does not exist

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Define $grand_total
$grand_total = isset($_POST['grand_total']) ? floatval($_POST['grand_total']) : 0;
$user_id = $_SESSION['user_id'];

if ($grand_total <= 0) {
    header("Location: cart_onclick.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .payment-container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 50px auto;
            text-align: center;
        }
        .payment-header {
            font-size: 24px;
            margin-bottom: 20px;
        }
        .amount-label {
            font-size: 18px;
            margin-bottom: 20px;
        }
        .amount {
            font-size: 22px;
            font-weight: 600;
            color: #4CAF50;
        }
        .qr-code {
            margin: 20px 0;
        }
        .qr-code img {
            width: 200px;
            height: 200px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .instructions {
            font-size: 16px;
            color: #555;
            margin-bottom: 20px;
        }
        .btn-submit {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-submit:hover {
            background-color: #45a049;
        }
        .error-message {
            color: #d32f2f;
            font-size: 16px;
            margin-top: 20px;
        }
        .loading-message {
            color: #555;
            font-size: 16px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="payment-header">
            <h2>Complete Your Payment</h2>
        </div>
        <div class="amount-label">
            Amount to Pay: <span class="amount">₹<?= number_format($grand_total, 2) ?></span>
        </div>
        <div class="qr-code">
            <img id="qr-code-img" alt="UPI Payment QR Code" style="display: none;" />
            <p id="loading-message" class="loading-message">Loading payment details...</p>
        </div>
        <div class="instructions">
            <p>Please scan the QR code above using your preferred payment app (e.g., Google Pay, PhonePe, Paytm) to complete the payment.</p>
        </div>
    <div id="error-message" class="error-message" style="display: none;"></div>
    <form action="process_payment.php" method="post" onsubmit="return confirm('Have you completed the payment via UPI?');">
        <input type="hidden" name="grand_total" value="<?= $grand_total ?>">
        <input type="hidden" name="user_id" value="<?= $user_id ?>">
        <input type="hidden" name="payment_method" value="UPI">
        <input type="submit" class="btn-submit" value="Confirm Payment" disabled>
    </form>
</div>

<script>
    // Display error message from URL query parameter if present
    function getQueryParam(param) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(param);
    }

    const errorMessage = getQueryParam('error');
    if (errorMessage) {
        const errorDiv = document.getElementById('error-message');
        errorDiv.innerText = decodeURIComponent(errorMessage);
        errorDiv.style.display = 'block';
    }
</script>

    <?php include 'footer.php'; ?>

    <script>
        // Pass PHP variables to JavaScript
        const grandTotal = <?= json_encode($grand_total) ?>;
        const userId = <?= json_encode($user_id) ?>;

        // Function to encode UPI deep link for QR code
        function generateUPIDeepLink(amount, orderId) {
            const upiId = <?= json_encode(UPI_ID) ?>;
            const payeeName = <?= json_encode(defined('PAYEE_NAME') ? PAYEE_NAME : 'Default Payee Name') ?>;
            const currency = "INR";
            const transactionNote = `Order-${orderId || 'Checkout'}`;
            
            return `upi://pay?pa=${encodeURIComponent(upiId)}&pn=${encodeURIComponent(payeeName)}&am=${amount}&cu=${currency}&tn=${encodeURIComponent(transactionNote)}`;
        }

        // Function to generate QRickit API URL
        function generateQRCodeURL(data) {
            const baseUrl = "https://qrickit.com/api/qr.php";
            const params = new URLSearchParams({
                d: data,
                qrsize: 250,
                e: "m",
                fgcolor: "000000",
                bgcolor: "FFFFFF"
            });
            return `${baseUrl}?${params.toString()}`;
        }

        // Center the QR code
        const qrCodeContainer = document.querySelector('.qr-code');
        qrCodeContainer.style.display = 'flex';
        qrCodeContainer.style.justifyContent = 'center';
        qrCodeContainer.style.alignItems = 'center';
        qrCodeContainer.style.flexDirection = 'column';

        // Function to show error and redirect
        function showErrorAndRedirect(message) {
            const errorDiv = document.getElementById('error-message');
            errorDiv.innerText = message;
            errorDiv.style.display = 'block';
            setTimeout(() => {
                window.location.href = "cart_onclick.php";
            }, 2000);
        }

        // Generate and display the QR code
        if (grandTotal > 0 && userId) {
            const qrCodeImg = document.getElementById('qr-code-img');
            const loadingMessage = document.getElementById('loading-message');
            const confirmButton = document.querySelector('.btn-submit');

            try {
                // Generate UPI deep link with amount
                const upiLink = generateUPIDeepLink(grandTotal, userId);

                // Set QR code image source
                qrCodeImg.src = generateQRCodeURL(upiLink);
                qrCodeImg.style.display = 'block';

                // Check if QR code loads successfully
                qrCodeImg.onload = () => {
                    loadingMessage.style.display = 'none';
                    confirmButton.disabled = false;
                    confirmButton.style.cursor = 'pointer';
                };
                qrCodeImg.onerror = () => {
                    showErrorAndRedirect('Failed to load QR code. Please try again.');
                };
            } catch (error) {
                console.error('Error generating QR code:', error);
                showErrorAndRedirect('Failed to load payment QR code. Redirecting to cart...');
            }
        } else {
            showErrorAndRedirect('Invalid payment details. Redirecting to cart...');
        }

    </script>
</body>
</html>