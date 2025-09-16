<?php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: admin_dashboard.php');
    exit();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'db_connect.php';
    
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare('SELECT id, password_hash FROM admin WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($admin_id, $password_hash);
        $stmt->fetch();
        if (password_verify($password, $password_hash)) {
            $_SESSION['admin_id'] = $admin_id;
            $_SESSION['admin_username'] = $username;
            header('Location: admin_dashboard.php');
            exit();
        }
    }
    // Invalid login - set error flag
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #fff0f5; }
    .login-container { max-width: 350px; margin: 80px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 12px #d6338420; padding: 32px 24px; position: relative; }
    h2 { color: #d63384; text-align: center; margin-bottom: 24px; }
    label { display: block; margin-bottom: 8px; color: #333; }
    input[type="text"], input[type="password"] { width: 100%; padding: 10px; margin-bottom: 18px; border: 1px solid #ccc; border-radius: 6px; }
    button { width: 100%; background: #d63384; color: #fff; border: none; border-radius: 6px; padding: 12px; font-size: 1rem; cursor: pointer; }
    button:hover { background: #c12e78; }
    .error { color: #c12e78; text-align: center; margin-bottom: 12px; }
    .close-btn { position: absolute; top: 15px; right: 20px; font-size: 24px; color: #d63384; text-decoration: none; font-weight: bold; cursor: pointer; }
    .close-btn:hover { color: #c12e78; }
  </style>
</head>
<body>
  <div class="login-container">
    <a href="page.html" class="close-btn">&times;</a>
    <h2>Admin Login</h2>
    <form method="post">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required>
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
      <button type="submit">Login</button>
    </form>
    <?php if (isset($error)): ?>
      <div class="error">Invalid username or password.</div>
    <?php endif; ?>
  </div>
</body>
</html> 