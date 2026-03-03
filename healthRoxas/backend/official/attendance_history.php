<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../db.php';

try {
    // Get all attendance records with BHW names
    $query = "SELECT 
                ba.id,
                ba.bhw_id,
                b.full_name as bhw_name,
                DATE(ba.time_in) as date,
                TIME_FORMAT(ba.time_in, '%h:%i %p') as time_in,
                TIME_FORMAT(ba.time_out, '%h:%i %p') as time_out,
                CASE
                    WHEN ba.time_in IS NULL THEN 'Absent'
                    WHEN TIME(ba.time_in) > '08:00:00' THEN 'Late'
                    ELSE 'Present'
                END as status
              FROM bhw_attendance ba
              INNER JOIN bhw b ON ba.bhw_id = b.bhw_id
              ORDER BY ba.time_in DESC
              LIMIT 500";
    
    $result = $conn->query($query);
    
    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }
    
    $history = [];
    while ($row = $result->fetch_assoc()) {
        $history[] = [
            'id' => $row['id'],
            'bhw_id' => $row['bhw_id'],
            'bhw_name' => $row['bhw_name'],
            'date' => $row['date'],
            'time_in' => $row['time_in'],
            'time_out' => $row['time_out'],
            'status' => $row['status']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'history' => $history
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>