<?php
session_start();

if (!isset($_SESSION['admin'])) {
    die('Access denied. Please login as admin.');
}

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

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $fullname = sanitize($_POST['fullname'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    if (empty($username) || empty($fullname) || empty($email) || empty($password)) {
        die('Please fill all required fields.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Invalid email format.');
    }
    if ($password !== $confirmPassword) {
        die('Passwords do not match.');
    }

    $stmt = $pdo->prepare("SELECT id FROM meter_readers WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        die('Username or Email already exists.');
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO meter_readers (username, fullname, email, password) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$username, $fullname, $email, $passwordHash])) {
        echo "Meter Reader registered successfully.";
    } else {
        echo "Registration failed. Try again.";
    }
} else {
    echo "Invalid request method.";
}
