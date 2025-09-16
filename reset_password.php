<?php
require 'db_connect.php';
$token = $_GET['token'] ?? '';
$message = '';
$show_form = false;
if ($token) {
    $stmt = $conn->prepare('SELECT user_id, expires_at, used FROM password_resets WHERE token = ?');
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $expires_at, $used);
        $stmt->fetch();
        if ($used) {
            $message = 'This reset link has already been used.';
        } elseif (strtotime($expires_at) < time()) {
            $message = 'This reset link has expired.';
        } else {
            $show_form = true;
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $new_password = $_POST['password'] ?? '';
                $confirm_password = $_POST['confirm_password'] ?? '';
                if (strlen($new_password) < 6) {
                    $message = 'Password must be at least 6 characters.';
                } elseif ($new_password !== $confirm_password) {
                    $message = 'Passwords do not match.';
                } else {
                    $hash = password_hash($new_password, PASSWORD_DEFAULT);
                    $upd = $conn->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
                    $upd->bind_param('si', $hash, $user_id);
                    $upd->execute();
                    $upd->close();
                    $mark = $conn->prepare('UPDATE password_resets SET used = 1 WHERE token = ?');
                    $mark->bind_param('s', $token);
                    $mark->execute();
                    $mark->close();
                    $message = 'Your password has been reset. <a href="login.html">Login</a>';
                    $show_form = false;
                }
            }
        }
    } else {
        $message = 'Invalid or expired reset link.';
    }
    $stmt->close();
} else {
    $message = 'No reset token provided.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f7f9; }
        .container { max-width: 400px; margin: 60px auto; background: #fff; border-radius: 10px; box-shadow: 0 2px 12px #0001; padding: 2rem; }
        h2 { color: #e94057; margin-bottom: 1.2rem; }
        label { display: block; margin-bottom: 0.7rem; font-weight: 600; }
        input[type="password"] { width: 100%; padding: 0.7rem; border-radius: 6px; border: 1px solid #ccc; margin-bottom: 1.2rem; }
        button { background: #e94057; color: #fff; border: none; border-radius: 6px; padding: 0.7rem 1.2rem; font-size: 1rem; font-weight: 600; cursor: pointer; width: 100%; }
        button:hover { background: #d62e48; }
        .message { margin-top: 1rem; color: #1976d2; font-weight: 600; }
        .back-link { display: block; margin-top: 1.5rem; text-align: center; color: #e94057; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reset Password</h2>
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($show_form): ?>
        <form method="post">
            <label for="password">New Password:</label>
            <input type="password" name="password" id="password" required minlength="6" placeholder="New password">
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" name="confirm_password" id="confirm_password" required minlength="6" placeholder="Confirm password">
            <button type="submit">Reset Password</button>
        </form>
        <?php endif; ?>
        <a href="login.html" class="back-link">Back to Login</a>
    </div>
</body>
</html> 