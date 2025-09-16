<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: page.html');
    exit;
}
require_once 'db_connect.php';
$user_id = $_SESSION['user_id'];
// Always set defaults first
$cycle_length = 28;
$period_length = 5;
// Try to fetch user settings (even if no period logs yet)
$stmt = $conn->prepare("SELECT cycle_length, period_length FROM user_settings WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($cycle_length_db, $period_length_db);
if ($stmt->fetch()) {
    if ($cycle_length_db) $cycle_length = $cycle_length_db;
    if ($period_length_db) $period_length = $period_length_db;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Menstruation Cycle Tracker</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4608a7d;
      display: block;
      font-family: 'Helvetica Neue', sans-serif;
    }

    .header-nav {
      width: 100%;
      background-color: #f4608ae7;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 49 px;
      box-sizing: border-box;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    }
    .header-logo {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .tracker-title {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: flex-start;
      margin-left: 0;
    }
    .tracker-smart, .tracker-tracker {
      color: #fff;
      font-size: 2.1rem;
      font-weight: 900;
      letter-spacing: 1.5px;
      text-shadow: 2px 2px 8px #000, 0 1px 0 #222;
      line-height: 1.1;
    }
    .tracker-smart {
      margin-bottom: 2px;
    }
    .tracker-tracker {
      font-size: 2rem;
      font-weight: 800;
      letter-spacing: 2px;
      margin-top: 0;
    }
    .header-menu {
      display: flex;
      gap: 2rem;
      list-style: none;
      margin: 0;
      padding: 0;
      align-items: center;
    }
    .header-menu li {
      display: flex;
      align-items: center;
    }
    .header-menu li a, .header-menu li span {
      color: #fff;
      text-decoration: none;
      font-size: 1.1rem;
      font-weight: 600;
      padding: 8px 18px;
      border-radius: 18px;
      transition: background 0.2s, color 0.2s;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .header-menu li.active span, .header-menu li a:hover {
      background: #fff;
      color: #f4608a;
    }
    .header-menu svg {
      width: 20px;
      height: 20px;
      fill: currentColor;
      margin-right: 6px;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem;
    }

    h1, h2 {
      color: rgb(101, 99, 99);
    }

    .calendar {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 10px;
      margin-bottom: 2rem;
    }

    .day {
      padding: 10px;
      border-radius: 8px;
      text-align: center;
      position: relative;
    }

    .card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      padding: 1rem;
    }

    .card h2 {
  font-size: 24px;
  font-weight: 600;
  margin-bottom: 16px;
  color: var(--section-title);
  border-bottom: 2px solid var(--border);
  padding-bottom: 8px;
}
    .section {
      margin-bottom: 1rem;
    }
    .section label {
  display: block;
  font-size: 16px;
  font-weight: 500;
  margin-bottom: 8px;
  color: var(--text);
}
.button-group {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}
    .button-group button {
      margin: 0.25rem;
      padding: 0.5rem 1rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      cursor: pointer;
        font-size: 14px;
        transition: background-color 0.3s ease;
    }

    .button-group button.selected {
      background-color: #ff69b4;
      color: white;
    }

    select, input[type="number"] {
      padding: 0.5rem;
      border-radius: 8px;
      border: 1px solid #ccc;
    }
    .section label::before {
  display: inline-block;
  margin-right: 6px;
  font-size: 16px;
  vertical-align: middle;
}.section:nth-child(1) label::before {
  content: "💬"; /* Symptoms */
}

.section:nth-child(2) label::before {
  content: "😊"; /* Mood */
}

.section:nth-child(3) label::before {
  content: "⚖️"; /* Weight */
}

.section:nth-child(4) label::before {
  content: "🌡️"; /* Temp */
}

    #startDateInput, #cycleLengthInput {
      margin-bottom: 1rem;
      display: block;
    }
    .toggle-btn.selected {
  background-color: #6c5ce7;
  color: #fff;
  border-color: #6c5ce7;
}
@media (prefers-color-scheme: dark) {
  .toggle-btn.selected {
    background-color: #a29bfe;
    color: #000;
    border-color: #a29bfe;
  }
}
    .log-section h3 { display: none; }

    .mainpage-header-img-wrap {
      width: 100%;
      display: flex;
      justify-content: center;
      background: #fff;
      margin-bottom: 0;
    }
    .mainpage-header-img {
      max-width: 430px;
      width: 100%;
      height: auto;
      display: block;
      border-radius: 0 0 32px 32px;
      box-shadow: 0 2px 16px rgba(0,0,0,0.06);
    }

    .mainpage-topbar-v2 {
      background: #fff;
      border-radius: 0 0 32px 32px;
      box-shadow: 0 2px 16px rgba(0,0,0,0.06);
      padding: 0 0 18px 0;
      margin-bottom: 0;
      position: relative;
      z-index: 2;
      max-width: 430px;
      margin-left: auto;
      margin-right: auto;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .mainpage-topbar-row-v2 {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 100%;
      max-width: 380px;
      margin: 0 auto 0 auto;
      padding: 18px 0 0 0;
    }
    .mainpage-profile-icon-v2, .mainpage-calendar-icon-v2 {
      font-size: 1.5rem;
      background: #f3e8fd;
      border-radius: 50%;
      width: 36px;
      height: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 1px 4px rgba(30,136,229,0.06);
      border: 2px solid #fff;
    }
    .mainpage-date-title-v2 {
      font-size: 1.15rem;
      font-weight: 700;
      color: #222;
      letter-spacing: 1px;
      background: none;
      margin: 0 8px;
    }
    .mainpage-week-strip-v2 {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 2px 12px rgba(30,136,229,0.06);
      max-width: 380px;
      margin: 0 auto 0 auto;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0;
      min-height: 56px;
      padding: 8px 0 0 0;
    }
    .mainpage-weekdays-v2, .mainpage-weekdates-v2 {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      width: 100%;
      text-align: center;
      font-size: 1.05rem;
      margin: 0;
    }
    .mainpage-weekdays-v2 {
      font-weight: 600;
      color: #666;
      margin-bottom: 2px;
      letter-spacing: 0.5px;
    }
    .mainpage-weekdates-v2 {
      font-weight: 700;
      color: #1976d2;
      margin-bottom: 0;
    }
    .mainpage-weekdates-v2 span {
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      min-height: 32px;
      font-size: 1.3rem;
    }
    .mainpage-today-v2 {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      position: relative;
    }
    .mainpage-today-circle-v2 {
      background: #1976d2;
      color: #fff;
      border-radius: 50%;
      padding: 2px 12px;
      box-shadow: 0 2px 8px rgba(25,118,210,0.18);
      border: 2px solid #1976d2;
      font-size: 1.2rem;
      font-weight: 700;
      margin-bottom: 2px;
    }
    .mainpage-today-dot-v2 {
      width: 7px;
      height: 7px;
      background: #e11d48;
      border-radius: 50%;
      margin-top: 2px;
      margin-bottom: 0;
      display: block;
    }
    .mainpage-period-info-v2 {
      text-align: center;
      margin: 32px 0 0 0;
      padding-bottom: 8px;
    }
    .mainpage-period-big-v2 {
      font-size: 2.2rem;
      font-weight: 900;
      color: #222;
      margin-bottom: 8px;
      margin-top: 0;
      letter-spacing: 0.5px;
    }
    .mainpage-period-sub-v2 {
      font-size: 1.08rem;
      color: #444;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }
    .mainpage-arrow-v2 {
      font-size: 1.2em;
      color: #e11d48;
      margin-left: 2px;
    }
    .mainpage-log-btn-v2 {
      display: inline-block;
      background: #f4608a;
      color: #fff;
      padding: 0.7rem 2.2rem;
      border-radius: 22px;
      font-size: 1.1rem;
      font-weight: 700;
      box-shadow: 0 2px 8px rgba(30,136,229,0.08);
      text-decoration: none;
      margin-top: 6px;
      transition: background 0.2s, color 0.2s;
    }
    .mainpage-log-btn-v2:hover {
      background: #1e88e5;
      color: #fff;
    }
  </style>
<body>
  <!-- Header Navigation -->
  <header class="header-nav">
    <div class="header-logo">
      <a href="page.html" style="display: flex; align-items: center; text-decoration: none; color: inherit;">
        <img src="img/mensrual8.jpg" alt="Smart Menstrual Tracker Logo" style="width:60px; height:60px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.2); border:4px solid #000; margin-right:10px;">
        <div class="tracker-title">
          <span class="tracker-smart" data-i18n="smart">Smart</span>
          <span class="tracker-smart" data-i18n="Menstrual">Menstrual</span>
          <span class="tracker-tracker" data-i18n="tracker">Tracker</span>
        </div>
      </a>
    </div>
    <ul class="header-menu">
      <li class="active">
        <span data-i18n="today"><svg viewBox="0 0 24 24"><path d="M3 9.5l9-7 9 7V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V9.5z"/></svg>Today</span>
      </li>
      <li>
        <a href="health concerns.html"><svg viewBox="0 0 24 24"><path d="M12 2a9 9 0 100 18 9 9 0 000-18zm1 13h-2v-2h2v2zm0-4h-2V7h2v4z"/></svg>Health Concerns</a>
      </li>
      <li>
        <a href="About.html"><svg fill="#000000" width="20px" height="20px" viewBox="0 -0.06 33.834 33.834" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-95.748 -577)"><path d="M110.965,592.309a2.38,2.38,0,0,1,.489-1.434,9.29,9.29,0,0,1,1.443-1.482,10.139,10.139,0,0,0,1.321-1.372,1.985,1.985,0,0,0,.368-1.2,1.956,1.956,0,0,0-1.983-2,2.073,2.073,0,0,0-1.419.543,3.575,3.575,0,0,0-.954,1.582l-2.152-.939a5.029,5.029,0,0,1,1.724-2.656,4.626,4.626,0,0,1,2.9-.927,4.968,4.968,0,0,1,2.287.531,4.168,4.168,0,0,1,1.651,1.495,3.974,3.974,0,0,1,.612,2.175,3.688,3.688,0,0,1-.538,1.965,8.8,8.8,0,0,1-1.639,1.865,13.862,13.862,0,0,0-1.358,1.322,1.536,1.536,0,0,0-.379,1,2.85,2.85,0,0,0,.1.667h-2.2A2.737,2.737,0,0,1,110.965,592.309Zm1.467,6.968a1.851,1.851,0,0,1-1.357-.543,1.831,1.831,0,0,1-.551-1.359,1.875,1.875,0,0,1,.551-1.372,1.835,1.835,0,0,1,1.357-.556,1.87,1.87,0,0,1,1.909,1.928,1.834,1.834,0,0,1-.55,1.359A1.857,1.857,0,0,1,112.432,599.277Z"/><path d="M97.222,610.717a1.475,1.475,0,0,1-.626-.14,1.459,1.459,0,0,1-.848-1.333V580.572A3.576,3.576,0,0,1,99.32,577h26.69a3.576,3.576,0,0,1,3.572,3.572v20.416a3.576,3.576,0,0,1-3.572,3.571H106.038a2.555,2.555,0,0,0-1.637.594l-6.24,5.22A1.467,1.467,0,0,1,97.222,610.717ZM99.32,579a1.574,1.574,0,0,0-1.572,1.572V608.11l5.37-4.491a4.561,4.561,0,0,1,2.92-1.06H126.01a1.573,1.573,0,0,0,1.572-1.571V580.572A1.574,1.574,0,0,0,126.01,579Z"/></g></svg>About</a>
      </li>
      <li>
        <a href="settings.html"><svg viewBox="0 0 24 24"><path d="M12 8a4 4 0 100 8 4 4 0 000-8zm-7 4a7 7 0 0111.8-4.9l1.4-1.4A9 9 0 103 12h2z"/></svg>Settings</a>
      </li>
    </ul>
  </header>
  <!-- Cards/insights/extra-cards sections remain below -->
  <div class="main-content-modern">
    <div class="gradient-header">
      <h1>Menstrual Cycle Tracker</h1>
      <h2>Track Your Cycle, Understand Your Body</h2>
    </div>
    <!-- Modern Main Page Section as in the provided image -->
    <div class="modern-mainpage-section">
      <div class="modern-mainpage-inner">
        <div style="padding: 18px 0 0 0; text-align: center;">
          <div style="display: flex; align-items: center; justify-content: space-between; max-width: 380px; margin: 0 auto 0 auto;">
            <div style="font-size: 1.5rem; background: #f3e8fd; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 4px rgba(30,136,229,0.06); border: 2px solid #fff;">🐰</div>
            <div style="font-size: 1.15rem; font-weight: 700; color: #222; letter-spacing: 1px; background: none;">
              <?php echo date('F j'); ?>
            </div>
            <div style="font-size: 1.5rem; background: #f3e8fd; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 4px rgba(30,136,229,0.06); border: 2px solid #fff;">&#128197;</div>
          </div>
          <div style="margin: 18px auto 0 auto; max-width: 380px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-end;">
    <?php
$today = new DateTime();
// Find Monday of this week
$monday = clone $today;
$monday->modify('Monday this week');
$daysShort = ['M','T','W','T','F','S','S'];
// Find the most recent period log on or before today
$todayStr = $today->format('Y-m-d');
$periodStartDate = null;
$stmt = $conn->prepare("SELECT log_date FROM cycle_logs WHERE user_id = ? AND period = 1 AND log_date <= ? ORDER BY log_date DESC LIMIT 1");
$stmt->bind_param("is", $user_id, $todayStr);
$stmt->execute();
$stmt->bind_result($periodStartDate);
$stmt->fetch();
$stmt->close();
// Fallback: if no period log, use first_period_date from user_settings
if (!$periodStartDate) {
    $stmt = $conn->prepare("SELECT first_period_date FROM user_settings WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($periodStartDate);
    $stmt->fetch();
    $stmt->close();
}
    $cycleLength = $cycle_length;
    $periodDays = $period_length;
$todayType = 'safe';
$diffFromPeriodStart = 0;
if ($periodStartDate) {
    $periodStart = new DateTime($periodStartDate);
    $diffFromPeriodStart = $periodStart->diff($today)->days;
    if ($today < $periodStart) {
        $todayType = 'safe';
    } elseif ($diffFromPeriodStart < $periodDays) {
        $todayType = 'period';
    } elseif ($diffFromPeriodStart == 13) {
        $todayType = 'ovulation';
    } elseif (($diffFromPeriodStart >= 9 && $diffFromPeriodStart <= 12) || ($diffFromPeriodStart >= 14 && $diffFromPeriodStart <= 15)) {
        $todayType = 'fertile';
    } else {
        $todayType = 'safe';
    }
        }
// Week strip
for ($i = 0; $i < 7; $i++) {
    $d = clone $monday;
    $d->modify("+{$i} days");
    $isToday = $d->format('Y-m-d') === $today->format('Y-m-d');
    $type = 'safe';
    if ($periodStartDate) {
        $diff = $periodStart->diff($d)->days;
        if ($d < $periodStart) {
            $type = 'safe';
            } elseif ($diff < $periodDays) {
            $type = 'period';
            } elseif ($diff == 13) {
            $type = 'ovulation';
            } elseif (($diff >= 9 && $diff <= 12) || ($diff >= 14 && $diff <= 15)) {
            $type = 'fertile';
            } else {
            $type = 'safe';
            }
    }
    $circleStyle = '';
        if ($type === 'period') {
        $circleStyle = 'background:#f76c8f;color:#fff;';
        } elseif ($type === 'fertile') {
        $circleStyle = 'background:#b3e5fc;color:#222;';
        } elseif ($type === 'ovulation') {
        $circleStyle = 'background:#fff;color:#0aa;border:2px dashed #0aa;';
    } else {
        $circleStyle = 'background:#f3f3f3;color:#222;';
        }
    echo '<div style="flex:1; text-align:center; color:#aaa; font-size:0.9em; font-weight:500;">' . $daysShort[$i] . '<div style="font-size:1.2em; margin:0 auto; border-radius:50%; width:38px; height:38px; display:flex; align-items:center; justify-content:center; font-weight:bold; position:relative;' . $circleStyle . '">';
    echo $d->format('j');
    if ($isToday) {
        echo '<span style="color:#e57373; font-size:1em; position:absolute; left:50%; bottom:-18px; transform:translateX(-50%);">&#10084;</span>';
    }
    echo '</div></div>';
}
?>
            </div>
            </div>
          <div style="margin: 32px 0 0 0; text-align: center;">
            <?php
            // State statement for today
            if ($diffFromPeriodStart < $period_length) {
                $periodDay = $diffFromPeriodStart + 1;
                echo '<div style="font-size: 2.2rem; font-weight: 900; color: #222; margin-bottom: 8px; margin-top: 0; letter-spacing: 0.5px;">Period day</div>';
                echo '<div style="font-size: 3rem; font-weight: 900; color: #222; margin-bottom: 8px; margin-top: 0; letter-spacing: 0.5px;">' . $periodDay . '</div>';
            } elseif ($diffFromPeriodStart == 13) {
                echo '<div style="font-size: 2.2rem; font-weight: 900; color: #222; margin-bottom: 8px; margin-top: 0; letter-spacing: 0.5px;">Ovulation occurs today</div>';
            } elseif ($diffFromPeriodStart < 13) {
                $daysToOvulation = 13 - $diffFromPeriodStart;
                echo '<div style="font-size: 2.2rem; font-weight: 900; color: #222; margin-bottom: 8px; margin-top: 0; letter-spacing: 0.5px;">Ovulation in</div>';
                echo '<div style="font-size: 3rem; font-weight: 900; color: #222; margin-bottom: 8px; margin-top: 0; letter-spacing: 0.5px;">' . $daysToOvulation . ' day' . ($daysToOvulation == 1 ? '' : 's') . '</div>';
            } else {
                $daysToNextPeriod = $cycle_length - $diffFromPeriodStart;
                echo '<div style="font-size: 2.2rem; font-weight: 900; color: #222; margin-bottom: 8px; margin-top: 0; letter-spacing: 0.5px;">Period in</div>';
                echo '<div style="font-size: 3rem; font-weight: 900; color: #222; margin-bottom: 8px; margin-top: 0; letter-spacing: 0.5px;">' . $daysToNextPeriod . ' day' . ($daysToNextPeriod == 1 ? '' : 's') . '</div>';
            }
          ?>
</div>
          <div style="text-align:center; color:#444; font-size:1.1em; margin-bottom: 18px; display: flex; align-items: center; justify-content: center; gap: 6px;">
    <?php
            // Use $todayType for pregnancy chance
            if ($todayType === 'fertile' || $todayType === 'ovulation') {
              echo 'High chance of getting pregnant';
            } else {
              echo 'Low chance of getting pregnant';
            }
          ?>
            <span class="arrow" style="font-size:1.2em; color:#e11d48;">&#8250;</span>
</div>
          <a href="today.php" class="log-btn" style="display: block; margin: 0 auto; background: #ff5e99; color: #fff; border: none; border-radius: 22px; padding: 10px 20px; font-size: 1.2em; font-weight: bold; cursor: pointer; box-shadow: 0 2px 6px rgba(255,94,153,0.10); transition: background 0.2s; text-align: center; text-decoration: none; max-width: 220px;">Log period</a>
</div>
</div>
</div>
    <div class="insights-section">
      <div class="insights-title">My daily insights </div>
      <div class="insights-cards">
        <div class="insight-card add-symptom">
          <a href="symptoms.html" style="display:block;text-decoration:none;color:inherit;">
          <div class="insight-icon">+</div>
          <div class="insight-label">Log your symptoms</div>
          </a>
        </div>
        <div class="insight-card chance-pregnancy">
          <a href="pregnancy.php" style="display:block;text-decoration:none;color:inherit;">
          <div class="insight-label">Today's chance of pregnancy</div>
          </a>
        </div>
        <div class="insight-card genital-pimples-card">
          <a href="pimples.html" style="display:block;text-decoration:none;color:inherit;">
          <div class="pimple-illustration">
            <svg width="90" height="80" viewBox="0 0 90 80" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="0" y="0" width="90" height="80" rx="18" fill="#e9d6f7"/>
              <ellipse cx="45" cy="60" rx="38" ry="18" fill="#f8d6c7"/>
              <ellipse cx="45" cy="44" rx="22" ry="12" fill="#f8b3b3"/>
              <ellipse cx="45" cy="44" rx="10" ry="4" fill="#fff"/>
              <path d="M30 32 Q45 20 60 32" stroke="#fff" stroke-width="3" stroke-linecap="round" fill="none"/>
            </svg>
          </div>
          <div class="genital-pimples-text">6 reasons for<br>genital pimples</div>
          </a>
        </div>
        <div class="insight-card clean-vulva-card">
          <a href="vulva.html" style="display:block;text-decoration:none;color:inherit;">
          <div class="clean-vulva-illustration">
            <svg width="90" height="80" viewBox="0 0 90 80" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="0" y="0" width="90" height="80" rx="18" fill="#e3f2fd"/>
              <ellipse cx="45" cy="60" rx="38" ry="18" fill="#ffe0b2"/>
              <rect x="38" y="38" width="28" height="12" rx="6" fill="#90caf9" transform="rotate(-20 38 38)"/>
              <rect x="60" y="32" width="8" height="24" rx="4" fill="#90caf9" transform="rotate(-20 60 32)"/>
              <ellipse cx="45" cy="50" rx="16" ry="22" fill="#ffe0b2" opacity="0.7"/>
              <path d="M60 50 Q80 70 70 80" stroke="#90caf9" stroke-width="2" fill="none"/>
              <path d="M50 60 Q70 80 60 90" stroke="#90caf9" stroke-width="2" fill="none"/>
              <path d="M40 60 Q60 80 50 90" stroke="#90caf9" stroke-width="2" fill="none"/>
            </svg>
          </div>
          <div class="clean-vulva-text">How to clean your vulva</div>
          </a>
        </div>
        <div class="insight-card cycle-day prominent-cycle-day">
          <div class="cycle-day-circle" id="cycleDayValue">
            <?php
            // Calculate and display the current cycle day
            $cycleDay = 1;
            if ($periodStartDate) {
              $periodStart = new DateTime($periodStartDate);
              $cycleDay = $periodStart->diff($today)->days + 1;
            }
            echo 'Cycle day ' . $cycleDay;
            ?>
          </div>
          <div class="insight-label prominent-label">Cycle day</div>
        </div>
      </div>
    </div>
    <div class="extra-cards-section">
      <div class="extra-cards-row">
        <div class="extra-card">
          <a href="stress.html" style="display:block;text-decoration:none;color:inherit;">
            <div class="extra-card-img">
              <!-- SVG for stress (hand squeezing ball) -->
              <svg width="90" height="80" viewBox="0 0 90 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="0" y="0" width="90" height="80" rx="18" fill="#b3e5fc"/>
                <ellipse cx="45" cy="60" rx="28" ry="12" fill="#f8bbd0"/>
                <ellipse cx="45" cy="44" rx="12" ry="8" fill="#f06292"/>
                <rect x="38" y="38" width="14" height="24" rx="7" fill="#f06292"/>
                <ellipse cx="45" cy="44" rx="6" ry="4" fill="#fff"/>
              </svg>
            </div>
          <div class="extra-card-text">How stress might<br>affect your period...</div>
          </a>
        </div>
        <div class="extra-card">
          <a href="sign.html" style="display:block;text-decoration:none;color:inherit;">
            <div class="extra-card-img">
              <!-- SVG for pregnancy signs (woman with hand on mouth) -->
              <svg width="90" height="80" viewBox="0 0 90 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="0" y="0" width="90" height="80" rx="18" fill="#e1bee7"/>
                <ellipse cx="45" cy="60" rx="28" ry="12" fill="#fff"/>
                <ellipse cx="45" cy="44" rx="16" ry="10" fill="#90caf9"/>
                <ellipse cx="45" cy="44" rx="7" ry="7" fill="#bcaaa4"/>
                <ellipse cx="35" cy="45" rx="7" ry="7" fill="#bcaaa4"/>
              </svg>
            </div>
          <div class="extra-card-text">8 signs of<br>"pregnancy" that ar...</div>
          </a>
        </div>
        <div class="extra-card">
          <a href="hormone.html" style="display:block;text-decoration:none;color:inherit;">
            <div class="extra-card-img">
              <!-- SVG for hormonal bloating (uterus) -->
              <svg width="90" height="80" viewBox="0 0 90 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="0" y="0" width="90" height="80" rx="18" fill="#b3e5fc"/>
                <ellipse cx="45" cy="60" rx="28" ry="12" fill="#f8bbd0"/>
                <path d="M30 50 Q45 20 60 50" stroke="#f06292" stroke-width="4" fill="none"/>
                <ellipse cx="30" cy="50" rx="4" ry="4" fill="#f06292"/>
                <ellipse cx="60" cy="50" rx="4" ry="4" fill="#f06292"/>
              </svg>
            </div>
          <div class="extra-card-text">4 ways to ease<br>hormonal bloating</div>
          </a>
        </div>
        <div class="extra-card">
          <a href="sex.html" style="display:block;text-decoration:none;color:inherit;">
            <div class="extra-card-img">
              <!-- SVG for non-penetrative sex ideas (two people hugging) -->
              <svg width="90" height="80" viewBox="0 0 90 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="0" y="0" width="90" height="80" rx="18" fill="#e1bee7"/>
                <ellipse cx="55" cy="55" rx="18" ry="12" fill="#ffe0b2"/>
                <ellipse cx="35" cy="55" rx="14" ry="10" fill="#ffe0b2"/>
                <ellipse cx="55" cy="45" rx="7" ry="7" fill="#bcaaa4"/>
                <ellipse cx="35" cy="45" rx="7" ry="7" fill="#bcaaa4"/>
              </svg>
            </div>
          <div class="extra-card-text">7 non-penetrative sex<br>ideas</div>
          </a>
        </div>
      </div>
    </div>
  </div>

  <style>
    .main-content-modern {
      background: linear-gradient(180deg, #f9f6fa 0%, #f8fafc 100%);
      min-height: 100vh;
      padding: 0;
      margin: 0;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
      overflow-x: hidden;
    }
    .gradient-header {
      background: linear-gradient(180deg, #c6e6f7 0%, #e6f0fa 100%);
      border-bottom-left-radius: 32px;
      border-bottom-right-radius: 32px;
      padding: 24px 24px 40px 24px;
      box-shadow: 0 2px 16px rgba(0,0,0,0.04);
      position: relative;
      text-align: center;
    }
    .calendar-strip {
      margin-bottom: 18px;
      display: grid;
      grid-template-rows: auto auto;
      grid-template-columns: repeat(7, 1fr);
      gap: 0 32px;
      align-items: center;
      justify-items: center;
    }
    .calendar-strip-date {
      grid-column: 1 / span 7;
      font-size: 1.2rem;
      font-weight: 600;
      color: #222;
      margin-bottom: 4px;
      justify-self: center;
    }
    .calendar-strip-days {
      grid-row: 2;
      grid-column: 1 / span 7;
      display: contents;
    }
    .calendar-strip-days span {
      grid-row: 2;
      font-size: 1.1rem;
      color: #7a8fa6;
      justify-self: center;
    }
    .calendar-strip-numbers {
      grid-row: 3;
      grid-column: 1 / span 7;
      display: contents;
    }
    .calendar-strip-numbers span {
      grid-row: 3;
      font-weight: 700;
      margin-top: 2px;
      justify-self: center;
    }
    .calendar-strip-numbers .today {
      background: #fff;
      color: #1e88e5;
      border-radius: 50%;
      padding: 2px 10px;
      box-shadow: 0 2px 8px rgba(30,136,229,0.08);
      border: 2px solid #1e88e5;
    }
    .prediction-section {
      margin-top: 18px;
      margin-bottom: 10px;
    }
    .prediction-title {
      color: #7a8fa6;
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 6px;
    }
    .prediction-main {
      font-size: 2rem;
      font-weight: 900;
      color: #222;
      margin-bottom: 8px;
    }
    .prediction-sub {
      color: #4a6fa1;
      font-size: 1rem;
      margin-bottom: 18px;
    }
    .info-icon {
      font-size: 1.1em;
      vertical-align: middle;
      color: #7a8fa6;
    }
    .log-period-btn {
      background: #fff;
      color: #1e88e5;
      border: none;
      border-radius: 22px;
      padding: 10px 32px;
      font-size: 1.1rem;
      font-weight: 700;
      box-shadow: 0 2px 8px rgba(30,136,229,0.08);
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
    }
    .log-period-btn:hover {
      background: #1e88e5;
      color: #fff;
    }
    .insights-section {
      margin-top: 48px;
      padding: 0 18px;
    }
    .insights-title {
      font-size: 1.1rem;
      font-weight: 700;
      color: #222;
      margin-bottom: 10px;
      margin-left: 4px;
    }
    .insights-cards {
      display: flex;
      overflow-x: auto;
      gap: 14px;
      padding-bottom: 8px;
      scrollbar-width: none;
    }
    .insight-card {
      min-width: 160px;
      max-width: 180px;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 2px 8px rgba(30,136,229,0.06);
      padding: 16px 12px;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      justify-content: center;
      font-size: 1rem;
      font-weight: 600;
      color: #222;
      position: relative;
    }
    .insight-card.add-symptom {
      background: #f8e1e7;
      color: #d63384;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
    }
    .insight-card .insight-icon {
      font-size: 2.2rem;
      font-weight: 900;
      margin-bottom: 6px;
    }
    .insight-card.chance-pregnancy {
      background: #ffe3e3;
      color: #d63384;
    }
    .insight-card.symptoms-expect {
      background: #e3eaff;
      color: #1e88e5;
    }
    .insight-card.discharge {
      background: #fff6e3;
      color: #e67e22;
    }
    .insight-card.cycle-day {
      background: #e3f6ff;
      color: #1e88e5;
      align-items: center;
      justify-content: center;
    }
    .insight-card .insight-value {
      font-size: 2rem;
      font-weight: 900;
      margin-top: 6px;
    }
    .insight-card .insight-link {
      color: #1e88e5;
      font-size: 1rem;
      font-weight: 700;
      text-decoration: underline;
      margin-top: 8px;
      display: inline-block;
    }
    .insight-card .insight-icons {
      margin-top: 8px;
      font-size: 1.3rem;
    }
    .cycle-history-section {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 2px 8px rgba(30,136,229,0.06);
      margin: 32px 18px 0 18px;
      padding: 18px 18px 10px 18px;
    }
    .cycle-history-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 1.1rem;
      font-weight: 700;
      color: #222;
      margin-bottom: 8px;
    }
    .see-all-link {
      color: #1e88e5;
      font-size: 1rem;
      font-weight: 700;
      text-decoration: underline;
    }
    .cycle-history-current {
      margin-top: 4px;
    }
    .cycle-history-label {
      font-size: 1rem;
      font-weight: 600;
      color: #222;
    }
    .cycle-history-date {
      font-size: 0.95rem;
      color: #7a8fa6;
      margin-bottom: 6px;
    }
    .cycle-history-dots {
      display: flex;
      gap: 3px;
      margin-top: 4px;
    }
    .cycle-history-dots .dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      display: inline-block;
      background: #e0e0e0;
    }
    .cycle-history-dots .dot.red { background: #f76c8f; }
    .cycle-history-dots .dot.pink { background: #f8bbd0; }
    .cycle-history-dots .dot.green { background: #b2f2bb; }
    .cycle-history-dots .dot.gray { background: #e0e0e0; }
    @media (max-width: 900px) {
      .main-content-modern { padding-left: 0; }
      .cycle-history-section, .insights-section { margin-left: 0; margin-right: 0; }
    }
    @media (max-width: 600px) {
      .main-content-modern { padding-left: 0; }
      .gradient-header { border-radius: 0 0 24px 24px; padding: 18px 6px 32px 6px; }
      .insights-section, .cycle-history-section { margin-left: 0; margin-right: 0; }
      .insight-card { min-width: 140px; max-width: 160px; font-size: 0.95rem; }
    }
    .genital-pimples-card {
      background: linear-gradient(180deg, #e9d6f7 0%, #f8d6c7 100%);
      min-width: 180px;
      max-width: 220px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-end;
      padding: 0 0 18px 0;
      position: relative;
      box-shadow: 0 2px 8px rgba(30,136,229,0.06);
    }
    .pimple-illustration {
      width: 100%;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      margin-top: 10px;
      margin-bottom: 8px;
    }
    .genital-pimples-text {
      font-size: 1.15rem;
      font-weight: 800;
      color: #222;
      text-align: left;
      margin-top: 8px;
      margin-bottom: 0;
      line-height: 1.15;
    }
    .clean-vulva-card {
      background: linear-gradient(180deg, #e3f2fd 0%, #ffe0b2 100%);
      min-width: 180px;
      max-width: 220px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-end;
      padding: 0 0 18px 0;
      position: relative;
      box-shadow: 0 2px 8px rgba(30,136,229,0.06);
    }
    .clean-vulva-illustration {
      width: 100%;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      margin-top: 10px;
      margin-bottom: 8px;
    }
    .clean-vulva-text {
      font-size: 1.15rem;
      font-weight: 800;
      color: #222;
      text-align: left;
      margin-top: 8px;
      margin-bottom: 0;
      line-height: 1.15;
    }
    .extra-cards-section {
      margin: 32px 0 0 0;
      padding: 0 18px;
    }
    .extra-cards-row {
      display: flex;
      flex-wrap: wrap;
      gap: 18px;
      justify-content: flex-start;
      align-items: flex-start;
    }
    .extra-card {
      background: #fff;
      border-radius: 24px;
      box-shadow: 0 2px 8px rgba(30,136,229,0.06);
      min-width: 220px;
      max-width: 240px;
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      margin-bottom: 12px;
      overflow: hidden;
    }
    .extra-card-img {
      width: 100%;
      height: 180px;
      background: #e3f2fd;
      border-top-left-radius: 24px;
      border-top-right-radius: 24px;
      background-size: cover;
      background-position: center;
    }
    .stress-img { background-image: url('stress.jpg'); background-color: #90caf9; }
    .pregnancy-signs-img { background-image: url('pregnancy-signs.jpg'); background-color: #e1bee7; }
    .bloating-img { background-image: url('bloating.jpg'); background-color: #90caf9; }
    .sex-ideas-img { background-image: url('sex-ideas.jpg'); background-color: #e1bee7; }
    .early-pregnancy-img { background-image: url('early-pregnancy.jpg'); background-color: #ffe0b2; }
    .extra-card-text {
      font-size: 1.18rem;
      font-weight: 800;
      color: #111;
      padding: 18px 18px 16px 18px;
      text-align: left;
      line-height: 1.15;
    }
    /* --- WEEK BAR CUTE WHITE STYLE --- */
    .week-bar {
      display: flex;
      justify-content: center;
      align-items: flex-end;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 2px 12px rgba(30,136,229,0.06);
      margin: 24px 0 18px 0;
      width: 100%;
      padding: 12px 0 8px 0;
      gap: 0;
    }
    .week-day {
      text-align: center;
      color: #888;
      font-size: 0.95em;
      font-weight: 500;
      margin-bottom: 2px;
    }
    .week-date {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 38px;
    }
    .week-date span, .week-date .today {
      display: inline-flex;
      justify-content: center;
      align-items: center;
      width: 38px;
      height: 38px;
      border-radius: 50%;
      font-size: 1.15em;
      font-weight: bold;
      margin: 0 auto;
      position: relative;
      background: #f3f3f3;
      color: #222;
    }
    .today-week-period span, .today-week-period .today {
      background: #f76c8f !important;
      color: #fff !important;
    }
    .today-week-fertile span {
      background: #b3e5fc !important;
      color: #222 !important;
    }
    .today-week-ovulation span {
      border: 2px dashed #0aa !important;
      background: #fff !important;
      color: #0aa !important;
    }
    .today-label {
      color: #eeb7d2;
      font-size: 0.7em;
      font-weight: bold;
      margin-bottom: 2px;
      letter-spacing: 1px;
    }
    .heart {
      color: #e57373;
      font-size: 1em;
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      bottom: -12px;
    }
  </style>
  <!-- Daily Log Modal -->
  <div id="logModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.35);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:2rem 1.5rem;border-radius:16px;max-width:350px;width:90vw;box-shadow:0 8px 32px rgba(0,0,0,0.18);position:relative;">
      <button id="closeModalBtn" style="position:absolute;top:10px;right:16px;font-size:1.5rem;background:none;border:none;cursor:pointer;">&times;</button>
      <h3 id="modalDate"></h3>
      <form id="logForm">
        <div style="margin-bottom:1rem;">
          <label><strong data-i18n="modalPeriodDay">Period Day?</strong></label><br>
          <input type="checkbox" id="modalPeriodDay" />
        </div>
        <div style="margin-bottom:1rem;">
          <label><strong data-i18n="modalFlow">Flow Intensity:</strong></label><br>
          <select id="modalFlow">
            <option value="" data-i18n="modalSelect">Select</option>
            <option value="Light" data-i18n="modalLight">Light</option>
            <option value="Medium" data-i18n="modalMedium">Medium</option>
            <option value="Heavy" data-i18n="modalHeavy">Heavy</option>
          </select>
        </div>
        <div style="margin-bottom:1rem;">
          <label><strong data-i18n="modalSymptoms">Symptoms:</strong></label><br>
          <div id="modalSymptoms" style="display:flex;flex-wrap:wrap;gap:8px;margin-top:6px;"></div>
        </div>
        <button type="submit" style="margin-top:1rem;background:#f4608a;color:#fff;padding:0.5rem 1.2rem;border:none;border-radius:8px;cursor:pointer;" data-i18n="modalSave">Save</button>
      </form>
    </div>
  </div>
  <script>
    
     // === LANGUAGE TRANSLATIONS ===
const translations = {
  en: {
    smart: "Smart",
    tracker: "Tracker",
    today: "Today",
    healthConcerns: "Health Concerns",
    about: "About",
    settings: "Settings",
    calendarTitle: "Menstrual Cycle Calendar",
    selectFirstDay: "Select First Day of Period:",
    cycleLength: "Enter Your Cycle Length (in days):",
    legendPeriod: "Period",
    legendPredicted: "Predicted Period",
    legendFertile: "Fertile Window",
    legendOvulation: "Ovulation",
    legendSafe: "Safe",
    modalPeriodDay: "Period Day?",
    modalFlow: "Flow Intensity:",
    modalSelect: "Select",
    modalLight: "Light",
    modalMedium: "Medium",
    modalHeavy: "Heavy",
    modalSymptoms: "Symptoms:",
    modalSave: "Save"
    // ... add more keys as needed ...
  },
  sw: {
    smart: "Smart",
    tracker: "Tracker",
    today: "Leo",
    healthConcerns: "Masuala ya Afya",
    about: "Kuhusu",
    settings: "Mipangilio",
    calendarTitle: "Kalenda ya Mzunguko wa Hedhi",
    selectFirstDay: "Chagua Siku ya Kwanza ya Hedhi:",
    cycleLength: "Weka Urefu wa Mzunguko (kwa siku):",
    legendPeriod: "Hedhi",
    legendPredicted: "Hedhi Inayotarajiwa",
    legendFertile: "Dirisha la Rutuba",
    legendOvulation: "Ovulesheni",
    legendSafe: "Salama",
    modalPeriodDay: "Siku ya Hedhi?",
    modalFlow: "Ukali wa Damu:",
    modalSelect: "Chagua",
    modalLight: "Kidogo",
    modalMedium: "Wastani",
    modalHeavy: "Nyingi",
    modalSymptoms: "Dalili:",
    modalSave: "Hifadhi"
    // ... add more keys as needed ...
  },
  fr: {
    calendarTitle: "Calendrier du Cycle Menstruel",
    selectFirstDay: "Sélectionnez le premier jour des règles :",
    cycleLength: "Entrez la durée de votre cycle (en jours) :",
    dailyLog: "Journal de Santé Quotidien",
    symptoms: "Symptômes :",
    mood: "Humeur :",
    weight: "Poids (kg) :",
    selectWeight: "Sélectionnez le poids",
    temperature: "Température corporelle (°C) :",
    selectTemp: "Sélectionnez la température"
  },
  es: {
    calendarTitle: "Calendario del Ciclo Menstrual",
    selectFirstDay: "Seleccione el primer día del período:",
    cycleLength: "Ingrese la duración de su ciclo (en días):",
    dailyLog: "Registro de Salud Diario",
    symptoms: "Síntomas:",
    mood: "Estado de ánimo:",
    weight: "Peso (kg):",
    selectWeight: "Seleccione el peso",
    temperature: "Temperatura corporal (°C):",
    selectTemp: "Seleccione la temperatura"
  }
};

// Detect and apply language
function applyLanguage() {
  const lang = localStorage.getItem("language") || "en";
  document.querySelectorAll("[data-i18n]").forEach(el => {
    const key = el.getAttribute("data-i18n");
    if (translations[lang] && translations[lang][key]) {
      el.textContent = translations[lang][key];
    }
  });
}

    // === MAIN WEEK DISPLAY LOGIC ===
function renderMainWeekDisplay() {
  const weekdays = ['M', 'T', 'W', 'T', 'F', 'S', 'S'];
  const today = new Date();
  // Find Monday of this week
  const monday = new Date(today);
  monday.setDate(today.getDate() - ((today.getDay() + 6) % 7));
  // Render weekdays
  const weekDaysDiv = document.getElementById('mainpage-weekdays');
  const weekDatesDiv = document.getElementById('mainpage-weekdates');
  if (!weekDaysDiv || !weekDatesDiv) return;
  weekDaysDiv.innerHTML = '';
  weekDatesDiv.innerHTML = '';
  for (let i = 0; i < 7; i++) {
    const d = new Date(monday);
    d.setDate(monday.getDate() + i);
    // Weekday label
    const wd = document.createElement('span');
    wd.textContent = weekdays[i];
    weekDaysDiv.appendChild(wd);
    // Date number
    const dateSpan = document.createElement('span');
    dateSpan.textContent = d.getDate();
    if (
      d.getDate() === today.getDate() &&
      d.getMonth() === today.getMonth() &&
      d.getFullYear() === today.getFullYear()
    ) {
      dateSpan.style.background = '#fff';
      dateSpan.style.color = '#e94057';
      dateSpan.style.borderRadius = '50%';
      dateSpan.style.padding = '2px 10px';
      dateSpan.style.fontWeight = 'bold';
      dateSpan.style.boxShadow = '0 2px 8px rgba(30,136,229,0.08)';
      dateSpan.style.border = '2px solid #e94057';
      dateSpan.innerHTML = d.getDate() + '<div style="font-size:0.7em;color:#e94057;margin-top:2px;">TODAY</div>';
    }
    weekDatesDiv.appendChild(dateSpan);
  }
  // Render current date (e.g. July 22)
  const dateTitle = document.getElementById('mainpage-date-title');
  if (dateTitle) {
    dateTitle.textContent = today.toLocaleString('default', { month: 'long', day: 'numeric' });
  }
}

    const calendar = document.getElementById('calendar');
    const symptomsDiv = document.getElementById('symptoms');
    const moodsDiv = document.getElementById('moods');
    const weightSelect = document.getElementById('weight');
    const tempSelect = document.getElementById('temperature');
    const startDateInput = document.getElementById('startDateInput');
    const cycleLengthInput = document.getElementById('cycleLengthInput');

    const SYMPTOMS = ['Cramps', 'Bloating', 'Headache', 'Acne', 'Fatigue', 'Breast Tenderness', 'Back Pain', 'Nausea', 'Mood Swings', 'Food Cravings'];

    function getLogs() {
      return JSON.parse(localStorage.getItem('cycleLogs') || '{}');
    }
    function saveLogs(logs) {
      localStorage.setItem('cycleLogs', JSON.stringify(logs));
    }

    document.addEventListener('DOMContentLoaded', () => {
      // Language
      applyLanguage();
      // Homepage color
      const savedColor = localStorage.getItem("homeColor");
      if (savedColor) {
        document.querySelector(".container").style.backgroundColor = savedColor;
      }
      // Set default start date and cycle length if not present
      if (!startDateInput.value) {
        const today = new Date();
        startDateInput.value = today.toISOString().slice(0, 10);
      }
      if (!cycleLengthInput.value) {
        cycleLengthInput.value = 28;
      }
      // Calendar, summary, and log
      const startDate = startDateInput.value;
      const cycleLength = parseInt(cycleLengthInput.value);
      if (startDate && cycleLength) {
        renderCalendar(startDate, cycleLength);
        renderSummaryCard('summary-card', getCycleSummary(startDate, cycleLength));
      } else {
        document.getElementById('calendar').innerHTML = '<div style="color:#b00;padding:1rem;">Please select your period start date and cycle length above.</div>';
      }
      renderDailyHealthLog('daily-health-log', { title: 'Daily Health Log', symptoms: SYMPTOMS, moods: ['Happy', 'Sad', 'Irritable', 'Anxious', 'Calm', 'Energetic', 'Moody'] });
      startDateInput.addEventListener('change', () => {
        const startDate = startDateInput.value;
        const cycleLength = parseInt(cycleLengthInput.value);
        if (startDate && cycleLength) {
          renderCalendar(startDate, cycleLength);
          renderSummaryCard('summary-card', getCycleSummary(startDate, cycleLength));
        }
      });
      cycleLengthInput.addEventListener('input', () => {
        const startDate = startDateInput.value;
        const cycleLength = parseInt(cycleLengthInput.value);
        if (startDate && cycleLength) {
          renderCalendar(startDate, cycleLength);
          renderSummaryCard('summary-card', getCycleSummary(startDate, cycleLength));
        }
      });
      renderMainWeekDisplay(); // Call the new function here
    });

    // Fix modal display to flex
    function openLogModal(dateStr) {
      document.getElementById('logModal').style.display = 'flex';
      document.getElementById('modalDate').textContent = new Date(dateStr).toLocaleDateString();
      const logs = getLogs();
      const log = logs[dateStr] || {};
      document.getElementById('modalPeriodDay').checked = !!log.period;
      document.getElementById('modalFlow').value = log.flow || '';
      // Symptoms
      const modalSymptoms = document.getElementById('modalSymptoms');
      modalSymptoms.innerHTML = '';
      SYMPTOMS.forEach(symptom => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = symptom;
        btn.className = 'toggle-btn' + (log.symptoms && log.symptoms.includes(symptom) ? ' selected' : '');
        btn.onclick = () => btn.classList.toggle('selected');
        modalSymptoms.appendChild(btn);
      });
      // Save handler
      const form = document.getElementById('logForm');
      form.onsubmit = e => {
        e.preventDefault();
        const selectedSymptoms = Array.from(modalSymptoms.children).filter(btn => btn.classList.contains('selected')).map(btn => btn.textContent);
        logs[dateStr] = {
          period: document.getElementById('modalPeriodDay').checked,
          flow: document.getElementById('modalFlow').value,
          symptoms: selectedSymptoms
        };
        saveLogs(logs);
        document.getElementById('logModal').style.display = 'none';
        // Re-render calendar and summary
        const startDate = startDateInput.value;
        const cycleLength = parseInt(cycleLengthInput.value);
        if (startDate && cycleLength) {
          renderCalendar(startDate, cycleLength);
          renderSummaryCard('summary-card', getCycleSummary(startDate, cycleLength));
        }
      };
    }
    document.getElementById('closeModalBtn').onclick = () => {
      document.getElementById('logModal').style.display = 'none';
    };

    // --- Summary Card ---
    function renderSummaryCard(containerId, summary) {
      const container = document.getElementById(containerId);
      container.innerHTML = `
        <h2>Cycle Insights</h2>
        <div><strong>Next Period:</strong> ${summary.nextPeriod || 'N/A'}</div>
        <div><strong>Next Fertile Window:</strong> ${summary.nextFertile || 'N/A'}</div>
        <div><strong>Average Cycle Length:</strong> ${summary.avgCycle || 'N/A'} days</div>
        <div><strong>Last Period:</strong> ${summary.lastPeriod || 'N/A'}</div>
      `;
    }

    // --- Daily Health Log: Add Flow Intensity ---
    function renderDailyHealthLog(containerId, config) {
      const container = document.getElementById(containerId);
      container.innerHTML = '';
      // Title
      const h2 = document.createElement('h2');
      h2.textContent = config.title;
      container.appendChild(h2);
      // Symptoms Section
      const symptomsSection = document.createElement('div');
      symptomsSection.className = 'section';
      const symptomsLabel = document.createElement('label');
      symptomsLabel.innerHTML = '<strong>Symptoms:</strong>';
      symptomsSection.appendChild(symptomsLabel);
      const symptomsGroup = document.createElement('div');
      symptomsGroup.className = 'button-group';
      config.symptoms.forEach(symptom => {
        const btn = document.createElement('button');
        btn.textContent = symptom;
        btn.classList.add('toggle-btn');
        btn.addEventListener('click', () => {
          btn.classList.toggle('selected');
        });
        symptomsGroup.appendChild(btn);
      });
      symptomsSection.appendChild(symptomsGroup);
      container.appendChild(symptomsSection);
      // Flow Intensity Section
      const flowSection = document.createElement('div');
      flowSection.className = 'section';
      const flowLabel = document.createElement('label');
      flowLabel.innerHTML = '<strong>Flow Intensity:</strong>';
      flowSection.appendChild(flowLabel);
      const flowGroup = document.createElement('div');
      flowGroup.className = 'button-group';
      ['Light', 'Medium', 'Heavy'].forEach(flow => {
        const btn = document.createElement('button');
        btn.textContent = flow;
        btn.classList.add('toggle-btn');
        btn.addEventListener('click', () => {
          [...flowGroup.children].forEach(child => child.classList.remove('selected'));
          btn.classList.add('selected');
        });
        flowGroup.appendChild(btn);
      });
      flowSection.appendChild(flowGroup);
      container.appendChild(flowSection);
      // Moods Section
      const moodsSection = document.createElement('div');
      moodsSection.className = 'section';
      const moodsLabel = document.createElement('label');
      moodsLabel.innerHTML = '<strong>Mood:</strong>';
      moodsSection.appendChild(moodsLabel);
      const moodsGroup = document.createElement('div');
      moodsGroup.className = 'button-group';
      config.moods.forEach(mood => {
        const btn = document.createElement('button');
        btn.textContent = mood;
        btn.classList.add('toggle-btn');
        btn.addEventListener('click', () => {
          btn.classList.toggle('selected');
        });
        moodsGroup.appendChild(btn);
      });
      moodsSection.appendChild(moodsGroup);
      container.appendChild(moodsSection);
    }

    // --- Calendar & Prediction Logic ---
    function getCycleSummary(startDate, cycleLength) {
      const logs = getLogs();
      const periodDates = Object.entries(logs).filter(([_, v]) => v.period).map(([d]) => new Date(d)).sort((a, b) => a - b);
      let avgCycle = cycleLength;
      if (periodDates.length > 1) {
        let total = 0;
        for (let i = 1; i < periodDates.length; i++) {
          total += (periodDates[i] - periodDates[i - 1]) / (1000 * 60 * 60 * 24);
        }
        avgCycle = Math.round(total / (periodDates.length - 1));
      }
      let lastPeriod = periodDates.length ? periodDates[periodDates.length - 1] : (startDate ? new Date(startDate) : null);
      let nextPeriod = lastPeriod ? new Date(lastPeriod) : null;
      if (nextPeriod) nextPeriod.setDate(nextPeriod.getDate() + avgCycle);
      const fertileStart = nextPeriod ? new Date(nextPeriod) : null;
      if (fertileStart) fertileStart.setDate(fertileStart.getDate() - 14 - 5);
      const fertileEnd = nextPeriod ? new Date(nextPeriod) : null;
      if (fertileEnd) fertileEnd.setDate(fertileEnd.getDate() - 14 + 6);
      return {
        nextPeriod: nextPeriod ? nextPeriod.toLocaleDateString() : 'N/A',
        nextFertile: (fertileStart && fertileEnd) ? (fertileStart.toLocaleDateString() + ' - ' + fertileEnd.toLocaleDateString()) : 'N/A',
        avgCycle,
        lastPeriod: lastPeriod ? lastPeriod.toLocaleDateString() : 'N/A'
      };
    }

    // --- Enhanced Calendar ---
    function renderCalendar(startDate, cycleLength) {
      calendar.innerHTML = '';
      const start = new Date(startDate);
      const daysToShow = 42;
      const today = new Date();
      const logs = getLogs();
      // Find all period starts in logs for predictions
      const periodDates = Object.entries(logs).filter(([_, v]) => v.period).map(([d]) => new Date(d)).sort((a, b) => a - b);
      let avgCycle = cycleLength;
      if (periodDates.length > 1) {
        let total = 0;
        for (let i = 1; i < periodDates.length; i++) {
          total += (periodDates[i] - periodDates[i - 1]) / (1000 * 60 * 60 * 24);
        }
        avgCycle = Math.round(total / (periodDates.length - 1));
      }
      // Next period prediction
      let lastPeriod = periodDates.length ? periodDates[periodDates.length - 1] : start;
      let nextPeriod = new Date(lastPeriod);
      nextPeriod.setDate(nextPeriod.getDate() + avgCycle);
      // Next fertile window
      const fertileStart = new Date(nextPeriod);
      fertileStart.setDate(fertileStart.getDate() - 14 - 5);
      const fertileEnd = new Date(nextPeriod);
      fertileEnd.setDate(fertileEnd.getDate() - 14 + 6);
      for (let i = 0; i < daysToShow; i++) {
        const currentDate = new Date(start);
        currentDate.setDate(start.getDate() + i);
        const dateStr = currentDate.toISOString().slice(0, 10);
        const div = document.createElement('div');
        div.classList.add('day');
        div.textContent = currentDate.getDate();
        // Today highlight
        if (
          currentDate.getDate() === today.getDate() &&
          currentDate.getMonth() === today.getMonth() &&
          currentDate.getFullYear() === today.getFullYear()
        ) {
          div.style.border = '2px solid #6c5ce7';
        }
        // User-logged period days
        if (logs[dateStr] && logs[dateStr].period) {
          div.classList.add('period');
          div.innerHTML += `<span class='emoji'>🩸</span>`;
        }
        // Predicted period days
        if (
          currentDate >= nextPeriod &&
          currentDate < new Date(nextPeriod.getTime() + 5 * 24 * 60 * 60 * 1000)
        ) {
          div.style.background = '#ffb3c6';
          div.style.color = '#fff';
        }
        // Fertile window
        if (currentDate >= fertileStart && currentDate <= fertileEnd) {
          div.style.background = '#4caf50';
          div.style.color = '#fff';
        }
        // Ovulation day
        if (
          currentDate.getTime() ===
          new Date(fertileStart.getTime() + 6 * 24 * 60 * 60 * 1000).getTime()
        ) {
          div.style.background = 'pink';
          div.innerHTML += `<span class='emoji'>🥚</span>`;
        }
        // Click to log/view
        div.style.cursor = 'pointer';
        div.onclick = () => openLogModal(dateStr);
        calendar.appendChild(div);
      }
    }

    // Multi-Month View Logic
(function() {
  const toggleBtn = document.getElementById('toggleViewBtn');
  const calendarDiv = document.getElementById('calendar');
  const multiMonthDiv = document.getElementById('multiMonthCalendar');
  const navDiv = document.getElementById('multiMonthNav');
  const prevBtn = document.getElementById('prevMultiMonth');
  const nextBtn = document.getElementById('nextMultiMonth');
  const label = document.getElementById('multiMonthLabel');
  let multiMonthMode = true;
  let multiMonthStart = new Date();
  multiMonthStart.setDate(1);

  function renderMultiMonth() {
    multiMonthDiv.innerHTML = '';
    const monthsToShow = 3;
    let months = [];
    let labelText = '';
    for (let i = 0; i < monthsToShow; i++) {
      const date = new Date(multiMonthStart.getFullYear(), multiMonthStart.getMonth() + i, 1);
      months.push(date);
      labelText += date.toLocaleString('default', { month: 'long' }) + ' ' + date.getFullYear();
      if (i < monthsToShow - 1) labelText += ' / ';
    }
    label.textContent = labelText;
    months.forEach(date => {
      const monthDiv = document.createElement('div');
      monthDiv.className = 'calendar';
      monthDiv.style.display = 'inline-block';
      monthDiv.style.verticalAlign = 'top';
      monthDiv.style.margin = '0 10px 20px 0';
      // Use your existing renderCalendar logic, but for a specific month/year
      renderCalendarForMonth(date.getFullYear(), date.getMonth(), monthDiv);
      multiMonthDiv.appendChild(monthDiv);
    });
  }

  function renderCalendarForMonth(year, month, container) {
    // This is a simplified version of your calendar rendering logic
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const today = new Date();
    const logs = getLogs();
    const periodDates = Object.entries(logs).filter(([_, v]) => v.period).map(([d]) => new Date(d)).sort((a, b) => a - b);
    let avgCycle = parseInt(document.getElementById('cycleLengthInput').value) || 28;
    if (periodDates.length > 1) {
      let total = 0;
      for (let i = 1; i < periodDates.length; i++) {
        total += (periodDates[i] - periodDates[i - 1]) / (1000 * 60 * 60 * 24);
      }
      avgCycle = Math.round(total / (periodDates.length - 1));
    }
    let lastPeriod = periodDates.length ? periodDates[periodDates.length - 1] : null;
    let nextPeriod = lastPeriod ? new Date(lastPeriod) : null;
    if (nextPeriod) nextPeriod.setDate(nextPeriod.getDate() + avgCycle);
    const fertileStart = nextPeriod ? new Date(nextPeriod) : null;
    if (fertileStart) fertileStart.setDate(fertileStart.getDate() - 14 - 5);
    const fertileEnd = nextPeriod ? new Date(nextPeriod) : null;
    if (fertileEnd) fertileEnd.setDate(fertileEnd.getDate() - 14 + 6);
    const grid = document.createElement('div');
    grid.className = 'calendar';
    grid.style.display = 'grid';
    grid.style.gridTemplateColumns = 'repeat(7, 1fr)';
    grid.style.gap = '10px';
    // Empty placeholders for week alignment
    const firstDay = new Date(year, month, 1).getDay();
    for (let i = 0; i < firstDay; i++) {
      grid.appendChild(document.createElement('div'));
    }
    for (let d = 1; d <= daysInMonth; d++) {
      const currentDate = new Date(year, month, d);
      const div = document.createElement('div');
      div.classList.add('day');
      div.textContent = d;
      // Today highlight
      if (
        currentDate.getDate() === today.getDate() &&
        currentDate.getMonth() === today.getMonth() &&
        currentDate.getFullYear() === today.getFullYear()
      ) {
        div.style.border = '2px solid #6c5ce7';
      }
      // User-logged period days
      if (logs[currentDate.toISOString().slice(0, 10)] && logs[currentDate.toISOString().slice(0, 10)].period) {
        div.classList.add('period');
        div.innerHTML += `<span class='emoji'>🩸</span>`;
      }
      // Predicted period days
      if (
        nextPeriod &&
        currentDate >= nextPeriod &&
        currentDate < new Date(nextPeriod.getTime() + 5 * 24 * 60 * 60 * 1000)
      ) {
        div.style.background = '#ffb3c6';
        div.style.color = '#fff';
      }
      // Fertile window
      if (fertileStart && fertileEnd && currentDate >= fertileStart && currentDate <= fertileEnd) {
        div.style.background = '#4caf50';
        div.style.color = '#fff';
      }
      // Ovulation day
      if (
        fertileStart &&
        currentDate.getTime() ===
        new Date(fertileStart.getTime() + 6 * 24 * 60 * 60 * 1000).getTime()
      ) {
        div.style.background = 'pink';
        div.innerHTML += `<span class='emoji'>🥚</span>`;
      }
      div.style.cursor = 'pointer';
      div.onclick = () => openLogModal(currentDate.toISOString().slice(0, 10));
      grid.appendChild(div);
    }
    container.appendChild(grid);
    // Add month label
    const label = document.createElement('div');
    label.style.textAlign = 'center';
    label.style.fontWeight = 'bold';
  }

})();
  </script>
</body>
</html>
