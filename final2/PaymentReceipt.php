<?php
session_start();
if (!isset($_SESSION['customer login']) || $_SESSION['customer login'] !== true) {
    header('Location: customer_login.php');
    exit;
}

$payment = $_SESSION['payment_success'] ?? null;
if (!$payment) {
    header('Location: customer_dashboard.php');
    exit;
}
unset($_SESSION['payment_success']);

include 'connect.php';

// Fetch related bill info
$bill_id = intval($payment['bill_id']);
$billRes = $conn->query("SELECT bill_id, usage, amount, balance, bill_date, status FROM bills WHERE bill_id = $bill_id");
$bill = $billRes->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Payment Receipt</title>
<style>
/* Same style for receipts */
body {
    background-color: #e0f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #004d40;
    display: flex;
    justify-content: center;
    padding: 20px;
}
.container {
    background: white;
    padding: 2rem;
    max-width: 500px;
    width: 100%;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    text-align: center;
}
h2 {
    color: #00796b;
    margin-bottom: 1rem;
}
p {
    margin: 0.5rem 0;
}
a {
    color: #004d40;
    text-decoration: none;
    display: inline-block;
    margin-top: 20px;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
    <h2>Payment Receipt</h2>
    <p><strong>Bill ID:</strong> <?=htmlspecialchars($bill['bill_id'])?></p>
    <p><strong>Bill Date:</strong> <?=htmlspecialchars($bill['bill_date'])?></p>
    <p><strong>Usage:</strong> <?=htmlspecialchars($bill['usage'])?> m³</p>
    <p><strong>Amount Paid:</strong> <?=number_format($payment['amount_paid'], 2)?> Birr</p>
    <p><strong>Remaining Balance:</strong> <?=number_format($bill['balance'], 2)?> Birr</p>
    <p><strong>Payment Date:</strong> <?=htmlspecialchars($payment['payment_date'])?></p>
    <p><strong>Status:</strong> <?=htmlspecialchars($bill['status'])?></p>

    <a href="customer_dashboard.php">Return to Dashboard</a>
</div>
</body>
</html>
