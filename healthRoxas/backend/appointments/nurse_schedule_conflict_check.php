<?php
// File: backend/appointments/update_nurse_appointment.php

include '../../db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$id              = $conn->real_escape_string($data['id'] ?? '');
$new_date        = $conn->real_escape_string($data['appointment_date'] ?? '');
$new_time        = $conn->real_escape_string($data['appointment_time'] ?? '');
$prescription    = $conn->real_escape_string($data['prescription'] ?? '');
$status          = $conn->real_escape_string($data['status'] ?? '');

if (!$id || !$new_date || !$new_time) {
  echo json_encode(['success' => false, 'message' => 'Missing fields.']);
  exit;
}

// Check for schedule conflict (excluding 12:00 - 1:00 PM)
$check = $conn->query("SELECT * FROM appointments WHERE appointment_date = '$new_date' AND appointment_time = '$new_time' AND id != '$id' AND (appointment_time NOT BETWEEN '12:00:00' AND '13:00:00') AND status = 'Scheduled'");
if ($check && $check->num_rows > 0) {
  echo json_encode(['success' => false, 'message' => 'Schedule conflict.']);
  exit;
}

$sql = "UPDATE appointments SET appointment_date = '$new_date', appointment_time = '$new_time', prescription = '$prescription', status = '$status' WHERE id = '$id'";
$result = $conn->query($sql);

if ($result) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'message' => 'Update failed: ' . $conn->error]);
}
