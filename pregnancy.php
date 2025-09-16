<?php
session_start();
require_once 'db_connect.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: page.html');
    exit;
}
$user_id = $_SESSION['user_id'];
$cycle_length = 28;
$period_length = 5;
$stmt = $conn->prepare("SELECT cycle_length, period_length, first_period_date FROM user_settings WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($cycle_length_db, $period_length_db, $first_period_date);
if ($stmt->fetch()) {
    if ($cycle_length_db) $cycle_length = $cycle_length_db;
    if ($period_length_db) $period_length = $period_length_db;
}
$stmt->close();
$today = new DateTime();
$todayStr = $today->format('Y-m-d');
$periodStartDate = null;
$stmt = $conn->prepare("SELECT log_date FROM cycle_logs WHERE user_id = ? AND period = 1 AND log_date <= ? ORDER BY log_date DESC LIMIT 1");
$stmt->bind_param("is", $user_id, $todayStr);
$stmt->execute();
$stmt->bind_result($periodStartDate);
$stmt->fetch();
$stmt->close();
if (!$periodStartDate && $first_period_date) {
    $periodStartDate = $first_period_date;
}
$todayType = 'safe';
$diffFromPeriodStart = 0;
if ($periodStartDate) {
    $periodStart = new DateTime($periodStartDate);
    $diffFromPeriodStart = $periodStart->diff($today)->days;
    if ($today < $periodStart) {
        $todayType = 'safe';
    } elseif ($diffFromPeriodStart < $period_length) {
        $todayType = 'period';
    } elseif ($diffFromPeriodStart == 13) {
        $todayType = 'ovulation';
    } elseif (($diffFromPeriodStart >= 9 && $diffFromPeriodStart <= 12) || ($diffFromPeriodStart >= 14 && $diffFromPeriodStart <= 15)) {
        $todayType = 'fertile';
    } else {
        $todayType = 'safe';
    }
}
$chanceValue = ($todayType === 'fertile' || $todayType === 'ovulation') ? 'HIGH' : 'LOW';
$mainLabel = ($chanceValue === 'HIGH') ? 'Chance of getting pregnant is' : 'Likely to remain';
$subLabel = ($chanceValue === 'HIGH') ? 'during your fertile days' : 'until your next fertile days';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pregnancy Chance</title>
  <style>
    body {
      background: #f9f6f8;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
      margin: 0;
      padding: 0;
      color: #444;
      min-height: 100vh;
    }
    .container {
      max-width: 420px;
      margin: 48px auto 0 auto;
      padding: 0 12px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .chance-card {
      background: #e9d8f6;
      border-radius: 28px 28px 18px 18px;
      padding: 32px 18px 18px 18px;
      text-align: center;
      margin-bottom: 18px;
      width: 100%;
      box-sizing: border-box;
      box-shadow: 0 2px 12px rgba(124,58,237,0.06);
    }
    .chance-card .main-label {
      font-size: 1.3rem;
      font-weight: 700;
      color: #5b4b7e;
      margin-bottom: 10px;
      display: block;
    }
    .chance-card .chance-value {
      font-size: 2.6rem;
      font-weight: 900;
      color: #4b3869;
      margin-bottom: 8px;
      letter-spacing: 1px;
    }
    .chance-card .sub-label {
      font-size: 1.2rem;
      font-weight: 700;
      color: #5b4b7e;
      margin-bottom: 0;
      display: block;
    }
    .explanation {
      background: #fff;
      border-radius: 0 0 18px 18px;
      margin-top: -8px;
      padding: 18px 18px 12px 18px;
      font-size: 1.08rem;
      color: #444;
      box-shadow: 0 2px 12px rgba(124,58,237,0.03);
      width: 100%;
      box-sizing: border-box;
    }
    .note {
      margin-top: 64px;
      color: #6b7280;
      font-size: 1.05rem;
      text-align: center;
    }
    @media (max-width: 600px) {
      .container { max-width: 98vw; padding: 0 2vw; }
      .chance-card, .explanation { padding-left: 6vw; padding-right: 6vw; }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="chance-card">
      <span class="main-label"><?php echo $mainLabel; ?></span>
      <div class="chance-value"><?php echo $chanceValue; ?></div>
      <span class="sub-label"><?php echo $subLabel; ?></span>
    </div>
    <div class="explanation">
      The chance of getting pregnant only rises during the fertile days (5 days before and 1 day after ovulation). The rest of the cycle, it remains low. Fertile days prediction shouldn’t be used for contraception
    </div>
    <div class="note">
      This prediction is based on the last period you logged
    </div>
  </div>
</body>
</html> 