<?php
require_once '../db.php'; // ✅ Correct relative path

$response = [
  'patients' => 0,
  'appointments' => 0,
  'inventory' => 0,
  'patientList' => [],
  'appointmentList' => [],
  'inventoryList' => [],
  'service_types' => [],
  'status_counts' => []
];

// PATIENTS
$result = $conn->query("SELECT id, full_name, birth_date, gender, address FROM patients");
if ($result) {
  while ($row = $result->fetch_assoc()) {
    $response['patients']++;
    $response['patientList'][] = $row;
  }
}

// APPOINTMENTS
$result = $conn->query("SELECT id, patient_id, appointment_date, service_type, status FROM appointments");
if ($result) {
  while ($row = $result->fetch_assoc()) {
    $response['appointments']++;
    $response['appointmentList'][] = $row;

    $response['service_types'][$row['service_type']] = ($response['service_types'][$row['service_type']] ?? 0) + 1;
    $response['status_counts'][$row['status']] = ($response['status_counts'][$row['status']] ?? 0) + 1;
  }
}

// INVENTORY
$result = $conn->query("SELECT id, item_name, quantity, unit, expiration_date FROM inventory");
if ($result) {
  while ($row = $result->fetch_assoc()) {
    $response['inventory']++;
    $response['inventoryList'][] = $row;
  }
}

header('Content-Type: application/json');
echo json_encode($response);
