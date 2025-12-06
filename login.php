<?php
session_start();
include 'db.php';
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Digital Clock & Timer</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSHdFcpPpvAHlQa3mHkrXT-B7U0_RzQI85ulQ&s') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            color: #181818ff;
        }
        header {
            text-align: center;
            padding: 20px;
            font-size: 22px;
            font-weight: bold;
            color: #fefafaff;
        }
        .login-box {
            width: 380px;
            margin: 80px auto;
            background: rgba(176, 182, 248, 0.92);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.3);
            text-align: center;
        }
        h2 {
            margin-bottom: 10px;
            color: #333;
        }
        input[type=text], input[type=password] {
            width: 85%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 90%;
            padding: 10px;
            background: #057fe3ff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #96e0f9ff;
        }
        .register-link {
            margin-top: 15px;
            font-size: 14px;
        }
        .register-link a {
            color: #0078d7;
            text-decoration: none;
            font-weight: bold;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        .error {
            color: red;
            margin: 10px 0;
        }
        footer {
            text-align: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.8);
            position: fixed;
            bottom: 0;
            width: 100%;
            font-size: 14px;
            color: #444;
        }
    </style>
</head>
<body>
    <header>
        Welcome to Digital Clock & Timer ⏰ – Manage your time smarter!
    </header>

    <div class="login-box">
        <h2>Login</h2>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Enter Username" required><br>
            <input type="password" name="password" placeholder="Enter Password" required><br>
            <button type="submit">Login</button>
        </form>
        <div class="register-link">
            Don’t have an account? <a href="register.php">Register</a>
        </div>
    </div>

    <footer>
        Digital Clock & Timer – Track, Schedule, and Stay Ahead Every Second!
    </footer>
</body>
</html>
