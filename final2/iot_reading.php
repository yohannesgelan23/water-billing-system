<?php
header('Content-Type: application/json');
include 'connect.php';

// Simple API key check - replace SECRET_KEY with a secure value, keep it secret
$api_key = $_GET['api_key'] ?? '';
if ($api_key !== 'SECRET_KEY') {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['device_serial'], $input['timestamp'], $input['consumption'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

$device_serial = $conn->real_escape_string($input['device_serial']);
$timestamp = $conn->real_escape_string($input['timestamp']);
$consumption = floatval($input['consumption']);

// Find device and associated customer
$result = $conn->query("SELECT customer_id FROM smart_meter_devices WHERE device_serial = '$device_serial'");
if($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'Device not found']);
    exit;
}

$row = $result->fetch_assoc();
$customer_id = intval($row['customer_id']);

$reading_date = date('Y-m-d', strtotime($timestamp));

$sql = "INSERT INTO meter_readings (customer_id, reading_date, consumption, source) VALUES ($customer_id, '$reading_date', $consumption, 'iot')";
if ($conn->query($sql) === TRUE) {
    $conn->query("UPDATE smart_meter_devices SET last_sync = NOW() WHERE device_serial = '$device_serial'");
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['error' => "Database insert failed: " . $conn->error]);
}
?>
