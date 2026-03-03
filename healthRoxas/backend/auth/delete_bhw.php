<?php
// delete_bhw.php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "barangay_health");

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Get ID from URL parameter
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit;
}

// Verify user exists and is a BHW
$verify_query = "SELECT id, firstname, lastname FROM users WHERE id=$id AND role='bhw'";
$verify_result = $conn->query($verify_query);

if (!$verify_result || $verify_result->num_rows == 0) {
    echo json_encode(['success' => false, 'message' => 'User not found or not a BHW']);
    exit;
}

$user = $verify_result->fetch_assoc();

// Delete attendance records first (foreign key)
$delete_attendance = "DELETE FROM attendance WHERE user_id=$id";
if (!$conn->query($delete_attendance)) {
    echo json_encode(['success' => false, 'message' => 'Error deleting attendance records']);
    exit;
}

// Delete the user
$delete_query = "DELETE FROM users WHERE id=$id AND role='bhw'";

if ($conn->query($delete_query)) {
    echo json_encode([
        'success' => true, 
        'message' => 'Member ' . $user['firstname'] . ' ' . $user['lastname'] . ' deleted successfully',
        'deleted_id' => $id
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
}

$conn->close();
?>