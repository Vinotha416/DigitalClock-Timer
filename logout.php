<?php
// logout.php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logout - Digital Clock & Timer</title>
    <meta http-equiv="refresh" content="5;url=login.php">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS9AsM9uAM_-KRo0GwIiQt0FHlZb6yyx3IfvA&s') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
            text-align: center;
        }
        header, footer {
            background: rgba(0, 0, 0, 0.7);
            padding: 15px;
            width: 100%;
            text-align: center;
            position: fixed;
            left: 0;
        }
        header {
            top: 0;
        }
        footer {
            bottom: 0;
        }
        .message-box {
            background: rgba(20, 20, 20, 0.85);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px #000;
            margin: 100px auto;
            max-width: 500px;
        }
        h1 {
            margin-bottom: 15px;
        }
        p {
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <header>
        <h1>🔒 Logout</h1>
    </header>

    <div class="message-box">
        <h1>You have been logged out</h1>
        <p>Redirecting to login page in <span id="countdown">5</span> seconds...</p>
    </div>

    <footer>
        <p>&copy; 2025 Digital Clock & Timer</p>
    </footer>

    <script>
        let timeLeft = 5;
        const countdown = document.getElementById("countdown");
        setInterval(() => {
            timeLeft--;
            countdown.textContent = timeLeft;
        }, 1000);
    </script>
</body>
</html>
