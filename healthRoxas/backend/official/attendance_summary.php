<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../db.php';

try {
    // Get all BHWs first
    $bhwQuery = "SELECT bhw_id, full_name FROM bhw ORDER BY full_name ASC";
    $bhwResult = $conn->query($bhwQuery);
    
    if (!$bhwResult) {
        throw new Exception("Failed to fetch BHW list: " . $conn->error);
    }
    
    $allBHWs = [];
    while ($bhw = $bhwResult->fetch_assoc()) {
        $allBHWs[$bhw['bhw_id']] = $bhw['full_name'];
    }
    
    // Get unique dates from attendance (last 30 days)
    $dateQuery = "SELECT DISTINCT DATE(time_in) as date 
                  FROM bhw_attendance 
                  WHERE time_in IS NOT NULL
                  AND DATE(time_in) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                  ORDER BY date DESC";
    
    $dateResult = $conn->query($dateQuery);
    
    if (!$dateResult) {
        throw new Exception("Failed to fetch dates: " . $conn->error);
    }
    
    $summary = [];
    
    while ($dateRow = $dateResult->fetch_assoc()) {
        $date = $dateRow['date'];
        
        // Get attendance for this date
        $attendanceQuery = "SELECT 
                              bhw_id,
                              TIME_FORMAT(time_in, '%h:%i %p') as time_in,
                              TIME_FORMAT(time_out, '%h:%i %p') as time_out,
                              CASE
                                  WHEN TIME(time_in) > '08:00:00' THEN 'Late'
                                  ELSE 'Present'
                              END as status
                            FROM bhw_attendance
                            WHERE DATE(time_in) = ?
                            AND time_in IS NOT NULL";
        
        $stmt = $conn->prepare($attendanceQuery);
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $attendanceResult = $stmt->get_result();
        
        $presentBHWs = [];
        while ($att = $attendanceResult->fetch_assoc()) {
            $presentBHWs[$att['bhw_id']] = [
                'time_in' => $att['time_in'],
                'time_out' => $att['time_out'],
                'status' => $att['status']
            ];
        }
        $stmt->close();
        
        // Build BHW list for this day
        $bhwList = [];
        foreach ($allBHWs as $bhwId => $bhwName) {
            if (isset($presentBHWs[$bhwId])) {
                $bhwList[] = [
                    'bhw_id' => $bhwId,
                    'name' => $bhwName,
                    'time_in' => $presentBHWs[$bhwId]['time_in'],
                    'time_out' => $presentBHWs[$bhwId]['time_out'],
                    'status' => $presentBHWs[$bhwId]['status']
                ];
            } else {
                $bhwList[] = [
                    'bhw_id' => $bhwId,
                    'name' => $bhwName,
                    'time_in' => null,
                    'time_out' => null,
                    'status' => 'Absent'
                ];
            }
        }
        
        // Format date nicely
        $dateObj = new DateTime($date);
        $formattedDate = $dateObj->format('F j, Y (l)');
        
        $summary[] = [
            'date' => $formattedDate,
            'raw_date' => $date,
            'bhws' => $bhwList
        ];
    }
    
    echo json_encode([
        'success' => true,
        'summary' => $summary
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>