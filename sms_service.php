<?php
/**
 * SMS Service Class for Menstrual Cycle Tracker
 * Uses Twilio API for sending SMS messages
 */

class SMSService {
    private $account_sid;
    private $auth_token;
    private $twilio_number;
    private $client;
    
    public function __construct() {
        // Twilio credentials - you'll need to set these up
        $this->account_sid = 'YOUR_TWILIO_ACCOUNT_SID';
        $this->auth_token = 'YOUR_TWILIO_AUTH_TOKEN';
        $this->twilio_number = 'YOUR_TWILIO_PHONE_NUMBER';
        
        // Initialize Twilio client
        require_once 'vendor/autoload.php'; // Make sure to install Twilio via Composer
        $this->client = new Twilio\Rest\Client($this->account_sid, $this->auth_token);
    }
    
    /**
     * Send SMS message
     * @param string $to_phone_number
     * @param string $message
     * @return bool
     */
    public function sendSMS($to_phone_number, $message) {
        try {
            // Format phone number (ensure it starts with +)
            $formatted_number = $this->formatPhoneNumber($to_phone_number);
            
            // Send message via Twilio
            $message = $this->client->messages->create(
                $formatted_number,
                [
                    'from' => $this->twilio_number,
                    'body' => $message
                ]
            );
            
            return true;
        } catch (Exception $e) {
            error_log("SMS sending failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Format phone number for international format
     * @param string $phone_number
     * @return string
     */
    private function formatPhoneNumber($phone_number) {
        // Remove all non-digit characters
        $cleaned = preg_replace('/[^0-9]/', '', $phone_number);
        
        // If it doesn't start with +, assume it's a local number and add country code
        // You may need to adjust this based on your target country
        if (strlen($cleaned) == 10) {
            // US number format
            return '+1' . $cleaned;
        } elseif (strlen($cleaned) == 11 && substr($cleaned, 0, 1) == '1') {
            // US number with country code
            return '+' . $cleaned;
        } elseif (strlen($cleaned) == 12 && substr($cleaned, 0, 2) == '27') {
            // South African number
            return '+' . $cleaned;
        } else {
            // Assume it's already in international format
            return '+' . $cleaned;
        }
    }
    
    /**
     * Send period reminder SMS
     * @param string $username
     * @param string $phone_number
     * @param string $reminder_date
     * @return bool
     */
    public function sendPeriodReminder($username, $phone_number, $reminder_date) {
        $message = "Hi {$username}! Your period is expected to start on {$reminder_date}. " .
                   "Don't forget to track your symptoms and stay prepared. " .
                   "Take care! 💕";
        
        return $this->sendSMS($phone_number, $message);
    }
    
    /**
     * Send custom reminder SMS
     * @param string $username
     * @param string $phone_number
     * @param string $message
     * @return bool
     */
    public function sendCustomReminder($username, $phone_number, $message) {
        $full_message = "Hi {$username}! Reminder: {$message}";
        return $this->sendSMS($phone_number, $full_message);
    }
}

/**
 * Alternative SMS service using local SMS gateway (for testing/development)
 * This can be used if you don't want to use Twilio initially
 */
class LocalSMSService {
    
    public function sendSMS($to_phone_number, $message) {
        // For development/testing, just log the message
        $log_entry = date('Y-m-d H:i:s') . " - SMS to {$to_phone_number}: {$message}\n";
        file_put_contents('sms_log.txt', $log_entry, FILE_APPEND);
        
        // In production, you would integrate with your local SMS gateway here
        // Example: HTTP request to SMS gateway API
        
        return true;
    }
    
    public function sendPeriodReminder($username, $phone_number, $reminder_date) {
        $message = "Hi {$username}! Your period is expected to start on {$reminder_date}. " .
                   "Don't forget to track your symptoms and stay prepared. " .
                   "Take care! 💕";
        
        return $this->sendSMS($phone_number, $message);
    }
    
    public function sendCustomReminder($username, $phone_number, $message) {
        $full_message = "Hi {$username}! Reminder: {$message}";
        return $this->sendSMS($phone_number, $full_message);
    }
}
?> 