<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}
require_once 'db_connect.php';

// Fetch users for dropdowns
$users = $conn->query('SELECT id, username, phone_number FROM users ORDER BY username');
$user_options = '';
$all_users = array(); // Store all users for later use
while ($u = $users->fetch_assoc()) {
    $user_options .= '<option value="' . $u['id'] . '">' . htmlspecialchars($u['username']) . '</option>';
    $all_users[] = $u; // Store user data
}

// Handle add/edit/delete for cycle logs
if (isset($_POST['add_log'])) {
    $user_id = intval($_POST['user_id']);
    $log_date = $_POST['log_date'];
    $period = isset($_POST['period']) ? 1 : 0;
    $stmt = $conn->prepare('INSERT INTO cycle_logs (user_id, log_date, period) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE period=?');
    $stmt->bind_param('isis', $user_id, $log_date, $period, $period);
    $stmt->execute();
    $stmt->close();
    header('Location: admin_logs.php'); exit();
}
if (isset($_POST['edit_log'])) {
    $id = intval($_POST['id']);
    $user_id = intval($_POST['user_id']);
    $log_date = $_POST['log_date'];
    $period = isset($_POST['period']) ? 1 : 0;
    $stmt = $conn->prepare('UPDATE cycle_logs SET user_id=?, log_date=?, period=? WHERE id=?');
    $stmt->bind_param('isii', $user_id, $log_date, $period, $id);
    $stmt->execute();
    $stmt->close();
    header('Location: admin_logs.php'); exit();
}
if (isset($_GET['delete_log'])) {
    $id = intval($_GET['delete_log']);
    $conn->query('DELETE FROM cycle_logs WHERE id=' . $id);
    header('Location: admin_logs.php'); exit();
}
// Handle add/edit/delete for reminders
if (isset($_POST['add_reminder'])) {
    $user_id = intval($_POST['user_id']);
    $reminder_date = $_POST['reminder_date'];
    $message = $_POST['message'];
    $stmt = $conn->prepare('INSERT INTO reminders (user_id, reminder_date, message) VALUES (?, ?, ?)');
    $stmt->bind_param('iss', $user_id, $reminder_date, $message);
    $stmt->execute();
    $stmt->close();
    header('Location: admin_logs.php'); exit();
}
if (isset($_POST['edit_reminder'])) {
    $id = intval($_POST['id']);
    $user_id = intval($_POST['user_id']);
    $reminder_date = $_POST['reminder_date'];
    $message = $_POST['message'];
    $stmt = $conn->prepare('UPDATE reminders SET user_id=?, reminder_date=?, message=? WHERE id=?');
    $stmt->bind_param('issi', $user_id, $reminder_date, $message, $id);
    $stmt->execute();
    $stmt->close();
    header('Location: admin_logs.php'); exit();
}
if (isset($_GET['delete_reminder'])) {
    $id = intval($_GET['delete_reminder']);
    $conn->query('DELETE FROM reminders WHERE id=' . $id);
    header('Location: admin_logs.php'); exit();
}

