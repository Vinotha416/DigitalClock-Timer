<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clock_timer_db";

$conn = new mysqli($servername, $username, $password, $dbname);

$response = ["trigger" => false];

if ($conn->connect_error) {
    die(json_encode($response));
}

date_default_timezone_set("Asia/Kolkata"); // ✅ set your correct timezone
$current_time = date("Y-m-d H:i:s");

// ✅ Get one reminder that is due but not yet triggered
$sql = "SELECT * FROM reminders 
        WHERE reminder_time <= '$current_time' 
        AND triggered = 0 
        ORDER BY id ASC 
        LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $response["trigger"] = true;
    $response["id"] = $row["id"];
    $response["message"] = $row["message"];

    // ✅ Mark it as triggered so it won’t repeat
    $conn->query("UPDATE reminders SET triggered = 1 WHERE id = " . intval($row["id"]));
}

$conn->close();
echo json_encode($response);
?> 