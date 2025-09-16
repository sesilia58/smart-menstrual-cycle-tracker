<?php
header('Content-Type: application/json');
require 'db_connect.php';

$user_id = intval($_POST['user_id'] ?? 0);
$log_date = $_POST['log_date'] ?? '';
$period = isset($_POST['period']) ? intval($_POST['period']) : 0;
$flow = $_POST['flow'] ?? null;
$symptoms = $_POST['symptoms'] ?? [];
if (!is_array($symptoms)) $symptoms = [];

if (!$user_id || !$log_date) {
    echo json_encode(['success' => false, 'message' => 'Missing user or date.']);
    exit;
}

// Insert or update cycle_logs
$stmt = $conn->prepare('INSERT INTO cycle_logs (user_id, log_date, period, flow) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE period=VALUES(period), flow=VALUES(flow)');
$stmt->bind_param('isis', $user_id, $log_date, $period, $flow);
if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Failed to log period.']);
    exit;
}
$log_id = $conn->insert_id;
if ($log_id == 0) {
    // If updated, get the existing log id
    $stmt2 = $conn->prepare('SELECT id FROM cycle_logs WHERE user_id=? AND log_date=?');
    $stmt2->bind_param('is', $user_id, $log_date);
    $stmt2->execute();
    $stmt2->bind_result($log_id);
    $stmt2->fetch();
    $stmt2->close();
}
$stmt->close();

// Remove old symptoms
$conn->query("DELETE FROM cycle_log_symptoms WHERE log_id = $log_id");

// Insert new symptoms
if (!empty($symptoms)) {
    $symptom_ids = [];
    $in = str_repeat('?,', count($symptoms) - 1) . '?';
    $types = str_repeat('s', count($symptoms));
    $stmt = $conn->prepare("SELECT id FROM symptoms WHERE name IN ($in)");
    $stmt->bind_param($types, ...$symptoms);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $symptom_ids[] = $row['id'];
    }
    $stmt->close();
    foreach ($symptom_ids as $sid) {
        $conn->query("INSERT INTO cycle_log_symptoms (log_id, symptom_id) VALUES ($log_id, $sid)");
    }
}

echo json_encode(['success' => true, 'message' => 'Log saved.']);
$conn->close();
?> 