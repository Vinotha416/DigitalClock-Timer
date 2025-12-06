<?php
// countdown.php
session_start();

// Database connection (for storing countdown)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $servername = "localhost";
    $username = "root"; // default in XAMPP
    $password = "";
    $dbname = "clock_timer_db";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("DB Connection failed: " . $conn->connect_error);
    }

    $duration = intval($_POST['duration_seconds']);

    $stmt = $conn->prepare("INSERT INTO countdowns (duration_seconds) VALUES (?)");
    $stmt->bind_param("i", $duration);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    echo "Saved";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Countdown Timer ⏳</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRUPP0aKeCZLghJXzm7X3Gl2U77OyBNqqSyCA&s') no-repeat center center fixed;
      background-size: cover;
      color: #0a0909ff;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      text-align: center;
    }
    header, footer {
      background: rgba(250, 248, 208, 0.88);
      padding: 15px;
      width: 100%;
      text-align: center;
      position: fixed;
      left: 0;
    }
    header { top: 0; }
    footer { bottom: 0; }
    .container {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 20px;
      margin-top: 80px;
      margin-bottom: 80px;
    }
    .timer-display {
      font-size: 4rem;
      font-weight: bold;
      margin: 20px 0;
      text-shadow: 0 0 15px rgba(0,0,0,0.7);
    }
    input {
      width: 100px;
      padding: 10px;
      margin: 5px;
      border: none;
      border-radius: 5px;
      text-align: center;
      font-size: 1.2rem;
    }
    button {
      padding: 12px 25px;
      background: #28a745;
      color: #fff;
      border: none;
      border-radius: 5px;
      margin: 10px;
      cursor: pointer;
      font-size: 1.1rem;
      transition: 0.3s;
    }
    button:hover { background: #218838; }
    .back-btn {
      background: #007bff;
    }
    .back-btn:hover { background: #0056b3; }
    .message {
      margin-top: 20px;
      font-size: 1.5rem;
      color: #ffd700;
    }
  </style>
</head>
<body>
  <header>
    <h1>⏳ Countdown Timer</h1>
  </header>

  <div class="container">
    <div>
      <input type="number" id="minutes" placeholder="Minutes" min="0">
      <input type="number" id="seconds" placeholder="Seconds" min="0" max="59">
    </div>
    <button onclick="startCountdown()">Start Countdown</button>
    <button class="back-btn" onclick="window.location.href='dashboard.php'">⬅ Back</button>

    <div class="timer-display" id="timer">00:00</div>
    <div class="message" id="message"></div>
  </div>

  <footer>
    <p>&copy; 2025 Digital Clock & Timer</p>
  </footer>

  <!-- Hidden Audio for Alarm -->
  <audio id="alarmSound" src="countdown.mp3" preload="auto"></audio>

  <script>
    let countdownInterval;

    function startCountdown() {
      clearInterval(countdownInterval);

      let minutes = parseInt(document.getElementById("minutes").value) || 0;
      let seconds = parseInt(document.getElementById("seconds").value) || 0;

      let totalSeconds = minutes * 60 + seconds;
      let originalDuration = totalSeconds; // store for DB

      if (totalSeconds <= 0) {
        alert("Please set a valid countdown time!");
        return;
      }

      countdownInterval = setInterval(() => {
        if (totalSeconds <= 0) {
          clearInterval(countdownInterval);
          document.getElementById("timer").textContent = "00:00";
          document.getElementById("message").textContent = "⏰ Time's up!";
          document.getElementById("alarmSound").play();

          // Save to DB
          fetch("countdown.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "duration_seconds=" + encodeURIComponent(originalDuration)
          }).then(res => res.text()).then(data => {
            console.log("Saved:", data);
          });
        } else {
          totalSeconds--;
          let m = Math.floor(totalSeconds / 60);
          let s = totalSeconds % 60;
          document.getElementById("timer").textContent =
            (m < 10 ? "0" : "") + m + ":" + (s < 10 ? "0" : "") + s;
        }
      }, 1000);
    }
  </script>
</body>
</html>
