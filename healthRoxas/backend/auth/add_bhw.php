<?php
// add_bhw.php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "barangay_health");

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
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

// Check if username already exists
$check_query = "SELECT id FROM users WHERE username='$username'";
$check_result = $conn->query($check_query);

if ($check_result && $check_result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Username already exists']);
    exit;
}

// Generate default password (hashed)
$password = password_hash('12345', PASSWORD_DEFAULT);

$query = "INSERT INTO users (firstname, lastname, gender, age, email, phone, barangay, 
          position, assigned_area, username, password, status, role, created_at) 
          VALUES ('$firstname', '$lastname', '$gender', $age, '$email', '$phone', 
          '$barangay', '$position', '$assigned_area', '$username', '$password', 
          '$status', 'bhw', NOW())";

if ($conn->query($query)) {
    $new_id = $conn->insert_id;
    echo json_encode([
        'success' => true, 
        'message' => 'Member added successfully',
        'id' => $new_id,
        'default_password' => '12345'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
}

$conn->close();
?>