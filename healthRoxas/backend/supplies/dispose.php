<?php
include '../db.php';
header('Content-Type: application/json');

$id = $_GET['id'] ?? null;

if (!$id) {
  echo json_encode(["success" => false, "message" => "Missing ID"]);
  exit;
}

$stmt = $conn->prepare("DELETE FROM supplies WHERE id = ?");
$stmt->bind_param("i", $id);
$success = $stmt->execute();

echo json_encode(["success" => $success]);
?>
