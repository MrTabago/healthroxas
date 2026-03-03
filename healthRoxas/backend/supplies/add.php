<?php
header('Content-Type: application/json');
include_once '../db.php';

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
  echo json_encode(["success" => false, "message" => "Invalid JSON."]);
  exit;
}

$item = $conn->real_escape_string($data['item_name']);
$qty = (int)$data['quantity'];
$unit = $conn->real_escape_string($data['unit']);
$expiry = $conn->real_escape_string($data['expiration_date']);
$now = date('Y-m-d H:i:s');

$sql = "INSERT INTO supplies (item_name, quantity, unit, expiration_date, last_updated)
        VALUES ('$item', $qty, '$unit', '$expiry', '$now')";

if ($conn->query($sql)) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'message' => $conn->error]);
}
?>
