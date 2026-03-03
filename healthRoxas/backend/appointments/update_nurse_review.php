<?php
// File: ../backend/appointments/update_nurse_review.php

header('Content-Type: application/json');
include('../db.php');

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id']) || !isset($data['prescription']) || !isset($data['status'])) {
  echo json_encode(["success" => false, "message" => "Missing data."]);
  exit;
}

$id = $conn->real_escape_string($data['id']);
$prescription = $conn->real_escape_string($data['prescription']);
$status = $conn->real_escape_string($data['status']);
$new_date = isset($data['new_date']) && !empty($data['new_date']) ? $conn->real_escape_string($data['new_date']) : null;

// Build SQL
$sql = "UPDATE appointments SET 
          prescription = '$prescription',
          status = '$status'";

if ($new_date) {
  $sql .= ", appointment_date = '$new_date'";
}

$sql .= " WHERE id = '$id'";

if ($conn->query($sql)) {
  echo json_encode(["success" => true]);
} else {
  echo json_encode(["success" => false, "message" => $conn->error]);
}
?>
