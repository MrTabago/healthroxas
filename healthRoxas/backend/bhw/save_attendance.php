<?php
include '../db.php';

$bhw_id = $_POST['bhw_id'];
$date = $_POST['date'];
$time_in = $_POST['time_in'];
$time_out = $_POST['time_out'] ?? null;

$bhw = $conn->query("SELECT full_name FROM bhw WHERE id=$bhw_id")->fetch_assoc();
if (!$bhw) die("Invalid BHW");

$stmt = $conn->prepare("INSERT INTO bhw_attendance (bhw_id, bhw_name, date, time_in, time_out) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss", $bhw_id, $bhw['full_name'], $date, $time_in, $time_out);
$stmt->execute();

header("Location: ../../frontend/bhw_attendance.html");
?>
