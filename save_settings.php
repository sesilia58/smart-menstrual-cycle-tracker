<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$user_id = $_SESSION['user_id'];
$cycle_length = isset($_POST['cycle_length']) ? intval($_POST['cycle_length']) : 28;
$period_length = isset($_POST['period_length']) ? intval($_POST['period_length']) : 5;

// Handle first period date from manual input
$first_period_date = null;
if (isset($_POST['first_period_day']) && isset($_POST['first_period_month']) && isset($_POST['first_period_year'])) {
    $day = intval($_POST['first_period_day']);
    $month = intval($_POST['first_period_month']);
    $year = intval($_POST['first_period_year']);
    
    // Validate the date
    if ($day >= 1 && $day <= 31 && $month >= 1 && $month <= 12 && $year >= 2000 && $year <= 2030) {
        // Format the date as YYYY-MM-DD
        $first_period_date = sprintf('%04d-%02d-%02d', $year, $month, $day);
        
        // Validate that it's a real date
        if (checkdate($month, $day, $year)) {
            // Date is valid
        } else {
            $first_period_date = null; // Invalid date
        }
    }
}

// Update user settings with all information
$stmt = $conn->prepare("INSERT INTO user_settings (user_id, cycle_length, period_length, first_period_date) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE cycle_length=VALUES(cycle_length), period_length=VALUES(period_length), first_period_date=VALUES(first_period_date)");
$stmt->bind_param('iiis', $user_id, $cycle_length, $period_length, $first_period_date);
$stmt->execute();
$stmt->close();

// Redirect back with success message
$redirect_url = 'Today.php?settings=1';
if ($first_period_date) {
    $redirect_url .= '&date_set=1';
}
header('Location: ' . $redirect_url);
exit;
?>