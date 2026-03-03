<?php
require_once '../db.php';

if (!isset($_GET['id'])) {
  echo json_encode(["error" => "No patient ID"]);
  exit;
}

$patient_id = intval($_GET['id']);
$response = [
  "patient" => null,
  "history" => []
];

// Fetch patient info
$stmt = $conn->prepare("SELECT id, full_name, birth_date, gender, address FROM patients WHERE id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result && $result->num_rows > 0) {
  $response['patient'] = $result->fetch_assoc();
}
$stmt->close();

// Fetch medical history
$stmt = $conn->prepare("SELECT id, diagnosis, treatment, notes, date_created 
                        FROM medical_history 
                        WHERE patient_id = ?
                        ORDER BY date_created DESC");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
  $response['history'][] = $row;
}

header('Content-Type: application/json');
echo json_encode($response);
