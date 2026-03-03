<?php
include '../db.php';
header("Content-Type: application/json");

$name = $_GET['name'] ?? '';
$name = $conn->real_escape_string($name);

$q = $conn->query("SELECT bhw_id FROM bhw WHERE full_name = '$name'");
if ($row = $q->fetch_assoc()) {
  echo json_encode(["id" => $row['bhw_id']]);
} else {
  echo json_encode(["id" => null]);
}
