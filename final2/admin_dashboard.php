<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: admin_dashboard.php");
    exit();
}
include ('connect.php');
$conn = new mysqli('localhost', 'root', '', 'water_billing');

$host = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'water_billing';

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Dashboard - Bishoftu Water Billing</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f4f8;
        margin: 0;
        padding: 0;
    }
    header {
        background-color: #004d40;
        color: white;
        padding: 1rem;
        text-align: center;
    }
    nav {
        background-color: #00796b;
        padding: 1rem;
    }
    nav a {
        color: white;
        text-decoration: none;
        margin-right: 20px;
        font-weight: bold;
    }
    .container {
        padding: 2rem;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 0.75rem;
        text-align: left;
    }
    th {
        background-color: #004d40;
        color: white;
    }
</style>
</head>
<body>

<header>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?></h1>
    <link rel="stylesheet" href="styles.css">
</header>

<nav>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manageuser.php">Manage Users</a>
    <a href="manage_bill.php">Manage Bills</a>
    <a href="DeviceList.php">Device List</a>
    <a href="report generation.php">Reports</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Registered Admins</h2>

    <?php
    // Fetch admin users to display
    $sql = "SELECT id, username FROM admin ORDER BY id ASC";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0):
    ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No admin users found.</p>
    <?php endif; ?>

</div>

</body>
</html>

