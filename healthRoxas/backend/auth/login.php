<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include '../db.php'; // Corrected path
date_default_timezone_set('Asia/Manila');

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['username']) || !isset($data['password'])) {
  echo json_encode(["success" => false, "message" => "Invalid input."]);
  exit;
}

$username = $conn->real_escape_string($data['username']);
$password = $conn->real_escape_string($data['password']);

$query = $conn->query("SELECT * FROM users WHERE username = '$username' AND password = '$password'");

if (!$query) {
  echo json_encode(["success" => false, "message" => "Query failed: " . $conn->error]);
  exit;
}

if ($query->num_rows > 0) {
  $user = $query->fetch_assoc();

  echo json_encode([
    "success" => true,
    "user" => [
      "id" => $user['id'],
      "username" => $user['username'],
      "role" => $user['role']
    ]
  ]);
} else {
  echo json_encode(["success" => false, "message" => "Invalid username or password."]);
}
