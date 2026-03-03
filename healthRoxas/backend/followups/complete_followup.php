<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../db.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $followup_id = $data['followup_id'] ?? null;
    $prescription = trim($data['prescription'] ?? '');
    $nurse_remarks = trim($data['nurse_remarks'] ?? '');
    
    if (!$followup_id) {
        throw new Exception("Follow-up ID is required");
    }
    
    if (empty($prescription)) {
        throw new Exception("Prescription is required");
    }
    
    // Check if followups table has prescription and nurse_remarks columns
    // If not, we need to alter the table first
    $checkColumns = $conn->query("SHOW COLUMNS FROM followups LIKE 'prescription'");
    if ($checkColumns->num_rows === 0) {
        // Add prescription column
        $conn->query("ALTER TABLE followups ADD COLUMN prescription TEXT AFTER concern");
    }
    
    $checkColumns2 = $conn->query("SHOW COLUMNS FROM followups LIKE 'nurse_remarks'");
    if ($checkColumns2->num_rows === 0) {
        // Add nurse_remarks column
        $conn->query("ALTER TABLE followups ADD COLUMN nurse_remarks TEXT AFTER prescription");
    }
    
    // Update follow-up with status, prescription, and remarks
    $query = "UPDATE followups 
              SET status = 'Completed', 
                  prescription = ?, 
                  nurse_remarks = ? 
              WHERE id = ?";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        throw new Exception("Database prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("ssi", $prescription, $nurse_remarks, $followup_id);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to update follow-up: " . $stmt->error);
    }
    
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'Follow-up marked as completed with prescription saved'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>