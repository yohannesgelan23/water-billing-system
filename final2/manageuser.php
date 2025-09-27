<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: admin_login.php');
    exit;
}

// TODO: Replace this with actual database fetch for users
$users = [
    ['id' => 1, 'username' => 'admin', 'email' => 'admin@example.com'],
    ['id' => 2, 'username' => 'user1', 'email' => 'user1@example.com'],
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Manage Users</title>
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
    background-color: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    width: 700px;
}
h2 {
    color: #00796b;
    margin-bottom: 1.5rem;
    text-align: center;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 1rem;
}
th, td {
    padding: 0.75rem;
    border: 1px solid #00796b;
    text-align: left;
}
th {
    background-color: #004d40;
    color: white;
}
a.button {
    display: inline-block;
    padding: 8px 15px;
    margin: 5px 3px;
    background-color: #004d40;
    color: white;
    font-weight: 600;
    text-decoration: none;
    border-radius: 6px;
    font-size: 0.9rem;
}
a.button:hover {
    background-color: #00796b;
}
.nav-links {
    text-align: center;
    margin-bottom: 20px;
}
</style>
</head>
<body>
<div class="container">
    <h2>Manage Users</h2>
    <div class="nav-links">
        <a href="AddUser.php" class="button">Add User</a>
        <a href="admin_dashboard.php" class="button">Back to Dashboard</a>
    </div>
    <table>
        <thead>
            <tr><th>ID</th><th>Username</th><th>Email</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach($users as $user): ?>
            <tr>
                <td><?=htmlspecialchars($user['id'])?></td>
                <td><?=htmlspecialchars($user['username'])?></td>
                <td><?=htmlspecialchars($user['email'])?></td>
                <td>
                    <a href="edit_user.php?id=<?=urlencode($user['id'])?>" class="button">Edit</a>
                    <a href="DeleteUser.php?id=<?=urlencode($user['id'])?>" class="button" style="background-color:#d32f2f;">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
