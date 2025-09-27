<?php
session_start();
if (!isset($_SESSION['customer login']) || $_SESSION['customer login'] !== true) {
    header('Location: customerlogin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Customer Dashboard</title>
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
    margin-bottom: 1.5rem;
}
a {
    display: block;
    margin: 12px 0;
    padding: 12px 20px;
    text-decoration: none;
    color: white;
    background-color: #004d40;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1.1rem;
    transition: background-color 0.3s ease;
}
a:hover {
    background-color: #00796b;
}
</style>
</head>
<body>
<div class="container">
    <h2>Customer Dashboard</h2>
    <a href="ViewAllBills.php">View Bills</a>
    <a href="MakePayment.php">Make Payment</a>
    <a href="UpdateProfile.php">Update Profile</a>
    <a href="customer_logout.php">Log Out</a>
</div>
</body>
</html>
