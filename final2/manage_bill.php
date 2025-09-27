<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Bills</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Manage Bills</h1>
    <ul>
        <li><a href="generate_bill.php">Generate Bill</a></li>
        <li><a href="view_bills.php">View All Bills</a></li>
        <li><a href="admin.php">Admin Dashboard</a></li>
    </ul>
</body>
</html>