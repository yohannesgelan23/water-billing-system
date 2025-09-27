<?php
$conn = new mysqli('localhost', 'root', '', 'water_billing');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer_id'];
    $amount = $_POST['amount'];
    $due_date = $_POST['due_date'];

    $sql = "INSERT INTO bills (customer_id, amount, due_date, status) VALUES (?, ?, ?, 'Unpaid')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ids", $customer_id, $amount, $due_date);

    if ($stmt->execute()) {
        echo "Bill added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>