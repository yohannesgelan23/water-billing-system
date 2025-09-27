
<?php
$host = 'localhost'; // Database host
$user = 'root';      // Database username (default for XAMPP)
$password = '';      // Database password (default is empty for XAMPP)
$dbname = 'water_billing'; // Database name
$charset = 'utf8mb4';
// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Connection successful
?>