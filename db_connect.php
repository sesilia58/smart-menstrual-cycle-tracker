<?php
// Database connection for Menstrual Cycle Tracker
$host = 'localhost';
$user = 'root';
$password = '';
$db = 'menstrual_cycle';

$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?> 