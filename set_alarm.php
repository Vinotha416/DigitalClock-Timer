<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clock_timer_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';
$alarm_time = '';
$reminder_message = '';

if(isset($_POST['user_name'], $_POST['hours'], $_POST['minutes'], $_POST['seconds'], $_POST['format'], $_POST['reminder_message'])) {
    $user_name = $conn->real_escape_string($_POST['user_name']);
    $hours = str_pad($_POST['hours'], 2, "0", STR_PAD_LEFT);
    $minutes = str_pad($_POST['minutes'], 2, "0", STR_PAD_LEFT);
    $seconds = str_pad($_POST['seconds'], 2, "0", STR_PAD_LEFT);
    $format = $_POST['format'];
    $reminder_message = $conn->real_escape_string($_POST['reminder_message']);

    // Convert 12-hour to 24-hour format
    if($format == '12'){
        if(isset($_POST['ampm'])){
            $ampm = $_POST['ampm'];
            if($ampm === 'PM' && $hours != 12){
                $hours += 12;
            }
            if($ampm === 'AM' && $hours == 12){
                $hours = 0;
            }
        }
    }

    $alarm_time = "$hours:$minutes:$seconds";

    $sql = "INSERT INTO alarms (user_name, alarm_time, format, reminder_message) 
            VALUES ('$user_name','$alarm_time','$format','$reminder_message')";
    if($conn->query($sql) === TRUE){
        $message = "Reminder set for $alarm_time ($format-hour): \"$reminder_message\"";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Set Alarm - Digital Clock</title>
<style>
body {
    margin:0;
    padding:0;
    font-family: Arial, sans-serif;
    background: url('https://i.etsystatic.com/61387038/r/il/7ee783/7132440638/il_fullxfull.7132440638_molr.jpg') no-repeat center center fixed;
    background-size: cover;
    color:white;
    min-height:100vh;
    display:flex;
    flex-direction:column;
    text-align:center;
}
header {
    background: rgba(0,0,0,0.7);
    padding: 20px 0;
    font-size: 2rem;
    font-weight: bold;
    box-shadow: 0 2px 5px rgba(0,0,0,0.5);
}
.container {
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    padding:20px;
}
h2 { margin-bottom:30px; text-shadow: 2px 2px 8px rgba(0,0,0,0.7); }
form { display:flex; flex-direction:column; align-items:center; }
input, select, textarea {
    padding:10px; font-size:1rem; border-radius:5px;
    border:none; margin:5px; color:black;
}
textarea { width:250px; resize:none; }
button, a.btn {
    display:inline-block; padding:12px 30px;
    background: rgba(27, 27, 26, 0.91);
    color:#fff; text-decoration:none; font-size:1.1rem;
    border-radius:5px; margin:10px; cursor:pointer;
    border:none; transition:0.3s;
}
button:hover, a.btn:hover { background: rgba(66, 66, 69, 0.85); }
.message { margin-top:15px; font-size:1.2rem; color:#0f0; text-align:center; max-width:400px; word-wrap: break-word; }
footer { background: rgba(0,0,0,0.7); padding: 15px 0; font-size:1rem; box-shadow: 0 -2px 5px rgba(0,0,0,0.5); }
</style>
</head>
<body>
<header>Set Reminder ⏰</header>

<div class="container">
    <h2>Create Your Reminder</h2>
    <form method="post" action="">
        <input type="text" name="user_name" placeholder="Enter your name" required>
        <div>
            <input type="number" name="hours" min="0" max="12" placeholder="HH" required>
            <input type="number" name="minutes" min="0" max="59" placeholder="MM" required>
            <input type="number" name="seconds" min="0" max="59" placeholder="SS" required>
        </div>
        <select name="format">
            <option value="12">12-Hour</option>
            <option value="24">24-Hour</option>
        </select>
        <select name="ampm">
            <option value="AM">AM</option>
            <option value="PM">PM</option>
        </select>
        <textarea name="reminder_message" rows="2" placeholder="Enter your reminder message" required></textarea>
        <button type="submit">Set Reminder</button>
    </form>

    <?php if($message) echo "<div class='message'>$message</div>"; ?>

    <a href="dashboard.php" class="btn">⬅ Back</a>
</div>

<!-- Alarm Sound -->
<audio id="alarmSound" src="alarm.mp3" preload="auto"></audio>

<script>
<?php if($alarm_time != ''): ?>
    let alarmTime = "<?php echo $alarm_time; ?>";
    let reminderMsg = "<?php echo $reminder_message; ?>";
    let audio = document.getElementById("alarmSound");

    setInterval(() => {
        let now = new Date();
        let current = now.getHours().toString().padStart(2,'0') + ":" +
                      now.getMinutes().toString().padStart(2,'0') + ":" +
                      now.getSeconds().toString().padStart(2,'0');

        if(current === alarmTime){
            alert("⏰ Reminder: " + reminderMsg);
            audio.play();
        }
    }, 1000);
<?php endif; ?>
</script>

<footer>&copy; <?php echo date("Y"); ?> Digital Clock & Timer</footer>
</body>
</html>
