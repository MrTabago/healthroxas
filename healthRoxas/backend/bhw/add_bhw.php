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
    
    // Check if BHW ID already exists
    $checkQuery = "SELECT bhw_id FROM bhw WHERE bhw_id = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("s", $bhw_id);
    $checkStmt->execute();
    $checkStmt->store_result();
    
    if ($checkStmt->num_rows > 0) {
        throw new Exception("BHW ID already exists");
    }
    $checkStmt->close();
    
    // Insert new BHW
    $insertQuery = "INSERT INTO bhw (bhw_id, full_name) VALUES (?, ?)";
    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->bind_param("ss", $bhw_id, $full_name);
    
    if (!$insertStmt->execute()) {
        throw new Exception("Failed to add BHW: " . $insertStmt->error);
    }
    
    $insertStmt->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'BHW added successfully'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>