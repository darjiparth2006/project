<?php
require_once 'config.php';
// protect page
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// get statistics
$total_students = 0;
$total_present_today = 0;
$total_absent_today = 0;

$res = $conn->query("SELECT COUNT(*) AS cnt FROM students");
if ($res) {
    $row = $res->fetch_assoc();
    $total_students = $row['cnt'];
}

$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT status, COUNT(*) AS cnt FROM attendance WHERE date = ? GROUP BY status");
$stmt->bind_param('s', $today);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()) {
    if ($r['status'] === 'Present') $total_present_today = $r['cnt'];
    if ($r['status'] === 'Absent') $total_absent_today = $r['cnt'];
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Attendance System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
</head>
<body>
<div class="wrapper">
    <nav class="sidebar">
        <h2>Attendance</h2>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="students.php">Students</a></li>
            <li><a href="attendance.php">Mark Attendance</a></li>
            <li><a href="view_attendance.php">View Attendance</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="main-content">
        <header>
            <h1>Dashboard</h1>
        </header>
        <section class="cards">
            <div class="card">
                <h3>Total Students</h3>
                <p><?= $total_students ?></p>
            </div>
            <div class="card">
                <h3>Present Today</h3>
                <p><?= $total_present_today ?></p>
            </div>
            <div class="card">
                <h3>Absent Today</h3>
                <p><?= $total_absent_today ?></p>
            </div>
        </section>
    </div>
</div>
</body>
</html>