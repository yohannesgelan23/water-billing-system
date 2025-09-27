<?php
session_start();
// Use $conn to execute queries
 include ('connect.php');

// Database connection config (same as above)
$host = 'localhost';
$db   = 'water_billing';
$user = 'root';  
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";


$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];


try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        die('Please enter both email and password.');
    }

    $stmt = $pdo->prepare("SELECT email, PASSWORD FROM customers WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['email'])) {
        // Login successful
        $_SESSION['Email Address'] = $user['email'];
        $_SESSION['password'] = $user['PASSWORD'];

        // Redirect to customer dashboard or home page
        header('Location:customer_dashboard.php');
        exit;
    } else {
        echo 'Invalid email or password.';
    }
} else {

    echo "Invalid request method.";
}
