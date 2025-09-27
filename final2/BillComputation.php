<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: admin_login.php');
    exit;
}

include 'connect.php';

// Bill calculation function
function calculateWaterBill($usag, $tariffs, $fine_percent = 0, $discount_amount = 0) {
    if (!is_numeric($usag) || $usag < 0) {
        throw new InvalidArgumentException("Water usage must be a non-negative number.");
    }

    $remaining = $usag;
    $total = 0.0;
    $prev_threshold = 0;

    foreach ($tariffs as $threshold => $price_per_m3) {
        $applicable_volume = 0;

        if ($threshold === INF) {
            $applicable_volume = $remaining;
        } else {
            $step_volume = $threshold - $prev_threshold;
            $applicable_volume = min($remaining, $step_volume);
        }

        $total += $applicable_volume * $price_per_m3;
        $remaining -= $applicable_volume;
        $prev_threshold = $threshold;

        if ($remaining <= 0) {
            break;
        }
    }

    if ($fine_percent > 0) {
        $total += $total * $fine_percent; // Add fine
    }

    $total -= $discount_amount; // Subtract discount

    return max($total, 0); // Ensure not negative
}

// Define tariff structure (birr/m³)
$tariffs = [
    5 => 7.0,     // First 5 m³ at 7 birr/m³
    15 => 11.0,    // 6 to 15 m³ at 11 birr/m³
    INF => 16.0   // Above 15 m³ at 16 birr/m³
];

$bill_amount = null;
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $conn->real_escape_string($_POST['customer_id'] ?? '');
    $usag = floatval($_POST['usag'] ?? 0);
    $fine_percent = floatval($_POST['fine_percent'] ?? 0);
    $discount = floatval($_POST['discount'] ?? 0);

    try {
        $bill_amount = calculateWaterBill($usag, $tariffs, $fine_percent, $discount);
        // Save bill info to DB
        $bill_date = date('Y-m-d');
        $usag = round($usag, 2);
        $bill_amount = round($bill_amount, 2);
        $sql = "INSERT INTO bills (customer_id, usag, bill_date, amount, fine_percent, discount)
                VALUES ('$customer_id', $usag, '$bill_date', $bill_amount, $fine_percent, $discount)";
        if ($conn->query($sql)) {
            $message = "Bill generated and saved successfully.";
        } else {
            $message = "Failed to save bill: " . $conn->error;
        }
    } catch (Exception $e) {
        $message = "Error calculating bill: " . $e->getMessage();
    }
}

// Fetch customers for selection dropdown
$customers_result = $conn->query("SELECT customer_id, username FROM customers ORDER BY username ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>Bill Generation</title>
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
    max-width: 450px;
    width: 100%;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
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

input[type="number"], select {
    width: 100%;
    padding: 0.6rem;
    font-size: 1rem;
    border: 1px solid #00796b;
    border-radius: 6px;
    margin-bottom: 1.3rem;
}

button {
    width: 100%;
    background-color: #004d40;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1.1rem;
    padding: 0.8rem 1.3rem;
    cursor: pointer;
}

button:hover {
    background-color: #00796b;
}

.message {
    text-align: center;
    color: green;
    margin-bottom: 1rem;
}

.result {
    padding: 1rem;
    margin-top: 1rem;
    background: #e0f2f1;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1.2rem;
    text-align: center;
}

a {
    display: block;
    margin-top: 15px;
    text-align: center;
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
    <h2>Generate Water Bill</h2>
    <?php if($message): ?>
        <p class="message"><?=htmlspecialchars($message)?></p>
    <?php endif; ?>
    <form method="post" action="">
        <label for="customer_id">Customer</label>
        <select id="customer_id" name="customer_id" required>
            <option value="">Select Customer</option>
            <?php while($row = $customers_result->fetch_assoc()): ?>
                <option value="<?=htmlspecialchars($row['customer_id'])?>"><?=htmlspecialchars($row['username'])?></option>
            <?php endwhile; ?>
        </select>

        <label for="usag">Water Usage (m³)</label>
        <input type="number" step="0.01" min="0" id="usag" name="usag" required />

        <label for="fine_percent">Fine Percentage (e.g. 0.10 for 10%)</label>
        <input type="number" step="0.01" min="0" max="1" id="fine_percent" name="fine_percent" value="0" />

        <label for="discount">Discount Amount (Birr)</label>
        <input type="number" step="0.01" min="0" id="discount" name="discount" value="0" />

        <button type="submit">Calculate & Save Bill</button>
    </form>
    <?php if ($bill_amount !== null): ?>
    <div class="result">Total Bill Amount: <?=number_format($bill_amount, 2)?> Birr</div>
    <?php endif; ?>
    <a href="admin_dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
