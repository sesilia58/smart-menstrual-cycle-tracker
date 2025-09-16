<?php
require_once 'db_connect.php';

// Set your desired admin username and password here:
$username = 'admin'; // Change as needed
$password = 'admin123'; // Change as needed

// Check if admin already exists
$stmt = $conn->prepare('SELECT id FROM admin WHERE username = ?');
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "Admin user already exists.";
} else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('INSERT INTO admin (username, password_hash) VALUES (?, ?)');
    $stmt->bind_param('ss', $username, $hash);
    if ($stmt->execute()) {
        echo "Admin user created successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
$stmt->close();
$conn->close();
?> 