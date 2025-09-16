<?php
require_once 'db_connect.php';

// Get all users and their settings
$users = $conn->query('SELECT u.id, u.username, us.cycle_length, us.period_length, us.first_period_date FROM users u LEFT JOIN user_settings us ON u.id = us.user_id');
$today = new DateTime();
$todayStr = $today->format('Y-m-d');

while ($user = $users->fetch_assoc()) {
    $user_id = $user['id'];
    $cycle_length = $user['cycle_length'] ?: 28;
    $period_length = $user['period_length'] ?: 5;
    $first_period_date = $user['first_period_date'];
    if (!$first_period_date) continue;

    // Find the most recent period log
    $stmt = $conn->prepare('SELECT log_date FROM cycle_logs WHERE user_id = ? AND period = 1 AND log_date <= ? ORDER BY log_date DESC LIMIT 1');
    $stmt->bind_param('is', $user_id, $todayStr);
    $stmt->execute();
    $stmt->bind_result($periodStartDate);
    $stmt->fetch();
    $stmt->close();
    if (!$periodStartDate) {
        $periodStartDate = $first_period_date;
    }
    $periodStart = new DateTime($periodStartDate);
    $diff = $periodStart->diff($today)->days;
    $cycles_since = floor($diff / $cycle_length);
    $next_period = clone $periodStart;
    $next_period->modify('+' . ($cycles_since + 1) * $cycle_length . ' days');
    $days_to_next = (int)$today->diff($next_period)->format('%r%a');
    if ($days_to_next == 2) {
        // Check if reminder already exists for this user and date
        $reminder_date = $next_period->format('Y-m-d');
        $check = $conn->prepare('SELECT id FROM reminders WHERE user_id = ? AND reminder_date = ? AND message = ?');
        $msg = 'period in 2 days';
        $check->bind_param('iss', $user_id, $reminder_date, $msg);
        $check->execute();
        $check->store_result();
        if ($check->num_rows == 0) {
            $ins = $conn->prepare('INSERT INTO reminders (user_id, reminder_date, message) VALUES (?, ?, ?)');
            $ins->bind_param('iss', $user_id, $reminder_date, $msg);
            $ins->execute();
            $ins->close();
        }
        $check->close();
    }
}
echo "Automated reminders inserted."; 