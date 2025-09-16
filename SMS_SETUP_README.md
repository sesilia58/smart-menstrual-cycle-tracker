# SMS Reminder System Setup Guide

This guide will help you set up automatic SMS reminders for your menstrual cycle tracking application.

## Features Added

- ✅ Phone number collection during registration
- ✅ SMS settings management page
- ✅ Automatic period reminders (2 days before expected period)
- ✅ Custom reminder SMS notifications
- ✅ Twilio integration for SMS sending
- ✅ Local SMS service for testing/development
- ✅ Cron job automation
- ✅ SMS logging and tracking

## Database Changes

The following changes have been made to your database:

```sql
-- Add phone number and SMS settings to users table
ALTER TABLE users 
ADD COLUMN phone_number VARCHAR(20) DEFAULT NULL,
ADD COLUMN sms_enabled BOOLEAN DEFAULT TRUE;
```

## Setup Instructions

### 1. Database Setup

Run the following SQL command to add the new fields to your users table:

```sql
ALTER TABLE users 
ADD COLUMN phone_number VARCHAR(20) DEFAULT NULL,
ADD COLUMN sms_enabled BOOLEAN DEFAULT TRUE;
```

### 2. Install Dependencies (Optional - for Twilio)

If you want to use Twilio for SMS sending:

```bash
# Install Composer (if not already installed)
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

# Install Twilio SDK
composer install
```

### 3. Configure SMS Service

Edit `sms_service.php` and update the Twilio credentials:

```php
$this->account_sid = 'YOUR_TWILIO_ACCOUNT_SID';
$this->auth_token = 'YOUR_TWILIO_AUTH_TOKEN';
$this->twilio_number = 'YOUR_TWILIO_PHONE_NUMBER';
```

**For Development/Testing:**
The system includes a `LocalSMSService` class that logs SMS messages to `sms_log.txt` instead of sending them. This is perfect for testing without incurring SMS costs.

### 4. Set Up Cron Job

To automate SMS reminders, set up a cron job to run daily:

```bash
# Edit crontab
crontab -e

# Add this line to run SMS reminders daily at 9 AM
0 9 * * * /usr/bin/php /path/to/your/project/cron_sms_reminders.php
```

**Windows Task Scheduler:**
If you're on Windows, create a scheduled task to run `cron_sms_reminders.php` daily.

### 5. Test the System

1. **Test Registration:** Register a new user with a phone number
2. **Test Settings:** Visit `sms_settings.php` to manage SMS preferences
3. **Test Manual Reminders:** Run `auto_reminders_sms.php` manually to test
4. **Check Logs:** Monitor `sms_log.txt` and `sms_cron.log` for activity

## Files Created/Modified

### New Files:
- `sms_service.php` - SMS service classes
- `auto_reminders_sms.php` - Enhanced auto reminders with SMS
- `cron_sms_reminders.php` - Cron job script
- `sms_settings.php` - SMS settings management page
- `composer.json` - Dependency management
- `SMS_SETUP_README.md` - This guide

### Modified Files:
- `database.sql` - Added phone_number and sms_enabled fields
- `registration.html` - Added phone number field
- `register.php` - Handle phone number during registration

## SMS Service Options

### Option 1: Twilio (Recommended for Production)
- Professional SMS service
- Global coverage
- Reliable delivery
- Pay-per-message pricing

### Option 2: Local SMS Gateway
- Use your local SMS provider
- Modify `LocalSMSService` class
- Often cheaper for local numbers

### Option 3: Development Mode
- Uses `LocalSMSService`
- Logs messages to file
- No SMS costs
- Perfect for testing

## Message Templates

The system includes these SMS message templates:

**Period Reminder:**
```
Hi [Username]! Your period is expected to start on [Date]. 
Don't forget to track your symptoms and stay prepared. 
Take care! 💕
```

**Custom Reminder:**
```
Hi [Username]! Reminder: [Custom Message]
```

## Troubleshooting

### Common Issues:

1. **SMS not sending:**
   - Check Twilio credentials
   - Verify phone number format
   - Check SMS logs

2. **Cron job not running:**
   - Verify cron job syntax
   - Check file permissions
   - Monitor cron logs

3. **Database errors:**
   - Ensure database changes are applied
   - Check database connection
   - Verify table structure

### Log Files:
- `sms_log.txt` - SMS message logs
- `sms_cron.log` - Cron job execution logs

## Security Considerations

1. **Phone Number Validation:** Implement proper phone number validation
2. **Rate Limiting:** Consider implementing SMS rate limiting
3. **Opt-out Mechanism:** Provide easy way to disable SMS
4. **Data Privacy:** Ensure phone numbers are stored securely

## Cost Considerations

- **Twilio:** ~$0.0075 per SMS (US numbers)
- **Local Gateway:** Varies by provider
- **Development:** Free (logging only)

## Support

For issues or questions:
1. Check the log files
2. Verify all setup steps
3. Test with development mode first
4. Contact your SMS provider for delivery issues

## Next Steps

1. Set up Twilio account (if using Twilio)
2. Configure cron job
3. Test with development mode
4. Monitor SMS delivery rates
5. Implement additional features (custom message templates, timing preferences, etc.) 