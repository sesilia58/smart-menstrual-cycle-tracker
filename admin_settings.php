<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
require_once 'db_connect.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newpass = $_POST['new_password'];
    $confirmpass = $_POST['confirm_password'];
    if ($newpass === $confirmpass && strlen($newpass) >= 6) {
        $hash = password_hash($newpass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('UPDATE admin SET password_hash = ? WHERE id = ?');
        $stmt->bind_param('si', $hash, $_SESSION['admin_id']);
        $stmt->execute();
        $message = 'Password updated successfully!';
    } else {
        $message = 'Passwords do not match or are too short.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Settings</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #fff0f5; }
    .container { max-width: 400px; margin: 60px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 12px #d6338420; padding: 32px 24px; position: relative; }
    h2 { color: #d63384; margin-bottom: 24px; }
    label { display: block; margin-bottom: 8px; color: #333; }
    input[type="password"] { width: 100%; padding: 10px; margin-bottom: 18px; border: 1px solid #ccc; border-radius: 6px; }
    button { width: 100%; background: #d63384; color: #fff; border: none; border-radius: 6px; padding: 12px; font-size: 1rem; cursor: pointer; }
    button:hover { background: #c12e78; }
    .msg { color: #d63384; text-align: center; margin-bottom: 12px; }
    .back { color: #d63384; text-decoration: underline; }
    .close-btn { position: absolute; top: 15px; right: 20px; font-size: 24px; color: #d63384; text-decoration: none; font-weight: bold; cursor: pointer; }
    .close-btn:hover { color: #c12e78; }
  </style>
</head>
<body>
  <div class="container">
    <a href="page.html" class="close-btn">&times;</a>
    <a href="admin_dashboard.php" class="back">&larr; Back to Dashboard</a>
    <h2>Change Password</h2>
    <?php if ($message): ?>
      <div class="msg"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="post">
      <label for="new_password">New Password</label>
      <input type="password" id="new_password" name="new_password" required minlength="6">
      <label for="confirm_password">Confirm Password</label>
      <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
      <button type="submit">Update Password</button>
    </form>
  </div>
</body>
</html> 