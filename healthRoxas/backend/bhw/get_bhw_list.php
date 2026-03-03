<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../db.php';

try {
    // Get all BHW from existing bhw table
    $query = "SELECT bhw_id, full_name FROM bhw ORDER BY full_name ASC";
    
    $result = $conn->query($query);
    
    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }
    
    $bhw_list = [];
    while ($row = $result->fetch_assoc()) {
        $bhw_list[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'bhw_list' => $bhw_list,
        'count' => count($bhw_list)
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>