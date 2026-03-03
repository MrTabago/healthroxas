<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../db.php';

try {
    $appointment_id = $_GET['id'] ?? null;
    
    if (!$appointment_id) {
        throw new Exception("Appointment ID is required");
    }
    
    // Get appointment details with prescription and nurse remarks
    $query = "SELECT 
                a.*,
                p.full_name
              FROM appointments a
              LEFT JOIN patients p ON a.patient_id = p.id
              WHERE a.id = ?";
    
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        throw new Exception("Database prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("i", $appointment_id);
    
    if (!$stmt->execute()) {
        throw new Exception("Query failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Appointment not found");
    }
    
    $appointment = $result->fetch_assoc();
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'appointment' => $appointment
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>