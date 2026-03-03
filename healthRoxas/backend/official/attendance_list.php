<?php
include '../db.php';
header("Content-Type: application/json");

$result = $conn->query("SELECT * FROM bhw_attendance ORDER BY date DESC, time_in ASC");
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
?>
