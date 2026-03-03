<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../db.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $bhw_id = trim($data['bhw_id'] ?? '');
    $full_name = trim($data['full_name'] ?? '');
    
    // Validate required fields
    if (empty($bhw_id) || empty($full_name)) {
        throw new Exception("BHW ID and Full Name are required");
    }
    
    // Check if BHW exists
    $checkQuery = "SELECT bhw_id FROM bhw WHERE bhw_id = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("s", $bhw_id);
    $checkStmt->execute();
    $checkStmt->store_result();
    
    if ($checkStmt->num_rows === 0) {
        throw new Exception("BHW not found");
    }
    $checkStmt->close();
    
    // Update BHW
    $updateQuery = "UPDATE bhw SET full_name = ? WHERE bhw_id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("ss", $full_name, $bhw_id);
    
    if (!$updateStmt->execute()) {
        throw new Exception("Failed to update BHW: " . $updateStmt->error);
    }
    
    $updateStmt->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'BHW updated successfully'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>