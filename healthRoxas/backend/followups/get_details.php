<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../db.php';

try {
    $followup_id = $_GET['id'] ?? null;
    
    if (!$followup_id) {
        throw new Exception("Follow-up ID is required");
    }
    
    // Get followup details with prescription and nurse remarks
    $query = "SELECT 
                f.*,
                p.full_name
              FROM followups f
              LEFT JOIN patients p ON f.patient_id = p.id
              WHERE f.id = ?";
    
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        throw new Exception("Database prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("i", $followup_id);
    
    if (!$stmt->execute()) {
        throw new Exception("Query failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Follow-up not found");
    }
    
    $followup = $result->fetch_assoc();
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'followup' => $followup
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>