<?php
include '../db.php';
header('Content-Type: application/json');

$result = $conn->query("SELECT * FROM supplies ORDER BY expiration_date ASC");
$supplies = [];

while ($row = $result->fetch_assoc()) {
  $supplies[] = $row;
}

echo json_encode($supplies);
?>
