<?php
require_once '../db.php';

header('Content-Type: application/json');

// Query to get all appointments with nurse prescription (i.e. completed nurse reports)
$sql = "
  SELECT 
    a.id,
    p.full_name AS patient_name,
    u.full_name AS nurse_name,
    a.service_type,
    a.appointment_date,
    a.status,
    a.prescription,
    a.bhw_remarks
  FROM appointments a
  JOIN users u ON u.id = a.nurse_id
  JOIN patients p ON p.id = a.patient_id
  WHERE a.prescription IS NOT NULL
  ORDER BY a.appointment_date DESC
";

$result = $conn->query($sql);
$rows = [];

if ($result && $result->num_rows > 0) {
  while ($r = $result->fetch_assoc()) {
    $rows[] = $r;
  }
}

echo json_encode($rows);
