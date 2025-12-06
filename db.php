<?php
// db.php - Database connection file
$servername = "localhost";
$username = "root";   // default for XAMPP
$password = "";       // default for XAMPP
$dbname = "clock_timer_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
