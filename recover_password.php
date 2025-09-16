<?php
require 'db_connect.php';
$message = '';
$show_link = false;
$reset_link = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if ($email) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($user_id);
            $stmt->fetch();
            // Generate a secure token
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour expiry
            // Store token in a new table (create if not exists)
            $conn->query("CREATE TABLE IF NOT EXISTS password_resets (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, token VARCHAR(64) NOT NULL, expires_at DATETIME NOT NULL, used BOOLEAN DEFAULT 0, FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE)");
            // Remove old tokens for this user
            $del = $conn->prepare('DELETE FROM password_resets WHERE user_id = ?');
            $del->bind_param('i', $user_id);
            $del->execute();
            $del->close();
            // Insert new token
            $ins = $conn->prepare('INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)');
            $ins->bind_param('iss', $user_id, $token, $expires);
            $ins->execute();
            $ins->close();
            // For now, show the reset link (in production, send by email)
            $reset_link = 'reset_password.php?token=' . urlencode($token);
            $show_link = true;
            $message = 'A password reset link has been generated.';
        } else {
            $message = 'If this email is registered, you will receive a password reset link.';
        }
        $stmt->close();
    } else {
        $message = 'Please enter your email address.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Recovery</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f7f9; }
        .container { max-width: 400px; margin: 60px auto; background: #fff; border-radius: 10px; box-shadow: 0 2px 12px #0001; padding: 2rem; }
        h2 { color: #e94057; margin-bottom: 1.2rem; }
        label { display: block; margin-bottom: 0.7rem; font-weight: 600; }
        input[type="email"] { width: 100%; padding: 0.7rem; border-radius: 6px; border: 1px solid #ccc; margin-bottom: 1.2rem; }
        button { background: #e94057; color: #fff; border: none; border-radius: 6px; padding: 0.7rem 1.2rem; font-size: 1rem; font-weight: 600; cursor: pointer; width: 100%; }
        button:hover { background: #d62e48; }
        .message { margin-top: 1rem; color: #1976d2; font-weight: 600; }
        .back-link { display: block; margin-top: 1.5rem; text-align: center; color: #e94057; text-decoration: none; }
        .reset-link { margin-top: 1rem; word-break: break-all; color: #b00; font-size: 0.95em; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Password Recovery</h2>
        <form method="post" action="">
            <label for="email">Enter your email address:</label>
            <input type="email" name="email" id="email" required placeholder="you@example.com">
            <button type="submit">Send Reset Link</button>
        </form>
        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <?php if ($show_link): ?>
            <div class="reset-link">Reset link (for testing): <a href="<?php echo htmlspecialchars($reset_link); ?>"><?php echo htmlspecialchars($reset_link); ?></a></div>
        <?php endif; ?>
        <a href="login.html" class="back-link">Back to Login</a>
    </div>
</body>
</html> 