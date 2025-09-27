
<!DOCTYPE html>
<html lang="en">
    <?php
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get username and password from form input
    $username = $conn->real_escape_string($_POST['username']);
    $password=$_POST['password'];
     if (empty($username) || empty($password)) {
        die('Please enter both username and password.');
    }

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $_SESSION['admin'] = $username;
        header("Location:admin_dashboard.php");  // Redirect to protected page
        exit();
    }
     else {
        echo 'Invalid username or password.';
    }
}
?>


