<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Credentials: true');

require_once '../db.php';

try {
    // Get total patients count
    $patientsQuery = "SELECT COUNT(*) as count FROM patients";
    $patientsResult = $conn->query($patientsQuery);
    $patientsCount = $patientsResult->fetch_assoc()['count'];
    
    // Get patient list with details
    $patientListQuery = "SELECT id, full_name, birth_date, gender, address FROM patients ORDER BY id DESC LIMIT 50";
    $patientListResult = $conn->query($patientListQuery);
    $patientList = [];
    while ($row = $patientListResult->fetch_assoc()) {
        $patientList[] = $row;
    }
    
    // Get ALL appointments (not just today) - THIS WAS THE PROBLEM!
    $appointmentsQuery = "SELECT COUNT(*) as count FROM appointments";
    $appointmentsResult = $conn->query($appointmentsQuery);
    $appointmentsCount = $appointmentsResult->fetch_assoc()['count'];
    
    // Get ALL appointments list (not filtered by date)
    $appointmentListQuery = "SELECT 
                                a.id,
                                a.patient_id,
                                a.appointment_date,
                                a.service_type,
                                a.status
                             FROM appointments a
                             ORDER BY a.appointment_date DESC, a.id DESC
                             LIMIT 100";
    $appointmentListResult = $conn->query($appointmentListQuery);
    $appointmentList = [];
    while ($row = $appointmentListResult->fetch_assoc()) {
        $appointmentList[] = $row;
    }
    
    // Get pending follow-ups count
    $followupsQuery = "SELECT COUNT(*) as count FROM followups WHERE status = 'Pending'";
    $followupsResult = $conn->query($followupsQuery);
    $followupsCount = $followupsResult->fetch_assoc()['count'];
    
    // Get pending follow-ups list
    $followupListQuery = "SELECT 
                            f.id,
                            f.patient_id,
                            f.scheduled_date as appointment_date,
                            f.concern as service_type,
                            f.status
                          FROM followups f
                          WHERE f.status = 'Pending'
                          ORDER BY f.scheduled_date ASC
                          LIMIT 50";
    $followupListResult = $conn->query($followupListQuery);
    $followupList = [];
    while ($row = $followupListResult->fetch_assoc()) {
        $followupList[] = $row;
    }
    
    // Get completed appointments count (as reports)
    $reportsQuery = "SELECT COUNT(*) as count FROM appointments WHERE status = 'COMPLETED'";
    $reportsResult = $conn->query($reportsQuery);
    $reportsCount = $reportsResult->fetch_assoc()['count'];
    
    // Get completed appointments list (as reports)
    $reportListQuery = "SELECT 
                            a.id,
                            a.patient_id,
                            a.appointment_date,
                            a.service_type,
                            a.status
                        FROM appointments a
                        WHERE a.status = 'COMPLETED'
                        ORDER BY a.appointment_date DESC
                        LIMIT 50";
    $reportListResult = $conn->query($reportListQuery);
    $reportList = [];
    while ($row = $reportListResult->fetch_assoc()) {
        $reportList[] = $row;
    }
    
    // Return all data
    echo json_encode([
        'success' => true,
        'patients' => (int)$patientsCount,
        'appointments' => (int)$appointmentsCount,
        'followups' => (int)$followupsCount,
        'reports' => (int)$reportsCount,
        'patientList' => $patientList,
        'appointmentList' => $appointmentList,
        'followupList' => $followupList,
        'reportList' => $reportList
    ]);

} catch (Exception $e) {
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage(),
        'patients' => 0,
        'appointments' => 0,
        'followups' => 0,
        'reports' => 0,
        'patientList' => [],
        'appointmentList' => [],
        'followupList' => [],
        'reportList' => []
    ]);
}
?>