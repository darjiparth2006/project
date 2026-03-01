<?php
// Database configuration
// Change the host to your private IP when deploying on EC2
$host = "127.0.0.1"; // e.g. "10.0.1.5" for private EC2
$user = "root";
$pass = "";
$db   = "attendance_system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// start session for login
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

// helper for showing alerts
function alert($type, $message) {
    echo "<div class='alert $type'>" . htmlspecialchars($message) . "</div>";
}
?>