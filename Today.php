<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Smart Menstrual Tracker Calendar</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #fff;
      margin: 0;
      padding: 0;
    }
    h2 {
      background-color: #f76c8f;
      color: white;
      padding: 35px;
      text-align: center;
      margin: 0;
    }
    .controls {
      padding: 15px;
      background: #fff0f5;
      text-align: center;
    }
    .controls label {
      margin: 10px;
      font-weight: bold;
    }
    .controls input, .controls select {
      padding: 5px;
      margin-left: 5px;
    }
    .multi-month-nav {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      margin-bottom: 18px;
    }
    .multi-month-nav button {
      font-size: 1rem;
      padding: 4px 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      background: #fff;
      cursor: pointer;
    }
    #multiMonthCalendar {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      padding: 20px;
      gap: 20px;
    }
    .month {
      border: 1px solid #ccc;
      border-radius: 8px;
      width: 320px;
      background: #fefefe;
      padding: 10px;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }
    .month h3 {
      margin: 0 0 10px 0;
      background: #fddde6;
      padding: 8px;
      border-radius: 5px;
    }
    .days-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 5px;
    }
    .day {
      padding: 10px;
      border-radius: 50%;
      background: #f3f3f3;
      cursor: pointer;
      font-size: 14px;
      text-align: center;
    }
    .period {
      background-color: #f88;
      color: white;
    }
    .ovulation {
      border: 2px dashed #0aa;
    }
    .fertile {
      background-color: #b3e5fc;
    }
    #closeBtn {
      position: fixed;
      top: 18px;
      left: 18px;
      font-size: 2.2rem;
      color: #d63384;
      text-decoration: none;
      background: #fff0f5;
      border-radius: 50%;
      width: 44px;
      height: 44px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 8px rgba(214,51,132,0.08);
      z-index: 1000;
      transition: background 0.2s, color 0.2s;
    }
    #closeBtn:hover {
      background: #d63384;
      color: #fff;
    }
  </style>
