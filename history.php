<?php
// history.php
$servername = "localhost";
$username = "root";  // default in XAMPP
$password = "";      // default in XAMPP
$dbname = "clock_timer_db";

// Create DB connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch reminders
$reminders = $conn->query("SELECT * FROM reminders ORDER BY reminder_time DESC");

// Fetch alarms
$alarms = $conn->query("SELECT * FROM alarms ORDER BY alarm_time DESC");

// Fetch countdowns
$countdowns = $conn->query("SELECT * FROM countdowns ORDER BY completed_at DESC");

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>History - Digital Clock & Timer</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQQ92jActVAMRgcJWHQlWFS_TbnNXrg-1dL6Q&s') no-repeat center center fixed;
      background-size: cover;
      color: black;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      text-align: center;
    }
    header, footer {
      background: rgba(177, 164, 164, 0.7);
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
      margin: 100px auto 70px auto;
      width: 90%;
      max-width: 1000px;
      background: rgba(133, 127, 127, 0.85);
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 15px #fcf1f1ff;
    }
    h2 {
      margin-top: 30px;
      color: #0077ffff;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin: 15px 0;
    }
    th, td {
      border: 1px solid #f8ececff;
      padding: 10px;
      text-align: center;
    }
    th {
      background: #cec7c7ff;
    }
    tr:nth-child(even) {
      background: rgba(255, 255, 255, 0.05);
    }
    .back-btn {
      padding: 10px 20px;
      background: #007bff;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      margin-top: 20px;
      display: inline-block;
    }
    .back-btn:hover { background: #0056b3; }
  </style>
</head>
<body>
  <header>
    <h1>📜 History - Digital Clock & Timer</h1>
  </header>

  <div class="container">
    <h2>📝 Reminders</h2>
    <table>
      <tr><th>ID</th><th>Message</th><th>Reminder Time</th><th>Created At</th></tr>
      <?php if ($reminders->num_rows > 0): ?>
        <?php while($row = $reminders->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['message']) ?></td>
            <td><?= $row['reminder_time'] ?></td>
            <td><?= $row['created_at'] ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="4">No reminders found</td></tr>
      <?php endif; ?>
    </table>

    <h2>⏰ Alarms</h2>
    <table>
      <tr><th>ID</th><th>Time</th><th>Message</th><th>Created At</th></tr>
      <?php if ($alarms->num_rows > 0): ?>
        <?php while($row = $alarms->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['alarm_time'] ?></td>
            <td><?= htmlspecialchars($row['reminder_message']) ?></td>
            <td><?= $row['created_at'] ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="4">No alarms found</td></tr>
      <?php endif; ?>
    </table>

    <h2>⏳ Countdowns</h2>
    <table>
      <tr><th>ID</th><th>Duration (sec)</th><th>Completed At</th></tr>
      <?php if ($countdowns->num_rows > 0): ?>
        <?php while($row = $countdowns->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['duration_seconds'] ?></td>
            <td><?= $row['completed_at'] ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="3">No countdowns found</td></tr>
      <?php endif; ?>
    </table>

    <a href="dashboard.php" class="back-btn">⬅ Back</a>
  </div>

  <footer>
    <p>&copy; 2025 Digital Clock & Timer</p>
  </footer>
</body>
</html>
