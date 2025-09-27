<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: admin_login.php');
    exit;
}
include 'connect.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $conn->real_escape_string($_POST['customer_id'] ?? '');
    $reading_date = $conn->real_escape_string($_POST['reading_date'] ?? '');
    $consumption = floatval($_POST['consumption'] ?? 0);
    
    if ($customer_id && $reading_date && $consumption >= 0) {
        $sql = "INSERT INTO meter_readings (customer_id, reading_date, consumption, source) VALUES ('$customer_id', '$reading_date', $consumption, 'manual')";
        if ($conn->query($sql) === TRUE) {
            $message = "Manual meter reading submitted for Customer ID $customer_id.";
        } else {
            $message = "Error: " . $conn->error;
        }
    } else {
        $message = "Please enter valid data for all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Meter Reading</title>
<style>
/* Insert your style here (same as previous examples) */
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
    max-width: 400px;
    width: 100%;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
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
input[type="date"],
input[type="number"] {
    width: 100%;
    padding: 0.6rem;
    font-size: 1rem;
    margin-bottom: 1.3rem;
    border: 1px solid #00796b;
    border-radius: 6px;
}
button {
    width: 100%;
    padding: 0.8rem 1.3rem;
    background-color: #004d40;
    color: white;
    font-weight: 600;
    font-size: 1.1rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}
button:hover {
    background-color: #00796b;
}
.message {
    text-align: center;
    margin-bottom: 1.5rem;
    color: green;
}
.smart-meter-section {
    margin-top: 20px;
    border: 1px dashed #00796b;
    padding: 15px;
    border-radius: 8px;
}
.smart-meter-section button {
    padding: 10px 15px;
    background-color: #00796b;
    border: none;
    color: white;
    cursor: pointer;
    border-radius: 6px;
    font-weight: 600;
}
.smart-meter-section button:hover {
    background-color: #004d40;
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
<script>
function simulateSmartMeterReading() {
    const deviceSerial = prompt("Enter Smart Meter Device Serial:");
    if (!deviceSerial) return alert("Device Serial is required");
    
    const consumption = (Math.random() * 10).toFixed(2);  // Simulated data
    
    fetch('api/iot_reading.php?api_key=SECRET_KEY', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            device_serial: deviceSerial,
            timestamp: new Date().toISOString(),
            consumption: consumption
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`IoT reading submitted: ${consumption} m³`);
        } else {
            alert(`Error: ${data.error}`);
        }
    })
    .catch(() => alert('Failed to send IoT reading.'));
}
</script>
</head>
<body>
<div class="container">
    <h2>Meter Reading</h2>
    <?php if($message): ?>
        <p class="message"><?=htmlspecialchars($message)?></p>
    <?php endif; ?>
    <form method="post" action="">
        <label for="customer_id">Customer ID</label>
        <input type="text" id="customer_id" name="customer_id" required>
        
        <label for="reading_date">Reading Date</label>
        <input type="date" id="reading_date" name="reading_date" value="<?=date('Y-m-d')?>" required>
        
        <label for="consumption">Water Consumption (m³)</label>
        <input type="number" step="0.01" min="0" id="consumption" name="consumption" value="0" required>
        
        <button type="submit">Submit Manual Reading</button>
    </form>
    
    <div class="smart-meter-section">
        <h3>Simulate IoT Smart Meter Reading</h3>
        <button type="button" onclick="simulateSmartMeterReading()">Send Simulated IoT Reading</button>
    </div>

    <a href="admin_Dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
