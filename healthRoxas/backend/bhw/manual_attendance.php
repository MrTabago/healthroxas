<?php
include '../db.php';
date_default_timezone_set('Asia/Manila');

$bhw_id = $_POST['bhw_id'] ?? '';
$bhw_id = $conn->real_escape_string($bhw_id);

// Validate BHW
$bhw = $conn->query("SELECT full_name FROM bhw WHERE bhw_id = '$bhw_id'")->fetch_assoc();
if (!$bhw) exit("❌ Invalid BHW ID");

// Current time & date
$now = date("H:i:s");
$today = date("Y-m-d");

// Attendance time windows
$morning_start    = "06:00:00";
$morning_end      = "09:00:00";
$afternoon_start  = "12:30:00";
$afternoon_end    = "14:00:00";

// Get today's attendance entry
$check = $conn->query("SELECT * FROM bhw_attendance WHERE bhw_id = '$bhw_id' AND date = '$today'");
$existing = $check->fetch_assoc();

// 🌅 MORNING ATTENDANCE LOGIC
if ($now >= $morning_start && $now <= $morning_end) {
    if (!$existing) {
        // Morning time-in
        $stmt = $conn->prepare("INSERT INTO bhw_attendance (bhw_id, bhw_name, date, time_in) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $bhw_id, $bhw['full_name'], $today, $now);
        $stmt->execute();
        exit("✅ Morning Time-In recorded for {$bhw['full_name']}");
    } elseif (!$existing['time_out']) {
        // Morning time-out
        $conn->query("UPDATE bhw_attendance SET time_out = '$now' WHERE bhw_id = '$bhw_id' AND date = '$today'");
        exit("🕒 Morning Time-Out recorded for {$bhw['full_name']}");
    } else {
        exit("❌ Already completed morning attendance.");
    }
}

// ☀️ AFTERNOON ATTENDANCE LOGIC
if ($now >= $afternoon_start && $now <= $afternoon_end) {
    if (!$existing) {
        // Afternoon time-in
        $stmt = $conn->prepare("INSERT INTO bhw_attendance (bhw_id, bhw_name, date, time_in) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $bhw_id, $bhw['full_name'], $today, $now);
        $stmt->execute();
        exit("✅ Afternoon Time-In recorded for {$bhw['full_name']}");
    } elseif (!$existing['time_out']) {
        // Afternoon time-out
        $conn->query("UPDATE bhw_attendance SET time_out = '$now' WHERE bhw_id = '$bhw_id' AND date = '$today'");
        exit("🕒 Afternoon Time-Out recorded for {$bhw['full_name']}");
    } else {
        exit("❌ Already completed afternoon attendance.");
    }
}

// ⛔ Outside of valid time windows
exit("⛔ Attendance not allowed at this time. Morning: 6:00–9:00 AM, Afternoon: 12:30–2:00 PM.");
