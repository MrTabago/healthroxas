<?php
header('Content-Type: application/json');
include '../db.php';

$sql = "
  SELECT 
    a.id,
    a.patient_id,
    p.full_name,
    a.service_type,
    a.appointment_date,
    a.status
  FROM appointments a
  JOIN patients p ON a.patient_id = p.id
  WHERE a.status = 'pending'
  ORDER BY a.appointment_date DESC
";

$result = $conn->query($sql);

if (!$result) {
    // show SQL error
    echo json_encode(["error" => $conn->error]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
