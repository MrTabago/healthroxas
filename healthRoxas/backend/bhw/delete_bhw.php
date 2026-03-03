<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../db.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $bhw_id = trim($data['bhw_id'] ?? '');
    
    // Validate required field
    if (empty($bhw_id)) {
        throw new Exception("BHW ID is required");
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
    
    // Delete BHW
    $deleteQuery = "DELETE FROM bhw WHERE bhw_id = ?";
    $deleteStmt = $conn->prepare($deleteQuery);
    $deleteStmt->bind_param("s", $bhw_id);
    
    if (!$deleteStmt->execute()) {
        throw new Exception("Failed to delete BHW: " . $deleteStmt->error);
    }
    
    $deleteStmt->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'BHW deleted successfully'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>