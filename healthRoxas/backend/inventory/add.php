<?php
include '../db.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['item_name'];
$qty = $data['quantity'];
$unit = $data['unit'];
$expiry = $data['expiration_date'];

$stmt = $conn->prepare("INSERT INTO inventory (item_name, quantity, unit, expiration_date) VALUES (?, ?, ?, ?)");
$stmt->bind_param("siss", $name, $qty, $unit, $expiry);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}
?>
