<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}

require_once 'db_connect.php';

$user_id = $_SESSION['user_id'];
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone_number = trim($_POST['phone_number'] ?? '');
    $sms_enabled = isset($_POST['sms_enabled']) ? 1 : 0;
    
    // Update user's SMS settings
    $stmt = $conn->prepare('UPDATE users SET phone_number = ?, sms_enabled = ? WHERE id = ?');
    $stmt->bind_param('sii', $phone_number, $sms_enabled, $user_id);
    
    if ($stmt->execute()) {
        $message = 'SMS settings updated successfully!';
    } else {
        $message = 'Error updating SMS settings.';
    }
    $stmt->close();
}

// Get current user settings
$stmt = $conn->prepare('SELECT username, phone_number, sms_enabled FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($username, $phone_number, $sms_enabled);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMS Settings | Smart Menstrual Tracker</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fab 50%, #ffb3c1 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        h1 {
            color: #d63384;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
        }
        
        input[type="tel"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        input[type="tel"]:focus {
            outline: none;
            border-color: #ff6b9d;
            box-shadow: 0 0 0 3px rgba(255, 107, 157, 0.1);
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: #ff6b9d;
        }
        
        .btn {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fab 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: transform 0.2s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .message {
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: #ff6b9d;
            text-decoration: none;
            font-weight: 600;
        }
        
        .info-box {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .info-box h3 {
            margin-top: 0;
            color: #495057;
            font-size: 16px;
        }
        
        .info-box p {
            margin: 5px 0;
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📱 SMS Settings</h1>
        
        <?php if ($message): ?>
            <div class="message success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <div class="info-box">
            <h3>About SMS Reminders</h3>
            <p>• Receive automatic reminders 2 days before your expected period</p>
            <p>• Get notified about custom reminders you set</p>
            <p>• Standard SMS rates may apply</p>
        </div>
        
        <form method="POST">
            <div class="form-group">
                <label for="phone_number">Phone Number:</label>
                <input type="tel" id="phone_number" name="phone_number" 
                       value="<?php echo htmlspecialchars($phone_number ?? ''); ?>" 
                       placeholder="+1234567890" 
                       pattern="[\+]?[0-9\s\-\(\)]+">
            </div>
            
            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="sms_enabled" name="sms_enabled" 
                           <?php echo ($sms_enabled ?? false) ? 'checked' : ''; ?>>
                    <label for="sms_enabled">Enable SMS reminders</label>
                </div>
            </div>
            
            <button type="submit" class="btn">Save Settings</button>
        </form>
        
        <div class="back-link">
            <a href="index.php">&larr; Back to Dashboard</a>
        </div>
    </div>
</body>
</html> 