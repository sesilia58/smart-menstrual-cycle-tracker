<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #fff0f5; }
    .dashboard { max-width: 700px; margin: 60px auto; background: #fff; border-radius: 14px; box-shadow: 0 2px 16px #d6338420; padding: 36px 32px; position: relative; }
    h2 { color: #d63384; margin-bottom: 18px; }
    .nav { margin: 32px 0; display: flex; gap: 24px; }
    .nav a { background: #d63384; color: #fff; padding: 14px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: background 0.2s; }
    .nav a:hover { background: #c12e78; }
    .logout { float: right; color: #d63384; text-decoration: underline; font-size: 1rem; }
    .close-btn { position: absolute; top: 15px; right: 20px; font-size: 24px; color: #d63384; text-decoration: none; font-weight: bold; cursor: pointer; }
    .close-btn:hover { color: #c12e78; }
  </style>
</head>
<body>
  <div class="dashboard">
    <a href="page.html" class="close-btn">&times;</a>
    <a href="admin_logout.php" class="logout">Logout</a>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h2>
    <div class="nav">
      <a href="admin_users.php">User Management</a>
      <a href="admin_logs.php">Logs & Reminders</a>
      <a href="admin_settings.php">Settings</a>
    </div>
    <p>Use the links above to manage users, view logs, or change settings.</p>
  </div>
</body>
</html> 