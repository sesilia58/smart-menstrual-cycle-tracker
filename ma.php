<?php
// Get today's date
$today = new DateTime();

// Find the start of the week (change to 'Sunday this week' if you want Sunday as the first day)
$startOfWeek = clone $today;
$startOfWeek->modify('Monday this week');

// Build an array of the week days (Monday to Sunday)
$weekDays = [];
for ($i = 0; $i < 7; $i++) {
    $day = clone $startOfWeek;
    $day->modify("+$i day");
    $weekDays[] = $day;
}

// Example: Next period in 6 days (make this dynamic as needed)
$daysToPeriod = 6;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Period Tracker</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #fbeffb 0%, #f7f7fa 100%);
            min-height: 100vh;
            color: #222;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 20px 10px 20px;
        }
        .profile, .calendar {
            width: 36px;
            height: 36px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .date-title {
            font-size: 1.3em;
            font-weight: 600;
            letter-spacing: 1px;
        }
        .week-bar {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin: 0 20px 30px 20px;
            position: relative;
        }
        .week-day {
            flex: 1;
            text-align: center;
            color: #aaa;
            font-size: 0.9em;
            font-weight: 500;
        }
        .week-date {
            flex: 1;
            text-align: center;
            margin-top: 4px;
            position: relative;
        }
        .today {
            color: #fff !important;
            background: #eeb7d2;
            border-radius: 50%;
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.1em;
            box-shadow: 0 2px 8px rgba(209,107,165,0.10);
            position: relative;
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
        .main-info {
            text-align: center;
            margin: 40px 0 18px 0;
        }
        .main-info .big {
            font-size: 2.5em;
            font-weight: bold;
            margin: 0;
        }
        .main-info .small {
            font-size: 1.1em;
            margin: 0 0 10px 0;
        }
        .subtext {
            text-align: center;
            color: #444;
            font-size: 1.1em;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .arrow {
            font-size: 1.2em;
            color: #eeb7d2;
        }
        .log-btn {
            display: block;
            margin: 0 auto;
            background: #ff5e99;
            color: #fff;
            border: none;
            border-radius: 22px;
            padding: 14px 40px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(255,94,153,0.10);
            transition: background 0.2s;
        }
        .log-btn:hover {
            background: #eeb7d2;
        }
        @media (max-width: 600px) {
            .header, .week-bar {
                margin: 0 6px;
                padding: 0 6px;
            }
            .main-info {
                margin: 30px 0 10px 0;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="profile">🐰</div>
        <div class="date-title"><?php echo $today->format('F j'); ?></div>
        <div class="calendar">&#128197;</div>
    </div>
    <div class="week-bar">
        <?php
        $daysShort = ['M','T','W','T','F','S','S'];
        foreach ($weekDays as $i => $day):
        ?>
            <div style="flex:1;">
                <div class="week-day">
                    <?php echo $daysShort[$i]; ?>
                    <?php if ($day->format('Y-m-d') === $today->format('Y-m-d')): ?>
                        <div class="today-label">TODAY</div>
                    <?php endif; ?>
                </div>
                <div class="week-date">
                    <?php if ($day->format('Y-m-d') === $today->format('Y-m-d')): ?>
                        <span class="today"><?php echo $day->format('d'); ?>
                            <span class="heart">&#10084;</span>
                        </span>
                    <?php else: ?>
                        <span><?php echo $day->format('d'); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="main-info">
        <div class="small">Period in</div>
        <div class="big"><?php echo $daysToPeriod; ?> days</div>
    </div>
    <div class="subtext">
        Find out what signals that your cycle is ending
        <span class="arrow">&#8250;</span>
    </div>
    <button class="log-btn">Log period</button>
</body>
</html>
