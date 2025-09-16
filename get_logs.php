<?php
header('Content-Type: application/json');
require 'db_connect.php';

$user_id = intval($_GET['user_id'] ?? 0);
if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'Missing user id.']);
    exit;
}

$sql = 'SELECT l.id, l.log_date, l.period, l.flow, GROUP_CONCAT(s.name) as symptoms
        FROM cycle_logs l
        LEFT JOIN cycle_log_symptoms cls ON l.id = cls.log_id
        LEFT JOIN symptoms s ON cls.symptom_id = s.id
        WHERE l.user_id = ?
        GROUP BY l.id, l.log_date, l.period, l.flow
        ORDER BY l.log_date DESC';
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$logs = [];
while ($row = $result->fetch_assoc()) {
    $row['symptoms'] = $row['symptoms'] ? explode(',', $row['symptoms']) : [];
    $logs[] = $row;
}
echo json_encode(['success' => true, 'logs' => $logs]);
$stmt->close();
$conn->close();
?> 