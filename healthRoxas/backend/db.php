<?php
$conn = new mysqli("localhost", "root", "", "barangay_health");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
