<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

ob_start();

try {
    // Include database connection
    if (!file_exists('../db.php')) {
        throw new Exception("Database file not found");
    }
    
    require_once '../db.php';
    
    if (!isset($conn)) {
        throw new Exception("Database connection not established");
    }
    
    // Get JSON input
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Invalid JSON input: " . json_last_error_msg());
    }
    
    $appointment_id = $data['appointment_id'] ?? null;
    
    if (!$appointment_id) {
        throw new Exception("Appointment ID is required");
    }
    
    // Check if appointment exists
    $checkQuery = "SELECT id, status FROM appointments WHERE id = ?";
    $checkStmt = $conn->prepare($checkQuery);
    
    if (!$checkStmt) {
        throw new Exception("Database prepare failed: " . $conn->error);
    }
    
    $checkStmt->bind_param("i", $appointment_id);
    
    if (!$checkStmt->execute()) {
        throw new Exception("Database execute failed: " . $checkStmt->error);
    }
    
    $result = $checkStmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Appointment not found");
    }
    
    $appointment = $result->fetch_assoc();
    $checkStmt->close();
    
    // Update appointment status to COMPLETED
    $updateQuery = "UPDATE appointments SET status = 'COMPLETED' WHERE id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    
    if (!$updateStmt) {
        throw new Exception("Database prepare failed: " . $conn->error);
    }
    
    $updateStmt->bind_param("i", $appointment_id);
    
    if (!$updateStmt->execute()) {
        throw new Exception("Failed to update appointment: " . $updateStmt->error);
    }
    
    $updateStmt->close();
    
    // Clear output buffer and send response
    ob_end_clean();
    
    echo json_encode([
        'success' => true,
        'message' => 'Appointment marked as completed',
        'appointment_id' => $appointment_id,
        'new_status' => 'COMPLETED'
    ]);
    exit;

} catch (Exception $e) {
    // Clear output buffer
    ob_end_clean();
    
    // Log error
    error_log("Complete Appointment Error: " . $e->getMessage());
    
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} catch (Error $e) {
    ob_end_clean();
    error_log("Complete Appointment PHP Error: " . $e->getMessage());
    
    echo json_encode([
        'success' => false,
        'message' => 'System error: ' . $e->getMessage()
    ]);
}
?>