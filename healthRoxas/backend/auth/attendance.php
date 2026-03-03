<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../db.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $identifier = trim($data['identifier'] ?? '');
    
    // Validate required field
    if (empty($identifier)) {
        throw new Exception("Please enter your ID or username");
    }
    
    // Check if BHW exists (by bhw_id or username)
    $checkBHW = "SELECT bhw_id, full_name FROM bhw WHERE bhw_id = ? LIMIT 1";
    $checkStmt = $conn->prepare($checkBHW);
    $checkStmt->bind_param("s", $identifier);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("BHW ID not found. Please check your ID.");
    }
    
    $bhw = $result->fetch_assoc();
    $bhw_id = $bhw['bhw_id'];
    $bhw_name = $bhw['full_name'];
    $checkStmt->close();
    
    // Get current date and time
    $current_date = date('Y-m-d');
    $current_time = date('H:i:s');
    
    // Check if already marked attendance today
    $checkQuery = "SELECT id, time_in, time_out FROM bhw_attendance WHERE bhw_id = ? AND attendance_date = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("ss", $bhw_id, $current_date);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        // Already has attendance record today
        $existing = $checkResult->fetch_assoc();
        
        if (empty($existing['time_out'])) {
            // Time in exists, now time out
            $attendance_id = $existing['id'];
            $time_in = $existing['time_in'];
            
            // Calculate hours worked
            $time_in_obj = new DateTime($current_date . ' ' . $time_in);
            $time_out_obj = new DateTime($current_date . ' ' . $current_time);
            $diff = $time_in_obj->diff($time_out_obj);
            $hours_worked = $diff->h + ($diff->i / 60);
            
            // Update time out
            $updateQuery = "UPDATE bhw_attendance SET time_out = ?, hours_worked = ? WHERE id = ?";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bind_param("sdi", $current_time, $hours_worked, $attendance_id);
            
            if (!$updateStmt->execute()) {
                throw new Exception("Failed to update time out: " . $updateStmt->error);
            }
            
            $updateStmt->close();
            
            echo json_encode([
                'success' => true,
                'status' => 'CHECK-OUT',
                'message' => 'Time out recorded successfully',
                'user' => [
                    'bhw_id' => $bhw_id,
                    'username' => $bhw_name,
                    'full_name' => $bhw_name
                ],
                'data' => [
                    'date' => $current_date,
                    'time_in' => $time_in,
                    'time_out' => $current_time,
                    'hours_worked' => round($hours_worked, 2)
                ]
            ]);
        } else {
            // Already completed (both time in and time out)
            throw new Exception("Attendance already completed for today. Time in: {$existing['time_in']}, Time out: {$existing['time_out']}");
        }
    } else {
        // No record today, insert time in
        $insertQuery = "INSERT INTO bhw_attendance (bhw_id, attendance_date, time_in, status) 
                        VALUES (?, ?, ?, 'present')";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bind_param("sss", $bhw_id, $current_date, $current_time);
        
        if (!$insertStmt->execute()) {
            throw new Exception("Failed to mark attendance: " . $insertStmt->error);
        }
        
        $insertStmt->close();
        
        echo json_encode([
            'success' => true,
            'status' => 'CHECK-IN',
            'message' => 'Time in recorded successfully',
            'user' => [
                'bhw_id' => $bhw_id,
                'username' => $bhw_name,
                'full_name' => $bhw_name
            ],
            'data' => [
                'date' => $current_date,
                'time_in' => $current_time
            ]
        ]);
    }
    
    $checkStmt->close();

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>