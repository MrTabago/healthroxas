<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../db.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $appointment_id = $data['appointment_id'] ?? null;
    
    if (!$appointment_id) {
        throw new Exception("Appointment ID is required");
    }
    
    // Update appointment status to Completed
    $query = "UPDATE appointments SET status = 'Completed' WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $appointment_id);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to update appointment: " . $stmt->error);
    }
    
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'Appointment marked as completed'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>