<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Digital Clock & Timer</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSmGxiNTo_Qwpu_XqZ00oYx2AZNxT_DgKzn4Q&s') no-repeat center center/cover;
            color: #fff9f9ff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background: rgba(134, 130, 130, 0.6);
            padding: 15px;
            text-align: center;
        }
        header h1 {
            margin: 0;
            font-size: 2em;
            color: #0f1010ff;
        }
        header p {
            margin-top: 5px;
            font-size: 1.1em;.
        }
        nav {
            margin-top: 10px;
        }
        nav a {
            display: inline-block;
            margin: 5px 10px;
            padding: 10px 20px;
            background: #6b8cf1ff;
            color: #f9f6f6ff;
            font-weight: bold;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
        }
        nav a:hover {
            background: #20c3f0ff;
            transform: scale(1.05);
        }
        .content {
            flex: 1;
            text-align: center;
            padding: 40px 20px;
        }
        .content h2 {
            font-size: 2em;
            margin-bottom: 15px;
            color: #161615dd;
        }
        .content p {
            font-size: 1.2em;
            line-height: 1.6;
        }
        footer {
            background: rgba(102, 94, 94, 0.6);
            text-align: center;
            padding: 15px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <header>
        <h1>Welcome, <?php echo htmlspecialchars($username); ?> 👋</h1>
        <p>Your all-in-one Digital Clock & Timer system — manage time, alarms, and tasks with ease!</p>
        <nav>
            <a href="view_time.php">⏰ View Time</a>
            <a href="set_alarm.php">⏳ Set Alarm</a>
            <a href="countdown.php">⌛ Countdown Timer</a>
            <a href="schedule.php">🗓 Schedule Tasks</a>
            <a href="history.php">📜 History</a>
            <a href="logout.php">🚪 Logout</a>
        </nav>
    </header>

    <div class="content">
        <h2>Digital Clock & Timer Dashboard</h2>
        <p>
            This project provides you with a modern and interactive platform where you can check the current time, 
            set alarms, use countdown timers, plan schedules, and track your past activities.  
            Explore the tools above and experience the power of smart time management.
        </p>
    </div>

    <footer>
        <p>© 2025 Digital Clock & Timer Project | Designed for smart time management ⏳</p>
    </footer>
</body>
</html>
