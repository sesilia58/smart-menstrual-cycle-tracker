<?php
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone_number = trim($_POST['phone_number'] ?? '');

    if (!$name || !$email || !$password || !$confirm_password) {
        header('Location: registration.html?error=All fields are required.');
        exit;
    }
    if ($password !== $confirm_password) {
        header('Location: registration.html?error=Passwords do not match.');
        exit;
    }
    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $check->close();
        header('Location: registration.html?error=Email already registered.');
        exit;
    }
    $check->close();
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, phone_number, password_hash) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone_number, $hashed_password);
    if ($stmt->execute()) {
        $stmt->close();
        header('Location: login.html?success=1');
        exit;
    } else {
        $stmt->close();
        header('Location: registration.html?error=Registration failed.');
        exit;
    }
}
header('Location: registration.html');
exit;
?> 