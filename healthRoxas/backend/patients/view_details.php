<?php
require_once '../db.php';

$id = $_GET['id'] ?? 0;
$response = ['success' => false];

$patient = $conn->query("SELECT * FROM patients WHERE id = $id")->fetch_assoc();
if ($patient) {
  $appointments = [];
  $res = $conn->query("SELECT appointment_date, service_type, status FROM appointments WHERE patient_id = $id ORDER BY appointment_date DESC");
  while ($row = $res->fetch_assoc()) {
    $appointments[] = $row;
  }

  $response['success'] = true;
  $response['patient'] = $patient;
  $response['history'] = $appointments;
}

header('Content-Type: application/json');
echo json_encode($response);
