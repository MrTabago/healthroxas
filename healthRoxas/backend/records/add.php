<?php
include '../db.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $conn->prepare("INSERT INTO medical_records (patient_id, visit_date, diagnosis, treatment) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $data['patient_id'], $data['visit_date'], $data['diagnosis'], $data['treatment']);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Insert failed"]);
}
