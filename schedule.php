<?php
// schedule.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clock_timer_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $_POST['message'];
    $reminder_time = $_POST['reminder_time'];

    $sql = "INSERT INTO reminders (message, reminder_time) VALUES ('$message', '$reminder_time')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('✅ Reminder set successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$reminder = $conn->query("SELECT * FROM reminders ORDER BY id DESC LIMIT 1")->fetch_assoc();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>⏰ Schedule Reminder</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: url('data:image/jpeg;base64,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') no-repeat center center fixed;
            background-size: cover;
            color: #111;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        header {
            text-align: center;
            padding: 20px;
            font-size: 22px;
            font-weight: bold;
            color: #222;
        }
        .box {
            background: rgba(251, 241, 241, 0.9);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
        }
        input, textarea, button {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
        }
        button {
            background: #28a745;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover { background: #218838; }
        .back-btn {
            background: #007bff;
        }
        .back-btn:hover { background: #0056b3; }
        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background: rgba(255,255,255,0.8);
            text-align: center;
            padding: 10px;
        }
    </style>
</head>
<body>
    <header>
    ⏰ Digital Clock & Timer Scheduler 
    </header>
    <div class="box">
        <h2>📅 Schedule a Reminder</h2>
        <form method="POST">
            <label>Reminder Message:</label><br>
            <textarea name="message" required></textarea><br>

            <label>Select Date & Time:</label><br>
            <input type="datetime-local" name="reminder_time" required><br>

            <button type="submit">Set Reminder</button>
        </form>

        <button class="back-btn" onclick="window.location.href='dashboard.php'">⬅ Back</button>
    </div>

    <footer>
        <p>&copy; 2025 Digital Clock & Timer | Reminder System</p>
    </footer>

    <!-- Hidden sound -->
    <audio id="alarmSound" src="notification.mp3" preload="auto"></audio>

    <script>
    const reminder = <?php echo json_encode($reminder); ?>;
    const alarm = document.getElementById("alarmSound");
    let triggered = false;

    // Allow notifications
    document.addEventListener("DOMContentLoaded", () => {
        if (Notification.permission !== "granted") {
            Notification.requestPermission();
        }

        // Unlock audio
        document.body.addEventListener("click", () => {
            alarm.play().then(() => {
                alarm.pause();
                alarm.currentTime = 0;
            });
        }, { once: true });
    });

    // Check every second
    setInterval(() => {
        if (!reminder) return;
        const now = new Date();
        const reminderTime = new Date(reminder.reminder_time);

        // Within ±1 second window
        if (!triggered && Math.abs(reminderTime - now) < 1000) {
            triggered = true;
            alarm.play().catch(err => console.warn("Sound blocked:", err));
            alert("⏰ Reminder: " + reminder.message);

            if (Notification.permission === "granted") {
                new Notification("⏰ Reminder", {
                    body: reminder.message,
                    icon: "https://cdn-icons-png.flaticon.com/512/1827/1827379.png"
                });
            }
        }
    }, 1000);
    </script>
</body>
</html>
