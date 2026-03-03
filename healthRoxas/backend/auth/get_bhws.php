<?php
$conn = new mysqli("localhost", "root", "", "barangay_health");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$check = $conn->query("SELECT COUNT(*) as count FROM users");
$row = $check->fetch_assoc();

if ($row['count'] == 0) {
    $admin_password = password_hash('12345', PASSWORD_DEFAULT);
    $admin_query = "INSERT INTO users (firstname, lastname, username, password, email, phone, gender, age, barangay, position, role, status, created_at) 
    VALUES ('Admin', 'User', 'admin', '$admin_password', 'admin@barangay.gov', '09123456789', 'Male', 35, 'Main', 'Administrator', 'admin', 'active', NOW())";
    $conn->query($admin_query);

    $bhw_users = [
        ['Maria', 'Santos', 'maria_santos', '09112345678', 'maria@barangay.gov', 'Female', 28, 'San Jose'],
        ['Juan', 'Dela Cruz', 'juan_delacruz', '09123456790', 'juan@barangay.gov', 'Male', 32, 'San Jose'],
        ['Anna', 'Rivera', 'anna_rivera', '09145678901', 'anna@barangay.gov', 'Female', 26, 'Santa Rosa'],
    ];

    foreach ($bhw_users as $bhw) {
        $firstname = $bhw[0];
        $lastname = $bhw[1];
        $username = $bhw[2];
        $phone = $bhw[3];
        $email = $bhw[4];
        $gender = $bhw[5];
        $age = $bhw[6];
        $barangay = $bhw[7];
        
        $password = password_hash('12345', PASSWORD_DEFAULT);
        
        $bhw_query = "INSERT INTO users (firstname, lastname, username, password, email, phone, gender, age, barangay, position, role, status, created_at) 
        VALUES ('$firstname', '$lastname', '$username', '$password', '$email', '$phone', '$gender', $age, '$barangay', 'BHW', 'bhw', 'active', NOW())";
        
        $conn->query($bhw_query);
    }

    echo "✅ Users setup complete!";
} else {
    echo "⚠️ Users already exist";
}

$conn->close();
?>  