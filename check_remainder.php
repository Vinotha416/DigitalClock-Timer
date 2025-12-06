<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clock_timer_db";

$conn = new mysqli($servername, $username, $password, $dbname);
$response = ["trigger" => false, "title" => ""];

if ($conn->connect_error) {
    die(json_encode($response));
}

$current_time = date("Y-m-d H:i:s");

// Get the latest reminder that is due but not triggered yet
$sql = "SELECT * FROM reminders 
        WHERE reminder_time <= '$current_time' AND triggered = 0
        ORDER BY reminder_time ASC LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $response["trigger"] = true;
    $response["title"] = $row["title"];

    // Mark reminder as triggered
    $update = "UPDATE reminders SET triggered = 1 WHERE id = " . $row["id"];
    $conn->query($update);
}

echo json_encode($response);
$conn->close();
?>
