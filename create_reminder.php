<?php
header('Content-Type: application/json');
require 'db_connect.php';

$user_id = intval($_POST['user_id'] ?? 0);
$reminder_date = $_POST['reminder_date'] ?? '';
$message = trim($_POST['message'] ?? '');
if (!$user_id || !$reminder_date || !$message) {
    echo json_encode(['success' => false, 'message' => 'Missing fields.']);
    exit;
}

$stmt = $conn->prepare('INSERT INTO reminders (user_id, reminder_date, message) VALUES (?, ?, ?)');
$stmt->bind_param('iss', $user_id, $reminder_date, $message);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Reminder created.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to create reminder.']);
}
$stmt->close();
$conn->close();
?> 