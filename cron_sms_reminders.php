<?php
/**
 * Cron job script for SMS reminders
 * Set this up to run daily via cron job
 * Example cron entry: 0 9 * * * /usr/bin/php /path/to/your/project/cron_sms_reminders.php
 */

// Set timezone
date_default_timezone_set('UTC');

// Log file for tracking
$log_file = 'sms_cron.log';

function log_message($message) {
    global $log_file;
    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "[{$timestamp}] {$message}\n";
    file_put_contents($log_file, $log_entry, FILE_APPEND);
    echo $log_entry;
}

log_message("Starting SMS reminder cron job");

try {
    // Include the auto reminders script
    require_once 'auto_reminders_sms.php';
    log_message("SMS reminder job completed successfully");
} catch (Exception $e) {
    log_message("Error in SMS reminder job: " . $e->getMessage());
    exit(1);
}

log_message("SMS reminder cron job finished");
?> 