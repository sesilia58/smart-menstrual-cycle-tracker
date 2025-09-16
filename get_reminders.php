<?php
header('Content-Type: application/json');
require 'db_connect.php';

$user_id = intval($_GET['user_id'] ?? 0);
if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'Missing user id.']);
    exit;
}

$sql = 'SELECT id, reminder_date, message, sent FROM reminders WHERE user_id = ? ORDER BY reminder_date DESC';
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$reminders = [];
while ($row = $result->fetch_assoc()) {
    $reminders[] = $row;
}
echo json_encode(['success' => true, 'reminders' => $reminders]);
$stmt->close();
$conn->close();
?> 