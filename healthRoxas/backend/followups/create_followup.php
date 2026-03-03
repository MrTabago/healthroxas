<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../db.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $patient_id = $data['patient_id'] ?? null;
    $concern = trim($data['concern'] ?? '');
    $scheduled_date = $data['scheduled_date'] ?? null;
    
    if (!$patient_id || !$concern || !$scheduled_date) {
        throw new Exception("All fields are required");
    }
    
    // Validate date is in the future
    if (strtotime($scheduled_date) < strtotime('today')) {
        throw new Exception("Scheduled date must be in the future");
    }
    
    // Insert follow-up record
    $query = "INSERT INTO followups (patient_id, concern, scheduled_date, status) 
              VALUES (?, ?, ?, 'Pending')";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iss", $patient_id, $concern, $scheduled_date);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to create follow-up: " . $stmt->error);
    }
    
    $followup_id = $conn->insert_id;
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'Follow-up scheduled successfully',
        'followup_id' => $followup_id
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>