// Fetch logs and reminders
$logs = $conn->query('SELECT c.id, c.user_id, u.username, u.phone_number, c.log_date, c.period FROM cycle_logs c JOIN users u ON c.user_id = u.id ORDER BY c.log_date DESC');
$reminders = $conn->query('SELECT r.id, r.user_id, u.username, r.reminder_date, r.message, r.sent FROM reminders r JOIN users u ON r.user_id = u.id ORDER BY r.reminder_date DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logs & Reminders</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #fff0f5; }
    .container { max-width: 900px; margin: 50px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 12px #d6338420; padding: 32px 24px; position: relative; }
    h2 { color: #d63384; margin-bottom: 24px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 32px; }
    th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
    th { background: #fff0f5; color: #d63384; }
    .back { color: #d63384; text-decoration: underline; }
    .action-btn { color: #fff; background: #d63384; border: none; border-radius: 6px; padding: 4px 12px; cursor: pointer; margin-right: 4px; }
    .action-btn.edit { background: #1976d2; }
    .action-btn.delete { background: #b71c1c; }
    .action-btn:hover { opacity: 0.8; }
    form.inline { display: inline; }
    .form-row { background: #f8e1ef; padding: 10px 0; }
    select, input[type=date], input[type=text] { padding: 4px 8px; border-radius: 4px; border: 1px solid #ccc; }
    .close-btn { position: absolute; top: 15px; right: 20px; font-size: 24px; color: #d63384; text-decoration: none; font-weight: bold; cursor: pointer; }
    .close-btn:hover { color: #c12e78; }
  </style>
</head>
<body>
  <div class="container">
    <a href="page.html" class="close-btn">&times;</a>
    <a href="admin_dashboard.php" class="back">&larr; Back to Dashboard</a>
    <h2>Cycle Logs</h2>
    <!-- Add Log Form -->
    <form method="post" class="form-row">
      <input type="hidden" name="add_log" value="1">
      <select name="user_id" required><?php echo $user_options; ?></select>
      <input type="date" name="log_date" required>
      <label><input type="checkbox" name="period"> Period</label>
      <button type="submit" class="action-btn">Add Log</button>
    </form>
    <table>
      <tr><th>ID</th><th>User</th><th>Phone</th><th>Date</th><th>Period</th><th>Actions</th></tr>
      <?php while ($row = $logs->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['username']); ?></td>
        <td><?php echo htmlspecialchars($row['phone_number'] ?? 'N/A'); ?></td>
        <td><?php echo $row['log_date']; ?></td>
        <td><?php echo $row['period'] ? 'Yes' : 'No'; ?></td>
        <td>
          <!-- Edit Form Inline -->
          <?php if (isset($_GET['edit_log']) && $_GET['edit_log'] == $row['id']): ?>
            <form method="post" class="inline">
              <input type="hidden" name="edit_log" value="1">
              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
              <select name="user_id" required>
                <?php foreach ($all_users as $u): ?>
                  <option value="<?php echo $u['id']; ?>" <?php if ($u['id'] == $row['user_id']) echo 'selected'; ?>><?php echo htmlspecialchars($u['username']); ?></option>
                <?php endforeach; ?>
              </select>
              <input type="date" name="log_date" value="<?php echo $row['log_date']; ?>" required>
              <label><input type="checkbox" name="period" <?php if ($row['period']) echo 'checked'; ?>> Period</label>
              <button type="submit" class="action-btn edit">Save</button>
              <a href="admin_logs.php" class="action-btn delete" style="background:#b71c1c;">Cancel</a>
            </form>
          <?php else: ?>
            <a href="admin_logs.php?edit_log=<?php echo $row['id']; ?>" class="action-btn edit">Edit</a>
            <a href="admin_logs.php?delete_log=<?php echo $row['id']; ?>" class="action-btn delete" onclick="return confirm('Delete this log?');">Delete</a>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
    <h2>Reminders</h2>
    <!-- Add Reminder Form -->
    <form method="post" class="form-row">
      <input type="hidden" name="add_reminder" value="1">
      <select name="user_id" required><?php echo $user_options; ?></select>
      <input type="date" name="reminder_date" required>
      <input type="text" name="message" placeholder="period in 2 days" value="period in 2 days" required style="width:200px;">
      <button type="submit" class="action-btn">Add Reminder</button>
    </form>
    <table>
      <tr><th>ID</th><th>User</th><th>Date</th><th>Message</th><th>Sent</th><th>Actions</th></tr>
      <?php while ($row = $reminders->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['username']); ?></td>
        <td><?php echo $row['reminder_date']; ?></td>
        <td><?php echo htmlspecialchars($row['message']); ?></td>
        <td><?php echo $row['sent'] ? 'Yes' : 'No'; ?></td>
        <td>
          <!-- Edit Form Inline -->
          <?php if (isset($_GET['edit_reminder']) && $_GET['edit_reminder'] == $row['id']): ?>
            <form method="post" class="inline">
              <input type="hidden" name="edit_reminder" value="1">
              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
              <select name="user_id" required>
                <?php foreach ($all_users as $u): ?>
                  <option value="<?php echo $u['id']; ?>" <?php if ($u['id'] == $row['user_id']) echo 'selected'; ?>><?php echo htmlspecialchars($u['username']); ?></option>
                <?php endforeach; ?>
              </select>
              <input type="date" name="reminder_date" value="<?php echo $row['reminder_date']; ?>" required>
              <input type="text" name="message" value="<?php echo htmlspecialchars($row['message']); ?>" required style="width:200px;">
              <button type="submit" class="action-btn edit">Save</button>
              <a href="admin_logs.php" class="action-btn delete" style="background:#b71c1c;">Cancel</a>
            </form>
          <?php else: ?>
            <a href="admin_logs.php?edit_reminder=<?php echo $row['id']; ?>" class="action-btn edit">Edit</a>
            <a href="admin_logs.php?delete_reminder=<?php echo $row['id']; ?>" class="action-btn delete" onclick="return confirm('Delete this reminder?');">Delete</a>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html> 