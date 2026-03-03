<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../db.php';

try {
    // Get all BHW with their performance metrics
    $bhwQuery = "SELECT 
                    bhw_id,
                    full_name
                 FROM bhw
                 ORDER BY full_name ASC";
    
    $bhwResult = $conn->query($bhwQuery);
    
    if (!$bhwResult) {
        throw new Exception("Failed to fetch BHW list: " . $conn->error);
    }
    
    $bhwList = [];
    $totalAppointments = 0;
    $completedTasks = 0;
    $totalFollowups = 0;
    
    while ($bhw = $bhwResult->fetch_assoc()) {
        $bhwId = $bhw['bhw_id'];
        
        // Get patient count (assuming patients table has bhw_id)
        // If you don't have this relationship, set to 0 or remove
        $patientsQuery = "SELECT COUNT(*) as count FROM patients WHERE bhw_id = ?";
        $patientsStmt = $conn->prepare($patientsQuery);
        if ($patientsStmt) {
            $patientsStmt->bind_param("i", $bhwId);
            $patientsStmt->execute();
            $patientsCount = $patientsStmt->get_result()->fetch_assoc()['count'];
            $patientsStmt->close();
        } else {
            $patientsCount = 0;
        }
        
        // Get appointments created (assuming appointments table has bhw_id or created_by)
        // Adjust query based on your table structure
        $appointmentsQuery = "SELECT COUNT(*) as count FROM appointments";
        $appointmentsResult = $conn->query($appointmentsQuery);
        $appointmentsCount = $appointmentsResult->fetch_assoc()['count'];
        
        // Get completed appointments
        $completedQuery = "SELECT COUNT(*) as count FROM appointments WHERE status = 'COMPLETED'";
        $completedResult = $conn->query($completedQuery);
        $completedCount = $completedResult->fetch_assoc()['count'];
        
        // Get follow-ups
        $followupsQuery = "SELECT COUNT(*) as count FROM followups";
        $followupsResult = $conn->query($followupsQuery);
        $followupsCount = $followupsResult->fetch_assoc()['count'];
        
        // Get attendance today
        $today = date('Y-m-d');
        $attendanceQuery = "SELECT COUNT(*) as count 
                           FROM bhw_attendance 
                           WHERE bhw_id = ? 
                           AND DATE(time_in) = ? 
                           AND time_in IS NOT NULL";
        $attendanceStmt = $conn->prepare($attendanceQuery);
        $attendanceToday = 0;
        if ($attendanceStmt) {
            $attendanceStmt->bind_param("is", $bhwId, $today);
            $attendanceStmt->execute();
            $attendanceToday = $attendanceStmt->get_result()->fetch_assoc()['count'];
            $attendanceStmt->close();
        }
        
        // Calculate attendance rate (last 30 days)
        $attendanceRateQuery = "SELECT 
                                   COUNT(DISTINCT DATE(time_in)) as days_present
                               FROM bhw_attendance
                               WHERE bhw_id = ?
                               AND time_in IS NOT NULL
                               AND DATE(time_in) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
        $attendanceRateStmt = $conn->prepare($attendanceRateQuery);
        $attendanceRate = 0;
        if ($attendanceRateStmt) {
            $attendanceRateStmt->bind_param("i", $bhwId);
            $attendanceRateStmt->execute();
            $daysPresent = $attendanceRateStmt->get_result()->fetch_assoc()['days_present'];
            $attendanceRate = round(($daysPresent / 30) * 100);
            $attendanceRateStmt->close();
        }
        
        $bhwList[] = [
            'bhw_id' => $bhwId,
            'full_name' => $bhw['full_name'],
            'patients_assigned' => $patientsCount,
            'appointments_created' => $appointmentsCount,
            'appointments_completed' => $completedCount,
            'followups_created' => $followupsCount,
            'attendance_today' => $attendanceToday > 0,
            'attendance_rate' => $attendanceRate
        ];
        
        $totalAppointments += $appointmentsCount;
        $completedTasks += $completedCount;
        $totalFollowups += $followupsCount;
    }
    
    echo json_encode([
        'success' => true,
        'total_bhw' => count($bhwList),
        'total_appointments' => $totalAppointments,
        'completed_tasks' => $completedTasks,
        'total_followups' => $totalFollowups,
        'bhw_list' => $bhwList
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>