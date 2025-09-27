<?php
session_start();
if (!isset($_SESSION['customer login']) || $_SESSION['customer login'] !== true) {
    header('Location: customer_login.php');
    exit;
}

include 'connect.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bill_id = intval($_POST['bill_id']);
    $amount_paid = floatval($_POST['amount_paid']);
    
    // Fetch bill and balance
    $billResult = $conn->query("SELECT amount, balance, customer_id FROM bills WHERE bill_id = $bill_id");
    if ($billResult->num_rows === 0) {
        $message = "Bill not found.";
    } else {
        $bill = $billResult->fetch_assoc();
        if ($bill['customer_id'] != $_SESSION['customer_id']) {
            $message = "Unauthorized payment attempt.";
        } else if ($amount_paid <= 0) {
            $message = "Invalid payment amount.";
        } else {
            $new_balance = max(0, $bill['balance'] - $amount_paid);
            $status = ($new_balance == 0) ? 'Paid' : (($new_balance < $bill['amount']) ? 'Partially Paid' : 'Pending');
            $payment_date = date('Y-m-d');

            // Insert payment record
            $conn->query("INSERT INTO bill_payments (bill_id, payment_date, amount_paid, payment_method) 
                          VALUES ($bill_id, '$payment_date', $amount_paid, 'Online')");

            // Update bill balance and status
            $conn->query("UPDATE bills SET balance=$new_balance, status='$status' WHERE bill_id=$bill_id");

            $_SESSION['payment_success'] = [
                'bill_id' => $bill_id,
                'amount_paid' => $amount_paid,
                'balance' => $new_balance,
                'payment_date' => $payment_date
            ];
            header('Location: PaymentReceipt.php');
            exit;
        }
    }
}

// Fetch the logged-in customer's unpaid bills
$billsResult = $conn->query("SELECT bill_id, usage, amount, balance, bill_date, status 
                             FROM bills WHERE customer_id = ".$_SESSION['customer_id']." 
                             AND balance > 0 ORDER BY bill_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Make Payment</title>
<style>
/* Same style as other pages */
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
}
h2 {
    text-align: center;
    color: #00796b;
    margin-bottom: 1.5rem;
}
label, select, input {
    width: 100%;
    margin-bottom: 1.3rem;
    font-size: 1rem;
}
select, input[type="number"] {
    padding: 0.6rem;
    border: 1px solid #00796b;
    border-radius: 6px;
}
button {
    width: 100%;
    background-color: #004d40;
    color: white;
    padding: 0.8rem;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    font-size: 1.1rem;
    cursor: pointer;
}
button:hover {
    background-color: #00796b;
}
.message {
    color: red;
    font-weight: 600;
    text-align: center;
    margin-bottom: 1rem;
}
a {
    display: block;
    color: #004d40;
    text-align: center;
    margin-top: 20px;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
    <h2>Make Payment</h2>
    <?php if($message): ?>
        <p class="message"><?=htmlspecialchars($message)?></p>
    <?php endif; ?>

    <?php if($billsResult->num_rows === 0): ?>
        <p>No unpaid bills found.</p>
    <?php else: ?>
    <form method="post" action="">
        <label for="bill_id">Select Bill</label>
        <select name="bill_id" id="bill_id" required>
            <option value="" disabled selected>Select a bill</option>
            <?php while($bill = $billsResult->fetch_assoc()): ?>
                <option value="<?=htmlspecialchars($bill['bill_id'])?>">
                    Bill #<?=htmlspecialchars($bill['bill_id'])?> - Date: <?=htmlspecialchars($bill['bill_date'])?> - Balance: <?=number_format($bill['balance'], 2)?> Birr (Status: <?=htmlspecialchars($bill['status'])?>)
                </option>
            <?php endwhile; ?>
        </select>

        <label for="amount_paid">Payment Amount (Birr)</label>
        <input type="number" name="amount_paid" id="amount_paid" step="0.01" min="0.01" required />

        <button type="submit">Pay Now</button>
    </form>
    <?php endif; ?>

    <a href="customer_dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
