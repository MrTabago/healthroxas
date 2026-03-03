<?php
header("Content-Type: application/json");
require_once("../db.php"); // <-- adjust if your DB file is in a different location

$response = [];

$sql = "
  SELECT 
    a.id,
    p.full_name AS patient_name,
    n.full_name AS nurse_name,
    a.service_type,
    a.scheduled_date,
    a.status
  FROM appointments a
  JOIN patients p ON a.patient_id = p.id
  JOIN nurses n ON a.nurse_id = n.id
  ORDER BY a.scheduled_date DESC
";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $response[] = $row;
  }
}

echo json_encode($response);
$conn->close();
