<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: admin_login.php');
    exit;
}

// TODO: Fetch bills from database - example array for demonstration
$bills = [
    ['id'=>1, 'customer'=>'John Doe', 'amount'=>120.50, 'due_date'=>'2025-10-01', 'status'=>'Unpaid'],
    ['id'=>2, 'customer'=>'Jane Smith', 'amount'=>85.00, 'due_date'=>'2025-10-15', 'status'=>'Paid'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>View All Bills</title>
<style>
body {
    background-color: #e0f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #004d40;
    padding: 20px;
}
.container {
    background-color: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    max-width: 700px;
    margin: 0 auto;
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
.status-paid {
    color: green;
    font-weight: bold;
}
.status-unpaid {
    color: red;
    font-weight: bold;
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
    <h2>All Bills</h2>
    <table>
        <thead>
            <tr>
                <th>Bill ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Due Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($bills as $bill): ?>
            <tr>
                <td><?=htmlspecialchars($bill['id'])?></td>
                <td><?=htmlspecialchars($bill['customer'])?></td>
                <td><?=number_format($bill['amount'], 2)?></td>
                <td><?=htmlspecialchars($bill['due_date'])?></td>
                <td class="<?= $bill['status']=='Paid' ? 'status-paid' : 'status-unpaid' ?>"><?=htmlspecialchars($bill['status'])?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="manage_bill.php">Back to Manage Bills</a>
</div>
</body>
</html>
