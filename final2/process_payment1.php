<?php
session_start();

// Simple simulation without actual gateway integration
$host = 'localhost';
$db   = 'water_billing';
$user = 'root';
$pass = ''; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
  die('DB connection failed: ' . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $billId = intval($_POST['bill_id'] ?? 0);
    $amountPaid = floatval($_POST['amount'] ?? 0.0);
    $paymentMethod = $_POST['payment_method'] ?? '';

    if ($billId <= 0 || $amountPaid <= 0 || empty($paymentMethod)) {
        die('Invalid payment data.');
    }

    // Verify bill exists and is unpaid
    $stmt = $pdo->prepare("SELECT amount_due, status FROM bills WHERE id = ?");
    $stmt->execute([$billId]);
    $bill = $stmt->fetch();

    if (!$bill) {
        die('Bill not found.');
    }
    if ($bill['status'] === 'Paid') {
        die('Bill already paid.');
    }
    if ($amountPaid < $bill['amount_due']) {
        die('Payment amount is less than amount due.');
    }

    // Insert payment record
    $stmtInsert = $pdo->prepare("INSERT INTO payments (id,bill_id, amount_paid, payment_date, payment_method, status) VALUES (?, ?, NOW(), ?, 'Completed')");
    $stmtInsert->execute([$billId, $amountPaid, $paymentMethod]);

    // Update bill status to Paid
    $stmtUpdate = $pdo->prepare("UPDATE bills SET status = 'Paid' WHERE id = ?");
    $stmtUpdate->execute([$billId]);

    // Optionally insert notification about payment confirmation
    $stmtBillInfo = $pdo->prepare("SELECT customer_id FROM bills WHERE id = ?");
    $stmtBillInfo->execute([$billId]);
    $billInfo = $stmtBillInfo->fetch();

    if ($billInfo) {
        $customerId = $billInfo['customer_id'];
        $message = "Your payment for bill #$billId of ETB $amountPaid has been received. Thank you!";
        $stmtNotify = $pdo->prepare("INSERT INTO notifications (customer_id, bill_id, message, status, channel) VALUES (?, ?, ?, 'Pending', 'Email')");
        $stmtNotify->execute([$customerId, $billId, $message]);
    }

    echo "Payment successful. Thank you for your payment! <a href='customer_dashboard.php'>Go to Dashboard</a>";
} else {
    echo "Invalid request method.";
}
