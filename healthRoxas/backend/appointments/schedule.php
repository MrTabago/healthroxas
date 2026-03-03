<?php
include '../db.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$pid = $data['patient_id'];
$type = $data['service_type'];
$date = $data['appointment_date'];

$stmt = $conn->prepare("INSERT INTO appointments (patient_id, service_type, appointment_date, status) VALUES (?, ?, ?, 'pending')");
$stmt->bind_param("iss", $pid, $type, $date);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}
?>
