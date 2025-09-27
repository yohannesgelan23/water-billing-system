<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}
include 'connect.php';

// Fetch devices joined with customer username for display
$sql = "SELECT d.device_id, d.device_serial, d.device_location, c.username 
        FROM smart_meter_devices d 
        JOIN customers c ON d.customer_id = c.customer_id
        ORDER BY d.device_id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Device List</title>
<style>
body {
    background-color: #e0f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #004d40;
    padding: 20px;
    display: flex;
    justify-content: center;
}
.container {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    width: 700px;
}
h2 {
    color: #00796b;
    text-align: center;
    margin-bottom: 1.5rem;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #00796b;
    padding: 0.75rem;
    text-align: left;
}
th {
    background-color: #004d40;
    color: white;
}
a.button {
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 600;
    color: white;
    background-color: #004d40;
    margin-right: 6px;
}
a.button.edit {
    background-color: #00796b;
}
a.button:hover {
    opacity: 0.8;
}
</style>
</head>
<body>
<div class="container">
    <h2>Smart Meter Devices</h2>
    <a href="DeviceRegistration.php" class="button">Register New Device</a>
    <table>
        <thead>
            <tr>
                <th>Device ID</th>
                <th>Customer Username</th>
                <th>Device Serial</th>
                <th>Device Location</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if($result->num_rows === 0): ?>
            <tr><td colspan="5" style="text-align:center;">No devices registered.</td></tr>
        <?php else: ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?=htmlspecialchars($row['device_id'])?></td>
                    <td><?=htmlspecialchars($row['username'])?></td>
                    <td><?=htmlspecialchars($row['device_serial'])?></td>
                    <td><?=htmlspecialchars($row['device_location'])?></td>
                    <td>
                        <a href="EditDevice.php?id=<?=urlencode($row['device_id'])?>" class="button edit">Edit</a>
                        <a href="DeleteDevice.php?id=<?=urlencode($row['device_id'])?>" class="button" style="background:#d32f2f;">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
    </table>
    <a href="admin_dashboard.php" style="display:block; margin-top:15px; text-align:center; color:#004d40; text-decoration:none;">Back to Dashboard</a>
</div>
</body>
</html>
