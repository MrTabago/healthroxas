<?php
require_once '../db.php'; // your DB connection

$response = [
  "patients" => 0,
  "appointments" => 0,
  "inventory" => 0
];

// Count patients
$pResult = $conn->query("SELECT COUNT(*) as total FROM patients");
if ($pRow = $pResult->fetch_assoc()) {
  $response["patients"] = $pRow["total"];
}

// Count appointments
$aResult = $conn->query("SELECT COUNT(*) as total FROM appointments");
if ($aRow = $aResult->fetch_assoc()) {
  $response["appointments"] = $aRow["total"];
}

// Count available inventory items
$iResult = $conn->query("SELECT COUNT(*) as total FROM inventory WHERE quantity > 0");
if ($iRow = $iResult->fetch_assoc()) {
  $response["inventory"] = $iRow["total"];
}

echo json_encode($response);
?>
