<?php
include '../db.php';
header("Content-Type: application/json");

$id = $_GET['id'] ?? '';
$id = $conn->real_escape_string($id);

$q = $conn->query("SELECT full_name FROM bhw WHERE bhw_id = '$id'");
if ($row = $q->fetch_assoc()) {
  echo json_encode(["name" => $row['full_name']]);
} else {
  echo json_encode(["name" => null]);
}
