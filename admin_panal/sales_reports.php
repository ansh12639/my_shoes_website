<?php
session_start();
include('C:\xampp\htdocs\shoes_website\db_connection.php');

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

// Fetch sales data
$total_sales = null;
if (isset($_POST['report_date_range'])) {
    $start_date = filter_input(INPUT_POST, 'start_date', FILTER_SANITIZE_STRING);
    $end_date = filter_input(INPUT_POST, 'end_date', FILTER_SANITIZE_STRING);

    if ($start_date && $end_date) {
        $stmt = $conn->prepare("SELECT SUM(`total_amount`) AS `total_sales` FROM `orders` WHERE `order_date` BETWEEN ? AND ?");
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $result = $stmt->get_result();
        $total_sales = $result->fetch_assoc()['total_sales'] ?? 0.00;
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales Reports</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f8f9fa;
        }
        h1 {
            margin-bottom: 20px;
        }
        .report-form {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            width: 400px;
        }
        .report-form h2 {
            font-size: 18px;
            margin-bottom: 15px;
        }
        .report-form input[type="date"] {
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 100%;
            box-sizing: border-box;
        }
        .report-form button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }
        .report-form button:hover {
            background-color: #0056b3;
        }
        .result {
            background-color: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            width: 400px;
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

<h1>Sales Reports</h1>

<div class="report-form">
    <h2>Select Date Range</h2>
    <form method="post">
        <input type="date" name="start_date" required>
        <input type="date" name="end_date" required>
        <button type="submit" name="report_date_range">Generate Report</button>
    </form>
</div>

<?php if (isset($total_sales)) { ?>
    <div class="result">
        <h3>Total Sales: $<?= number_format($total_sales, 2) ?></h3>
    </div>
<?php } ?>

</body>
</html>