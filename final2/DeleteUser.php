<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Delete User</title>
<style>
/* same styling */
body {background-color: #e0f7fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #004d40; display: flex; justify-content: center; padding: 20px;}
.container {background-color: white; padding: 2rem; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.2); max-width: 400px; width: 100%; text-align:center;}
h2 {color: #00796b; margin-bottom: 1.5rem;}
button {background-color: #d32f2f; color: white; padding: 0.8rem 1.3rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 1.1rem; width: 100%;}
button:hover {background-color: #b71c1c;}
a {display: block; margin-top: 15px; color: #004d40; text-decoration: none; text-align: center;}
a:hover {text-decoration: underline;}
.message {color: green; text-align: center; margin-bottom: 1rem;}
</style>
</head>
<body>
<div class="container">
    <h2>Delete User</h2>
    <?php if($message): ?>
        <p class="message"><?=htmlspecialchars($message)?></p>
        <a href="ManageUsers.php">Back to Manage Users</a>
    <?php elseif($userid): ?>
        <form method="post" action="">
            <p>Are you sure you want to delete user ID <?=htmlspecialchars($userid)?>?</p>
            <input type="hidden" name="id" value="<?=htmlspecialchars($userid)?>" />
            <button type="submit">Yes, Delete</button>
        </form>
        <a href="ManageUsers.php">Cancel</a>
    <?php else: ?>
        <p>No user selected to delete.</p>
        <a href="ManageUsers.php">Back to Manage Users</a>
    <?php endif; ?>
</div>
</body>
</html>
