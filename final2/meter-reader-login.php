<?php
session_start();

$host = 'localhost';
$db   = 'water_billing';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        die('Please provide username and password.');
    }

    $stmt = $pdo->prepare("SELECT id, fullname, password FROM meter_readers WHERE username = ?");
    $stmt->execute([$username]);
    $reader = $stmt->fetch();

    if ($reader && password_verify($password, $reader['password'])) {
        $_SESSION['reader_id'] = $reader['id'];
        $_SESSION['reader_name'] = $reader['fullname'];

        header('Location:meter-reader-login.php');
        exit;
    } else {
        echo 'Invalid username or password.';
    }
} else {
    echo "Invalid request method.";
}
