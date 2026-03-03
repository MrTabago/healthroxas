<?php
// update_bhw.php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "barangay_health");

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$firstname = $conn->real_escape_string($data['firstname'] ?? '');
$lastname = $conn->real_escape_string($data['lastname'] ?? '');
$gender = $conn->real_escape_string($data['gender'] ?? '');
$age = intval($data['age'] ?? 0);
$email = $conn->real_escape_string($data['email'] ?? '');
$phone = $conn->real_escape_string($data['phone'] ?? '');
$barangay = $conn->real_escape_string($data['barangay'] ?? '');
$position = $conn->real_escape_string($data['position'] ?? '');
$assigned_area = $conn->real_escape_string($data['assigned_area'] ?? '');
$username = $conn->real_escape_string($data['username'] ?? '');
$status = $conn->real_escape_string($data['status'] ?? 'active');

// Validate required fields
if (empty($firstname) || empty($lastname) || empty($username) || empty($email)) {
    echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
    exit;
}

// Check if username is unique (excluding current user)
$check_query = "SELECT id FROM users WHERE username='$username' AND id != $id";
$check_result = $conn->query($check_query);

if ($check_result && $check_result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Username already exists']);
    exit;
}

// Check if user exists and is a BHW
$verify_query = "SELECT id FROM users WHERE id=$id AND role='bhw'";
$verify_result = $conn->query($verify_query);

if (!$verify_result || $verify_result->num_rows == 0) {
    echo json_encode(['success' => false, 'message' => 'User not found or not a BHW']);
    exit;
}

$query = "UPDATE users SET 
          firstname='$firstname', 
          lastname='$lastname', 
          gender='$gender', 
          age=$age, 
          email='$email', 
          phone='$phone', 
          barangay='$barangay', 
          position='$position', 
          assigned_area='$assigned_area', 
          username='$username', 
          status='$status', 
          updated_at=NOW() 
          WHERE id=$id AND role='bhw'";

if ($conn->query($query)) {
    echo json_encode([
        'success' => true, 
        'message' => 'Member updated successfully',
        'id' => $id
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
}

$conn->close();
?>