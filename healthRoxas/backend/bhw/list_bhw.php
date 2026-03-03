<?php
include '../db.php';
header("Content-Type: application/json");

$result = $conn->query("SELECT id, full_name FROM bhw ORDER BY full_name ASC");
$bhws = [];

while ($row = $result->fetch_assoc()) {
  $bhws[] = $row;
}
echo json_encode($bhws);
