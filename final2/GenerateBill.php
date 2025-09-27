<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: admin_login.php');
    exit;
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer = $_POST['customer'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $due_date = $_POST['due_date'] ?? '';

    // TODO: Insert bill into database with validation and sanitization
    $message = "Bill generated successfully for customer '$customer'.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Generate Bill</title>
<style>
/* Same style as previous */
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
}
h2 {
    text-align: center;
    color: #00796b;
    margin-bottom: 1.5rem;
}
label {
    font-weight: 600;
    display: block;
    margin-bottom: 0.5rem;
}
input[type="text"],
input[type="number"],
input[type="date"] {
    width: 100%;
    padding: 0.6rem;
    border: 1px solid #00796b;
    border-radius: 6px;
    font-size: 1rem;
    margin-bottom: 1.3rem;
}
button {
    background-color: #004d40;
    color: white;
    padding: 0.8rem 1.3rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 1.1rem;
    width: 100%;
}
button:hover {
    background-color: #00796b;
}
a {
    display: block;
    margin-top: 15px;
    color: #004d40;
    text-decoration: none;
    text-align: center;
}
a:hover {
    text-decoration: underline;
}
.message {
    color: green;
    text-align: center;
    margin-bottom: 1rem;
}
</style>
</head>
<body>
<div class="container">
    <h2>Generate Bill</h2>
    <?php if($message): ?>
    <p class="message"><?=htmlspecialchars($message)?></p>
    <?php endif; ?>
    <form method="post" action="">
        <label for="customer">Customer Name</label>
        <input type="text" id="customer" name="customer" required />
        
        <label for="amount">Amount</label>
        <input type="number" id="amount" name="amount" min="0" step="0.01" required />
        
        <label for="due_date">Due Date</label>
        <input type="date" id="due_date" name="due_date" required />
        
        <button type="submit">Generate Bill</button>
    </form>
    <a href="ManageBills.php">Back to Manage Bills</a>
</div>
</body>
</html>
