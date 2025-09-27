<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}
include 'connect.php';

$device_id = intval($_GET['id'] ?? 0);
if ($device_id <= 0) {
    die('Invalid device ID');
}

$deviceResult = $conn->query("SELECT * FROM smart_meter_devices WHERE device_id=$device_id");
if ($deviceResult->num_rows === 0) {
    die('Device not found');
}
$device = $deviceResult->fetch_assoc();

$customers = $conn->query("SELECT customer_id, username FROM customers");

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = intval($_POST['customer_id'] ?? 0);
    $device_serial = $conn->real_escape_string($_POST['device_serial'] ?? '');
    $location = $conn->real_escape_string($_POST['device_location'] ?? '');

    if ($customer_id > 0 && $device_serial) {
        $sql = "UPDATE smart_meter_devices SET customer_id=$customer_id, device_serial='$device_serial', device_location='$location' WHERE device_id=$device_id";
        if ($conn->query($sql)) {
            $message = "Device updated successfully.";
        } else {
            $message = "Update failed: " . $conn->error;
        }
    } else {
        $message = "Customer and serial are required.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Device</title></head>
<body>
<h2>Edit Smart Meter Device</h2>
<?php if($message): ?><p><?=htmlspecialchars($message)?></p><?php endif; ?>
<form method="post" action="">
<label>Customer:</label>
<select name="customer_id" required>
    <?php while($c = $customers->fetch_assoc()): ?>
    <option value="<?=htmlspecialchars($c['customer_id'])?>" <?=($device['customer_id']==$c['customer_id'])?'selected':''?>>
        <?=htmlspecialchars($c['username'])?>
    </option>
    <?php endwhile; ?>
</select><br/>
<label>Device Serial:</label>
<input type="text" name="device_serial" value="<?=htmlspecialchars($device['device_serial'])?>" required /><br/>
<label>Device Location:</label>
<input type="text" name="device_location" value="<?=htmlspecialchars($device['device_location'])?>" /><br/>
<button type="submit">Update Device</button>
</form>
<a href="DeviceList.php">Back to Device List</a>
</body>
</html>
