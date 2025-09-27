<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: admin_login.php");
    exit;
}
session_start();
$conn=mysqli_connect('localhost', 'root', '');
$host = 'localhost';
$dbuser = 'root';      // your DB user
$dbpass = '';          // your DB pass
$dbname = 'water_billing';   // your database name

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Fetch customers for selection
$customersResult = $conn->query("SELECT customer_id, username FROM customers ORDER BY username ASC");

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = intval($_POST['customer_id'] ?? 0);
    $device_serial = $conn->real_escape_string($_POST['device_serial'] ?? '');
    $device_location = $conn->real_escape_string($_POST['device_location'] ?? '');
    
    if ($customer_id > 0 && $device_serial) {
        $sql = "INSERT INTO smart_meter_devices (customer_id, device_serial, device_location) VALUES ($customer_id, '$device_serial', '$device_location')";
        if ($conn->query($sql) === TRUE) {
            $message = "Device registered successfully.";
        } else {
            $message = "Error: " . $conn->error;
        }
    } else {
        $message = "Customer and device serial are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Device Registration</title>
<style>
/* Reuse style */
body {background:#e0f7fa; font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#004d40; display:flex; justify-content:center; padding:20px;}
.container {background:white; padding:2rem; max-width:400px; width:100%; border-radius:10px; box-shadow:0 3px 10px rgba(0,0,0,0.2);}
h2 {text-align:center; color:#00796b; margin-bottom:1.5rem;}
label {font-weight:600; display:block; margin-bottom:0.5rem;}
input[type=text], select {width:100%; padding:0.6rem; font-size:1rem; margin-bottom:1.3rem; border:1px solid #00796b; border-radius:6px;}
button {width:100%; padding:0.8rem 1.3rem; background-color:#004d40; color:white; font-weight:600; font-size:1.1rem; border:none; border-radius:8px; cursor:pointer;}
button:hover {background:#00796b;}
.message {text-align:center; margin-bottom:1rem; color:green;}
a {display:block; margin-top:15px; color:#004d40; text-decoration:none;text-align:center;}
a:hover {text-decoration:underline;}
</style>
</head>
<body>
<div class="container">
<h2>Register Smart Meter Device</h2>
<?php if ($message) : ?>
<p class="message"><?=htmlspecialchars($message)?></p>
<?php endif; ?>
<form method="post" action="">
<label for="customer_id">Customer</label>
<select id="customer_id" name="customer_id" required>
    <option value="">Select Customer</option>
    <?php while($cust = $customersResult->fetch_assoc()): ?>
    <option value="<?=htmlspecialchars($cust['customer_id'])?>"><?=htmlspecialchars($cust['username'])?></option>
    <?php endwhile; ?>
</select>

<label for="device_serial">Device Serial Number</label>
<input type="text" id="device_serial" name="device_serial" required />

<label for="device_location">Device Location (optional)</label>
<input type="text" id="device_location" name="device_location" />

<button type="submit">Register Device</button>
</form>
<a href="DeviceList.php">View Registered Devices</a>
<a href="AdminDashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
