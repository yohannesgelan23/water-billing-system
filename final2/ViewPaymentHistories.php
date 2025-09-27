<?php
session_start();
if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== true){
    header('Location: admin_login.php');
    exit;
}

// TODO: Fetch payment history records from DB here. Sample static data below:
$payments = [
    ['id' => 1, 'customer' => 'John Doe', 'amount' => 120.50, 'date' => '2025-09-10'],
    ['id' => 2, 'customer' => 'Jane Smith', 'amount' => 85.00, 'date' => '2025-09-12'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>Payment Histories</title>
<style>
body {
    background-color: #e0f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #004d40;
    padding: 20px;
}
.container {
    background-color: white;
    max-width: 700px;
    margin: auto;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}
h2 {
    text-align: center;
    color: #00796b;
    margin-bottom: 1.5rem;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 1rem;
}
th, td {
    padding: 0.75rem;
    border: 1px solid #00796b;
    text-align: left;
}
th {
    background-color: #004d40;
    color: white;
}
a {
    display: block;
    text-align: center;
    color: #004d40;
    text-decoration: none;
    margin-top: 10px;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
    <h2>Payment Histories</h2>
    <table>
        <thead>
            <tr>
                <th>Payment ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($payments as $payment): ?>
            <tr>
                <td><?= htmlspecialchars($payment['id']) ?></td>
                <td><?= htmlspecialchars($payment['customer']) ?></td>
                <td><?= number_format($payment['amount'],2) ?></td>
                <td><?= htmlspecialchars($payment['date']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="report_generation.php">Back to Reports</a>
</div>
</body>
</html>
