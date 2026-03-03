<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../db.php';

try {
    // Get total patients
    $patientsQuery = "SELECT COUNT(*) as count FROM patients";
    $patientsResult = $conn->query($patientsQuery);
    $totalPatients = $patientsResult->fetch_assoc()['count'];

    // Get total BHW
    $bhwQuery = "SELECT COUNT(*) as count FROM bhw";
    $bhwResult = $conn->query($bhwQuery);
    $totalBHW = $bhwResult->fetch_assoc()['count'];

    // Get BHW attendance today
    $today = date('Y-m-d');
    $attendanceQuery = "SELECT COUNT(DISTINCT bhw_id) as count 
                        FROM bhw_attendance 
                        WHERE DATE(time_in) = ? 
                        AND time_in IS NOT NULL";
    $attendanceStmt = $conn->prepare($attendanceQuery);
    $attendanceStmt->bind_param("s", $today);
    $attendanceStmt->execute();
    $presentToday = $attendanceStmt->get_result()->fetch_assoc()['count'];
    $attendanceStmt->close();

    // Calculate attendance rate
    $attendanceRate = $totalBHW > 0 ? round(($presentToday / $totalBHW) * 100) : 0;

    // Get appointments today
    $appointmentsTodayQuery = "SELECT COUNT(*) as count FROM appointments WHERE DATE(appointment_date) = ?";
    $appointmentsTodayStmt = $conn->prepare($appointmentsTodayQuery);
    $appointmentsTodayStmt->bind_param("s", $today);
    $appointmentsTodayStmt->execute();
    $appointmentsToday = $appointmentsTodayStmt->get_result()->fetch_assoc()['count'];
    $appointmentsTodayStmt->close();

    // Get appointments this week
    $appointmentsWeekQuery = "SELECT COUNT(*) as count FROM appointments 
                              WHERE YEARWEEK(appointment_date, 1) = YEARWEEK(CURDATE(), 1)";
    $appointmentsWeek = $conn->query($appointmentsWeekQuery)->fetch_assoc()['count'];

    // Get appointments this month
    $appointmentsMonthQuery = "SELECT COUNT(*) as count FROM appointments 
                               WHERE MONTH(appointment_date) = MONTH(CURDATE()) 
                               AND YEAR(appointment_date) = YEAR(CURDATE())";
    $appointmentsMonth = $conn->query($appointmentsMonthQuery)->fetch_assoc()['count'];

    // Get completed appointments
    $completedQuery = "SELECT COUNT(*) as count FROM appointments WHERE status = 'COMPLETED'";
    $appointmentsCompleted = $conn->query($completedQuery)->fetch_assoc()['count'];

    // Get pending appointments
    $pendingQuery = "SELECT COUNT(*) as count FROM appointments WHERE status = 'PENDING'";
    $appointmentsPending = $conn->query($pendingQuery)->fetch_assoc()['count'];

    // Get total follow-ups
    $followupsQuery = "SELECT COUNT(*) as count FROM followups";
    $followupsTotal = $conn->query($followupsQuery)->fetch_assoc()['count'];

    // Get BHW list for today with status
    $bhwTodayQuery = "SELECT 
                        b.bhw_id,
                        b.full_name,
                        CASE
                            WHEN ba.time_in IS NOT NULL THEN 
                                CASE 
                                    WHEN TIME(ba.time_in) > '08:00:00' THEN 'Late'
                                    ELSE 'Present'
                                END
                            ELSE 'Absent'
                        END as status
                      FROM bhw b
                      LEFT JOIN bhw_attendance ba ON b.bhw_id = ba.bhw_id 
                        AND DATE(ba.time_in) = ?
                      ORDER BY b.full_name ASC";
    
    $bhwTodayStmt = $conn->prepare($bhwTodayQuery);
    $bhwTodayStmt->bind_param("s", $today);
    $bhwTodayStmt->execute();
    $bhwTodayResult = $bhwTodayStmt->get_result();
    
    $bhwToday = [];
    while ($bhw = $bhwTodayResult->fetch_assoc()) {
        $bhwToday[] = [
            'bhw_id' => $bhw['bhw_id'],
            'full_name' => $bhw['full_name'],
            'status' => $bhw['status']
        ];
    }
    $bhwTodayStmt->close();

    echo json_encode([
        'success' => true,
        'total_patients' => $totalPatients,
        'total_bhw' => $totalBHW,
        'present_today' => $presentToday,
        'attendance_rate' => $attendanceRate,
        'appointments_today' => $appointmentsToday,
        'appointments_this_week' => $appointmentsWeek,
        'appointments_this_month' => $appointmentsMonth,
        'appointments_completed' => $appointmentsCompleted,
        'appointments_pending' => $appointmentsPending,
        'followups_total' => $followupsTotal,
        'bhw_today' => $bhwToday
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>