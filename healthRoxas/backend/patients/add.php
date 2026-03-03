<?php
include '../db.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['full_name'];
$birth = $data['birth_date'];
$gender = $data['gender'];
$address = $data['address'];

$stmt = $conn->prepare("INSERT INTO patients (full_name, birth_date, gender, address) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $birth, $gender, $address);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}
?>
