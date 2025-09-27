<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header('Location: admin_login.php');
    exit;
}
include 'connect.php';

$device_id = intval($_GET['id'] ?? 0);

if ($device_id <= 0) {
    die('Invalid device ID');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($conn->query("DELETE FROM smart_meter_devices WHERE device_id=$device_id")) {
        header('Location: DeviceList.php');
        exit;
    } else {
        $error = "Delete failed: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Delete Device</title></head>
<body>
<h2>Delete Device</h2>
<?php if(isset($error)): ?><p><?=htmlspecialchars($error)?></p><?php endif;?>
<form method="post">
    <p>Are you sure you want to delete device ID <?=htmlspecialchars($device_id)?>?</p>
    <button type="submit">Yes, Delete</button>
    <a href="DeviceList.php">Cancel</a>
</form>
</body>
</html>
