<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../db.php';

try {
    // Get all followups with patient names from 'patients' table
    $query = "SELECT 
                f.id,
                f.patient_id,
                f.concern,
                f.scheduled_date,
                f.status,
                p.full_name
              FROM followups f
              LEFT JOIN patients p ON f.patient_id = p.id
              ORDER BY 
                FIELD(f.status, 'Pending', 'Completed'),
                f.scheduled_date ASC";
    
    $result = $conn->query($query);
    
    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }
    
    $followups = [];
    while ($row = $result->fetch_assoc()) {
        $followups[] = [
            'id' => $row['id'],
            'patient_id' => $row['patient_id'],
            'full_name' => $row['full_name'] ?? 'Unknown Patient',
            'concern' => $row['concern'],
            'scheduled_date' => $row['scheduled_date'],
            'status' => $row['status']
        ];
    }
    
    echo json_encode($followups);

} catch (Exception $e) {
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage()
    ]);
}
?>