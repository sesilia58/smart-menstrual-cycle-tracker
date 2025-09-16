<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
require_once 'db_connect.php';

// Handle delete
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    header('Location: admin_users.php');
    exit();
}

$result = $conn->query('SELECT id, username, email, created_at FROM users ORDER BY created_at DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Management</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #fff0f5; }
    .container { max-width: 800px; margin: 50px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 12px #d6338420; padding: 32px 24px; position: relative; }
    h2 { color: #d63384; margin-bottom: 24px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
    th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
    th { background: #fff0f5; color: #d63384; }
    .delete-btn { color: #fff; background: #d63384; border: none; border-radius: 6px; padding: 6px 16px; cursor: pointer; }
    .delete-btn:hover { background: #c12e78; }
    .back { color: #d63384; text-decoration: underline; }
    .close-btn { position: absolute; top: 15px; right: 20px; font-size: 24px; color: #d63384; text-decoration: none; font-weight: bold; cursor: pointer; }
    .close-btn:hover { color: #c12e78; }
  </style>
</head>
<body>
  <div class="container">
    <a href="page.html" class="close-btn">&times;</a>
    <a href="admin_dashboard.php" class="back">&larr; Back to Dashboard</a>
    <h2>User Management</h2>
    <table>
      <tr><th>ID</th><th>Username</th><th>Email</th><th>Registered</th><th>Action</th></tr>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['username']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo $row['created_at']; ?></td>
        <td>
          <form method="get" action="admin_users.php" style="display:inline;">
            <input type="hidden" name="delete" value="<?php echo $row['id']; ?>">
            <button type="submit" class="delete-btn" onclick="return confirm('Delete this user?');">Delete</button>
          </form>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html> 