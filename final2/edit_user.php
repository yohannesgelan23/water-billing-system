<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'water_billing');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("Invalid user ID");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $sql = "UPDATE users SET username='$username', email='$email' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        $message = 'User updated successfully.';
    } else {
        $message = "Error: " . $conn->error;
    }
}

$sql = "SELECT username, email FROM users WHERE id=$id LIMIT 1";
$result = $conn->query($sql);
if ($result && $result->num_rows == 1) {
    $user = $result->fetch_assoc();
} else {
    die("User not found");
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit User</title></head>
<body>
<h1>Edit User</h1>
<?php if ($message) echo "<p>$message</p>"; ?>
<form action="" method="post">
    <label>Username:</label><br>
    <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required><br>
    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required><br><br>
    <button type="submit">Update User</button>
</form>
<a href="user_list.php">Back to User List</a>
</body>
</html>
