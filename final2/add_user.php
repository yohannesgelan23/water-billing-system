<?php
$conn = new mysqli('localhost', 'root', '', 'water_billing');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $meter_number = $_POST['meter_number'];
    $password = password_hash("default_password", PASSWORD_BCRYPT);

    $sql = "INSERT INTO customers (name, email, phone, meter_number, password) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $email, $phone, $meter_number, $password);

    if ($stmt->execute()) {
        echo "User added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>