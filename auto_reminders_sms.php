<?php
require_once 'db_connect.php';
require_once 'sms_service.php';

// Use LocalSMSService for development/testing
// Change to SMSService when you have Twilio credentials
$sms_service = new LocalSMSService();

// Get all users and their settings
$users = $conn->query('SELECT u.id, u.username, u.phone_number, u.sms_enabled, us.cycle_length, us.period_length, us.first_period_date FROM users u LEFT JOIN user_settings us ON u.id = us.user_id');
$today = new DateTime();
$todayStr = $today->format('Y-m-d');

$reminders_created = 0;
$sms_sent = 0;

while ($user = $users->fetch_assoc()) {
    $user_id = $user['id'];
    $username = $user['username'];
    $phone_number = $user['phone_number'];
    $sms_enabled = $user['sms_enabled'];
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
    
    // Create reminder 2 days before expected period
    if ($days_to_next == 2) {
        $reminder_date = $next_period->format('Y-m-d');
        $message = 'period in 2 days';
        
        // Check if reminder already exists for this user and date
        $check = $conn->prepare('SELECT id FROM reminders WHERE user_id = ? AND reminder_date = ? AND message = ?');
        $check->bind_param('iss', $user_id, $reminder_date, $message);
        $check->execute();
        $check->store_result();
        
        if ($check->num_rows == 0) {
            // Insert reminder
            $ins = $conn->prepare('INSERT INTO reminders (user_id, reminder_date, message) VALUES (?, ?, ?)');
            $ins->bind_param('iss', $user_id, $reminder_date, $message);
            $ins->execute();
            $ins->close();
            $reminders_created++;
            
            // Send SMS if enabled and phone number exists
            if ($sms_enabled && $phone_number) {
                $sms_success = $sms_service->sendPeriodReminder($username, $phone_number, $reminder_date);
                if ($sms_success) {
                    $sms_sent++;
                }
            }
        }
        $check->close();
    }
    
    // Send SMS for reminders that are due today
    $due_reminders = $conn->prepare('SELECT id, message FROM reminders WHERE user_id = ? AND reminder_date = ? AND sent = 0');
    $due_reminders->bind_param('is', $user_id, $todayStr);
    $due_reminders->execute();
    $due_reminders->bind_result($reminder_id, $reminder_message);
    
    while ($due_reminders->fetch()) {
        if ($sms_enabled && $phone_number) {
            $sms_success = $sms_service->sendCustomReminder($username, $phone_number, $reminder_message);
            if ($sms_success) {
                // Mark reminder as sent
                $update = $conn->prepare('UPDATE reminders SET sent = 1 WHERE id = ?');
                $update->bind_param('i', $reminder_id);
                $update->execute();
                $update->close();
                $sms_sent++;
            }
        }
    }
    $due_reminders->close();
}

echo "Automated reminders completed.\n";
echo "Reminders created: {$reminders_created}\n";
echo "SMS messages sent: {$sms_sent}\n";
?> 