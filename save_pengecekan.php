<?php
// save_pengecekan.php

// IMPORTANT: For debugging purposes. Remove or comment out in a production environment.
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Set header to return JSON
header('Content-Type: application/json');

// Include your database connection file
include "service/database.php";

// Get the raw POST data from the JavaScript fetch
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid or empty data received.']);
    exit;
}

// Prepare the SQL statement to prevent SQL injection
$sql = "INSERT INTO pengecekan (
            tanggal, waktu, operator, waktu_pengambilan, keterangan, status_cesium,
            ion_pump, oven_monitor_cbt, oven_monitor_vcxo, vcxo_control_voltage,
            c_field_current, microwave_signal_a, microwave_signal_b, electron_multiplier,
            signal_gain, beurer_temp, beurer_humid, pintu_temp, pintu_humid,
            alat_temp, alat_humid
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $db->prepare($sql);

if (!$stmt) {
    // Return a specific error if the prepare statement fails
    echo json_encode(['success' => false, 'message' => 'Database prepare failed: ' . $db->error]);
    exit;
}

// Bind the parameters from the received data
// 's' denotes the type of the variable, in this case, a string
$stmt->bind_param(
    "sssssssssssssssssssss",
    $data['tanggal'],
    $data['waktu'],
    $data['operator'],
    $data['waktu_pengambilan'],
    $data['keterangan'],
    $data['status_cesium'],
    $data['ion_pump'],
    $data['oven_monitor_cbt'],
    $data['oven_monitor_vcxo'],
    $data['vcxo_control_voltage'],
    $data['c_field_current'],
    $data['microwave_signal_a'],
    $data['microwave_signal_b'],
    $data['electron_multiplier'],
    $data['signal_gain'],
    $data['beurer_temp'],
    $data['beurer_humid'],
    $data['pintu_temp'],
    $data['pintu_humid'],
    $data['alat_temp'],
    $data['alat_humid']
);

// Execute the statement and check for success
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Data saved successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error saving data: ' . $stmt->error]);
}

// Close the statement and the database connection
$stmt->close();
$db->close();

?>