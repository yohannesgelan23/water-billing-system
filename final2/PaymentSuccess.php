<?php
session_start();
if (!isset($_SESSION['customer_login']) || $_SESSION['customer_login'] !== true) {
    header('Location: customer_login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Payment Success</title>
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
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    max-width: 400px;
    width: 100%;
    text-align: center;
}
h2 {
    color: #00796b;
    margin-bottom: 1rem;
}
.success-icon {
    font-size: 60px;
    color: #00796b;
    margin-bottom: 1rem;
}
p {
    font-size: 1.1rem;
    margin-bottom: 2rem;
}
a {
    display: inline-block;
    padding: 12px 20px;
    color: white;
    background-color: #004d40;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1.1rem;
    text-decoration: none;
    transition: background-color 0.3s ease;
}
a:hover {
    background-color: #00796b;
}
</style>
</head>
<body>
<div class="container">
    <div class="success-icon">&#10004;</div>
    <h2>Payment Successful</h2>
    <p>Thank you for your payment. Your transaction has been completed successfully.</p>
    <a href="Customer_dashboard.php">Return to Dashboard</a>
</div>
</body>
</html>
