<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}

$host = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'water_billing';

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, username, email FROM users ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
</head>
<body>
<h1>User Management</h1>
<a href="manageuser.php">manage user</a>
<table border="1" cellpadding="10">
<thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Actions</th></tr></thead>
<tbody>
<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td><a href='edit_user.php?id=" . $row['id'] . "'>Edit</a> | ";
        echo "<a href='DeleteUser.php?id=" . $row['id'] . "' onclick=\"return confirm('Are you sure?');\">Delete</a></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>No users found.</td></tr>";
}
?>
</tbody>
</table>
<p><a href="Adduser.php">Add New User</a></p>
</body>
</html>