</head>
<body>
  <a href="index.php" id="closeBtn" title="Back to Home">&times;</a>
  <h2>Smart Menstrual Tracker Calendar</h2>

  <?php
  session_start();
  require_once 'db_connect.php';

  date_default_timezone_set('UTC');

  if (!isset($_SESSION['user_id'])) {
      http_response_code(403);
      exit('Not logged in');
  }

  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['first_period_date'])) {
      echo "<div style='color:red;'>DEBUG: Received date = " . htmlspecialchars($_POST['first_period_date']) . "</div>";
      $user_id = $_SESSION['user_id'];
      $first_period_date = $_POST['first_period_date'];

      // Update or insert user_settings
      $stmt = $conn->prepare("INSERT INTO user_settings (user_id, first_period_date) VALUES (?, ?) ON DUPLICATE KEY UPDATE first_period_date = VALUES(first_period_date)");
      $stmt->bind_param("is", $user_id, $first_period_date);
      $stmt->execute();
      $stmt->close();

      header('Location: Today.php');
      exit;
  }

  // Fetch user's first_period_date
  $first_period_date = null;
  if (isset($_SESSION['user_id'])) {
      require_once 'db_connect.php';
      $stmt = $conn->prepare("SELECT first_period_date FROM user_settings WHERE user_id = ?");
      $stmt->bind_param("i", $_SESSION['user_id']);
      $stmt->execute();
      $stmt->bind_result($first_period_date);
      $stmt->fetch();
      $stmt->close();
  }
  ?>
  <!-- Remove the PHP date input form, only calendar selection allowed -->
  <form id="firstPeriodForm" method="post" style="display:none;">
    <input type="hidden" name="first_period_date" id="firstPeriodInput">
  </form>
  <div style="margin: 20px 0; text-align:center;">
    <strong>First period date:</strong>
    <span id="firstPeriodDateDisplay"><?php echo $first_period_date ? htmlspecialchars($first_period_date) : 'Please select your first period date from the calendar below.'; ?></span>
  </div>

  <form action="save_settings.php" method="post" style="display:inline;">
    <label>Cycle Length:
      <input type="number" id="cycleLength" name="cycle_length" value="28" min="21" max="40">
    </label>
    <label>Period Duration:
      <select id="periodLength" name="period_length">
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5" selected>5</option>
        <option value="6">6</option>
        <option value="7">7</option>
      </select>
    </label>
    <button type="submit" style="margin-left: 18px; padding: 6px 16px; border-radius: 8px; border: 1px solid #d63384; background: #fff0f5; color: #d63384; font-weight: 600; cursor: pointer;">Save Settings</button>
  </form>



  <div class="multi-month-nav">
    <button id="prevMultiMonth">&#8592; Prev</button>
    <span id="multiMonthLabel" style="font-weight: 600;"></span>
    <button id="nextMultiMonth">Next &#8594;</button>
  </div>

  <div id="multiMonthCalendar"></div>
  <div style="text-align:center; margin:10px 0;">
    <span id="selectedDateDisplay" style="font-weight:bold; color:#d63384;"></span>
  </div>

  <script>
    const multiMonthDiv = document.getElementById('multiMonthCalendar');
    const prevBtn = document.getElementById('prevMultiMonth');
    const nextBtn = document.getElementById('nextMultiMonth');
    const label = document.getElementById('multiMonthLabel');
    const cycleInput = document.getElementById("cycleLength");
    const periodInput = document.getElementById("periodLength");
    const selectedDateDisplay = document.getElementById('selectedDateDisplay');

    var firstPeriodDateFromPHP = <?php echo $first_period_date ? "'" . $first_period_date . "'" : "null"; ?>;
    let firstPeriodDate = null;
    if (firstPeriodDateFromPHP) {
      const parts = firstPeriodDateFromPHP.split('-');
      firstPeriodDate = new Date(
        parseInt(parts[0], 10),
        parseInt(parts[1], 10) - 1,
        parseInt(parts[2], 10)
      );
    }

    let multiMonthStart = new Date();
    multiMonthStart.setDate(1);

    function renderMultiMonth() {
      multiMonthDiv.innerHTML = '';
      const monthsToShow = 6;
      let months = [];
      let labelText = '';
      for (let i = 0; i < monthsToShow; i++) {
        const date = new Date(multiMonthStart.getFullYear(), multiMonthStart.getMonth() + i, 1);
        months.push(date);
        labelText += date.toLocaleString('default', { month: 'long' }) + ' ' + date.getFullYear();
        if (i < monthsToShow -1) labelText += ' / ';
      }
      label.textContent = labelText;
      months.forEach(date => {
        const monthDiv = document.createElement('div');
        monthDiv.className = 'month';
        // Month label
        const monthLabel = document.createElement('h3');
        monthLabel.textContent = date.toLocaleString('default', { month: 'long', year: 'numeric' });
        monthDiv.appendChild(monthLabel);
        // Days grid
        const daysGrid = document.createElement('div');
        daysGrid.className = 'days-grid';
        // Empty placeholders for week alignment
        const firstDay = new Date(date.getFullYear(), date.getMonth(), 1).getDay();
        for (let i = 0; i < firstDay; i++) {
          daysGrid.appendChild(document.createElement('div'));
        }
        const daysInMonth = new Date(date.getFullYear(), date.getMonth() + 1, 0).getDate();
        for (let d = 1; d <= daysInMonth; d++) {
          const thisDate = new Date(date.getFullYear(), date.getMonth(), d);
          const dayEl = document.createElement('div');
          dayEl.className = 'day';
          dayEl.textContent = d;
          if (firstPeriodDate && isSameDate(thisDate, firstPeriodDate)) {
            dayEl.classList.add('period');
            dayEl.style.border = '2px solid #d63384';
            dayEl.style.background = '#f76c8f';
            dayEl.style.color = '#fff';
          }
          dayEl.onclick = () => {
            // When a day is clicked, set as first period date and submit via hidden form
            // Format as YYYY-MM-DD in local time (no timezone issues)
            const year = thisDate.getFullYear();
            const month = String(thisDate.getMonth() + 1).padStart(2, '0');
            const day = String(thisDate.getDate()).padStart(2, '0');
            document.getElementById('firstPeriodInput').value = `${year}-${month}-${day}`;
            document.getElementById('firstPeriodForm').submit();
          };
          daysGrid.appendChild(dayEl);
        }
        monthDiv.appendChild(daysGrid);
        multiMonthDiv.appendChild(monthDiv);
      });
      applyPrediction();
    }

    function isSameDate(d1, d2) {
      return d1 && d2 && d1.getDate() === d2.getDate() &&
             d1.getMonth() === d2.getMonth() &&
             d1.getFullYear() === d2.getFullYear();
    }

    function applyPrediction() {
      if (!firstPeriodDate) return;
      const cycleLength = parseInt(cycleInput.value);
      const periodDays = parseInt(periodInput.value);
      // Find the earliest date shown and the latest date shown in the multi-month view
      const months = document.querySelectorAll('.month');
      if (months.length === 0) return;
      const firstMonthTitle = months[0].querySelector('h3').textContent;
      const lastMonthTitle = months[months.length - 1].querySelector('h3').textContent;
      const [firstMonthName, firstYear] = firstMonthTitle.split(' ');
      const [lastMonthName, lastYear] = lastMonthTitle.split(' ');
      const firstMonthIdx = new Date(Date.parse(firstMonthName + ' 1, 2020')).getMonth();
      const lastMonthIdx = new Date(Date.parse(lastMonthName + ' 1, 2020')).getMonth();
      const firstVisibleDate = new Date(parseInt(firstYear), firstMonthIdx, 1);
      const lastVisibleDate = new Date(parseInt(lastYear), lastMonthIdx + 1, 0); // last day of last month

      // Start from the selected first period date
      let predictionDate = new Date(firstPeriodDate);
      // Go back one cycle to ensure we cover the visible range
      predictionDate.setDate(predictionDate.getDate() - cycleLength);

      while (predictionDate <= lastVisibleDate) {
        // Mark period days
        for (let i = 0; i < periodDays; i++) {
          const pd = new Date(predictionDate);
          pd.setDate(predictionDate.getDate() + i);
          if (pd >= firstVisibleDate && pd <= lastVisibleDate) {
            markDate(pd, 'period');
          }
        }
        // Ovulation day (14th day after start, so add 13)
        const ovulation = new Date(predictionDate);
        ovulation.setDate(predictionDate.getDate() + 13);
        if (ovulation >= firstVisibleDate && ovulation <= lastVisibleDate) {
          markDate(ovulation, 'ovulation');
        }
        // Fertile window: days 10–13 and 15–16 after start (skip 14th, ovulation)
        for (let i = 9; i <= 12; i++) { // days 10–13
          const fertile = new Date(predictionDate);
          fertile.setDate(predictionDate.getDate() + i);
          if (fertile >= firstVisibleDate && fertile <= lastVisibleDate) {
            markDate(fertile, 'fertile');
          }
        }
        for (let i = 14; i <= 15; i++) { // days 15–16
          const fertile = new Date(predictionDate);
          fertile.setDate(predictionDate.getDate() + i);
          if (fertile >= firstVisibleDate && fertile <= lastVisibleDate) {
            markDate(fertile, 'fertile');
          }
        }
        // Next cycle
        predictionDate.setDate(predictionDate.getDate() + cycleLength);
      }
    }

    function markDate(date, className) {
      // Only mark if the date is visible in the current multi-month view
      const months = document.querySelectorAll('.month');
      months.forEach(month => {
        const title = month.querySelector('h3').textContent;
        const [monthName, year] = title.split(' ');
        const mIndex = new Date(Date.parse(monthName + ' 1, 2020')).getMonth();
        if (date.getFullYear() == year && date.getMonth() == mIndex) {
          const days = month.querySelectorAll('.day');
          days.forEach(dayEl => {
            if (parseInt(dayEl.textContent) === date.getDate()) {
              if (!isSameDate(date, firstPeriodDate)) {
                dayEl.classList.add(className);
              }
            }
          });
        }
      });
    }

    function updateSelectedDateDisplay() {
      const display = document.getElementById('firstPeriodDateDisplay');
      if (firstPeriodDate) {
        selectedDateDisplay.textContent = 'First period date selected: ' + firstPeriodDate.toLocaleDateString();
        if (display) display.textContent = firstPeriodDate.toISOString().slice(0, 10);
      } else {
        selectedDateDisplay.textContent = 'Please select your first period date from the calendar above.';
        if (display) display.textContent = 'Please select your first period date from the calendar below.';
      }
    }

    prevBtn.onclick = function() {
      multiMonthStart.setMonth(multiMonthStart.getMonth() - 6);
      renderMultiMonth();
      updateSelectedDateDisplay();
    };
    nextBtn.onclick = function() {
      multiMonthStart.setMonth(multiMonthStart.getMonth() + 6);
      renderMultiMonth();
      updateSelectedDateDisplay();
    };
    cycleInput.oninput = periodInput.onchange = () => {
      renderMultiMonth();
      updateSelectedDateDisplay();
    };

    // Initialize
    renderMultiMonth();
    updateSelectedDateDisplay();
  </script>
</body>
</html>



