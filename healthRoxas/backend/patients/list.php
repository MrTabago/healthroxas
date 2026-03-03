<?php
header("Content-Type: application/json");

// Include your DB connection
require_once('../db.php'); // adjust path if needed

$response = [];

$sql = "SELECT id, full_name, birth_date, gender, address FROM patients ORDER BY id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $response[] = $row;
  }
}

// Return JSON response
echo json_encode($response);
?>
