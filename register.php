<?php
include 'db.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Hash password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $hashedPassword);

    if ($stmt->execute()) {
        $message = "Registration successful! You can now <a href='login.php'>Login</a>";
    } else {
        $message = "Error: Username may already exist.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Digital Clock & Timer</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTbeBSlAoDv7SlSfdja83CB-QNiNwUrXk91NQ&s') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            color: #333;
        }
        header {
            text-align: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.8);
            font-size: 22px;
            font-weight: bold;
            color: #222;
        }
        .register-box {
            width: 380px;
            margin: 80px auto;
            background: rgba(251, 216, 243, 0.92);
            padding: 20px;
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
            background: #0e51e1ff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #08e2f6ff;
        }
        .login-link {
            margin-top: 15px;
            font-size: 14px;
        }
        .login-link a {
            color: #0078d7;
            text-decoration: none;
            font-weight: bold;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .message {
            margin: 10px 0;
            color: green;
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
        Create Your Account  – Start managing your time efficiently!
    </header>

    <div class="register-box">
        <h2>Register</h2>
        <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Enter Username" required><br>
            <input type="password" name="password" placeholder="Enter Password" required><br>
            <button type="submit">Register</button>
        </form>
        <div class="login-link">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>

    <footer>
        ⏰ Digital Clock & Timer – Plan smarter, live better!
    </footer>
</body>
</html>
