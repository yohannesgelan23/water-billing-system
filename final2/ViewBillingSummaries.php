<?php
session_start();
if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== true){
    header('Location: admin_login.php');
    exit;
}

// TODO: Implement your reports/fetching real aggregate data from DB here
$summary = [
    'total_bills' => 45,
    'total_amount' => 12345.67,
    'paid_amount' => 10000.00,
    'unpaid_amount' => 2345.67,
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>Billing Summaries</title>
<style>
body {
    background-color: #e0f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #004d40;
    display: flex;
    justify-content: center;
    padding: 20px;
}
.container {
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    max-width: 400px;
    padding: 2rem;
    width: 100%;
    text-align: center;
}
h2 {
    color: #00796b;
    margin-bottom: 1.5rem;
}
.summary-item {
    margin: 1rem 0;
    font-size: 1.2rem;
}
a {
    display: block;
    margin-top: 20px;
    color: #004d40;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
    <h2>Billing Summaries</h2>
    <div class="summary-item">Total Bills: <?= $summary['total_bills'] ?></div>
    <div class="summary-item">Total Amount: <?= number_format($summary['total_amount'], 2) ?></div>
    <div class="summary-item">Amount Paid: <?= number_format($summary['paid_amount'], 2) ?></div>
    <div class="summary-item">Amount Unpaid: <?= number_format($summary['unpaid_amount'], 2) ?></div>
    <a href="report generation.php">Back to Reports</a>
</div>
</body>
</html>
