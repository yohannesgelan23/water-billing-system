<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}

$host = 'localhost';
$db = 'water_billing';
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
} catch(PDOException $e) {
    die('Connection error');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $template_id = intval($_POST['template_id']);
    $customer_id = $_POST['customer_id'] !== '' ? intval($_POST['customer_id']) : null;
    $scheduled_for = $_POST['scheduled_for'];

    $stmt = $pdo->prepare("INSERT INTO scheduled_notifications (template_id, customer_id, scheduled_for) VALUES (?, ?, ?)");
    $stmt->execute([$template_id, $customer_id, $scheduled_for]);
    header('Location: notification-template-editor.php?msg=scheduled');
    exit;
}
?>
