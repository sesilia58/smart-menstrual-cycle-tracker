<?php
$conn = new mysqli("localhost", "root", "", "menstrual_cycle");

$cycleStart = $_POST['cycle_start'];
$cycleLength = $_POST['cycle_length'];
$periodDays = $_POST['period_days'];
$userId = 1; // placeholder for current logged-in user

$sql = "INSERT INTO cycle_data (user_id, cycle_start, cycle_length, period_days)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("isii", $userId, $cycleStart, $cycleLength, $periodDays);

if ($stmt->execute()) {
  echo "Data saved!";
} else {
  echo "Error: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
