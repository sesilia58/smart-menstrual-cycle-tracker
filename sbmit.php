<?php
// 1. Database connection
$host = "localhost";           // Database host
$username = "root";            // Your DB username
$password = "";                // Your DB password
$db_name = "menstrual_cycle";    // Replace with your actual database name

$conn = new mysqli($host, $username, $password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fetch values from the form safely
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 3. Check if passwords match
    if ($password !== $confirm_password) {
        echo "❌ Passwords do not match.";
        exit;
    }
}
    // 4. Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 5. Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "❌ Email already registered.";
        exit;
    }
    $check->close();
