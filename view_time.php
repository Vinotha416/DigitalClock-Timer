<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Digital Clock & Timer</title>
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Arial', sans-serif;
        background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRaIJ9RCTBP6Ias7QgGuCSz-if3bJYfT2wINA&s') no-repeat center center fixed;
        background-size: cover;
        color: #302e2eff;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        text-align: center;
    }

    header {
        background: rgba(246, 238, 238, 0.7);
        padding: 20px 0;
        font-size: 2rem;
        font-weight: bold;
        box-shadow: 0 2px 5px rgba(0,0,0,0.5);
    }

    .clock-container {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .clock {
        font-size: 5rem;
        font-weight: bold;
        margin-bottom: 20px;
        text-shadow: 3px 3px 15px rgba(252, 247, 247, 0.8);
    }

    .date {
        font-size: 2rem;
        margin-bottom: 40px;
        text-shadow: 2px 2px 8px rgba(255, 246, 246, 0.7);
    }

    .back-btn, .format-btn {
        display: inline-block;
        padding: 12px 25px;
        background: rgba(6, 63, 186, 0.92);
        color: #fff;
        text-decoration: none;
        font-size: 1.1rem;
        border-radius: 5px;
        margin: 5px;
        cursor: pointer;
        transition: 0.3s;
    }

    .back-btn:hover, .format-btn:hover {
        background: rgba(78, 105, 253, 0.85);
    }

    footer {
        background: rgba(240, 233, 233, 0.7);
        padding: 15px 0;
        font-size: 1rem;
        box-shadow: 0 -2px 5px rgba(0,0,0,0.5);
    }
</style>
</head>
<body>

<header>
    ⏰ Digital Clock & Timer
</header>

<div class="clock-container">
    <div class="clock" id="clock">00:00:00</div>
    <div class="date" id="date">Loading date...</div>

    <!-- Format buttons -->
    <div>
        <button class="format-btn" onclick="setFormat('12')">12-Hour Format</button>
        <button class="format-btn" onclick="setFormat('24')">24-Hour Format</button>
    </div>

    <!-- Back button -->
    <a href="dashboard.php" class="back-btn">⬅ Back</a>
</div>

<!-- Alarm music -->
<audio id="alarm-sound" src="alarm.mp3" preload="auto"></audio>

<footer>
    &copy; <?php echo date("Y"); ?> Digital Clock & Timer
</footer>

<script>
    let timeFormat = '24'; // default format
    let alarmTriggered = false; // ensure music plays only once

    function setFormat(format) {
        timeFormat = format;
    }

    function updateClock() {
        const now = new Date();
        let hours = now.getHours();
        let minutes = now.getMinutes();
        let seconds = now.getSeconds();
        let ampm = '';

        if(timeFormat === '12') {
            ampm = hours >= 12 ? ' PM' : ' AM';
            hours = hours % 12;
            hours = hours ? hours : 12; // 0 should be 12
        }

        hours = hours < 10 ? '0' + hours : hours;
        minutes = minutes < 10 ? '0' + minutes : minutes;
        seconds = seconds < 10 ? '0' + seconds : seconds;

        document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}${ampm}`;

        // Date with day
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const dateStr = now.toLocaleDateString('en-US', options);
        document.getElementById('date').textContent = dateStr;

        // --- Music alarm check ---
        const currentTime = `${hours}:${minutes}:${seconds}`;
        const alarmTime = '15:30:00'; // <-- hardcoded example alarm (24-hour)
        if(timeFormat === '24' && currentTime === alarmTime && !alarmTriggered) {
            document.getElementById('alarm-sound').play();
            alert("⏰ Alarm! Time reached!");
            alarmTriggered = true;
        }
    }

    // Initial call
    updateClock();
    setInterval(updateClock, 1000);
</script>

</body>
</html>
