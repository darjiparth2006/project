<?php
require_once 'config.php';
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$date = date('Y-m-d');
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    if (!$date) {
        $error = 'Please select a date';
    } else {
        // remove existing for that date
        $stmt = $conn->prepare("DELETE FROM attendance WHERE date = ?");
        $stmt->bind_param('s', $date);
        $stmt->execute();
        $stmt->close();

        // loop students
        $students = $conn->query("SELECT id FROM students");
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?,?,?)");
        while ($stu = $students->fetch_assoc()) {
            $sid = $stu['id'];
            $stat = isset($_POST['status'][$sid]) && $_POST['status'][$sid] === 'Present' ? 'Present' : 'Absent';
            $stmt->bind_param('iss', $sid, $date, $stat);
            $stmt->execute();
        }
        $success = 'Attendance saved';
    }
}

$all_students = $conn->query("SELECT * FROM students ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark Attendance - Attendance System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
</head>
<body>
<div class="wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <header>
            <h1>Mark Attendance</h1>
        </header>
        <section class="container">
            <?php if ($error): ?>
                <div class="alert error"><?=htmlspecialchars($error)?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert success"><?=htmlspecialchars($success)?></div>
            <?php endif; ?>
            <form method="post" action="" id="attendanceForm">
                <label>Date:</label>
                <input type="date" name="date" value="<?=htmlspecialchars($date)?>" required>
                <table>
                    <tr><th>Student</th><th>Status</th></tr>
                    <?php while ($row = $all_students->fetch_assoc()): ?>
                        <tr>
                            <td><?=htmlspecialchars($row['name'])?></td>
                            <td>
                                <select name="status[<?= $row['id'] ?>]">
                                    <option value="Present">Present</option>
                                    <option value="Absent">Absent</option>
                                </select>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
                <button type="submit" class="btn">Save Attendance</button>
            </form>
        </section>
    </div>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>