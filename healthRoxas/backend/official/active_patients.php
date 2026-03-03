<?php
include '../db.php';
header("Content-Type: application/json");

$result = $conn->query("SELECT * FROM patients WHERE last_visit >= CURDATE() - INTERVAL 30 DAY ORDER BY last_visit DESC");
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
?>
