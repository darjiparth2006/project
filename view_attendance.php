<?php
require_once 'config.php';
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$filter_date = '';
if (isset($_GET['date'])) {
    $filter_date = $_GET['date'];
}

$query = "SELECT a.*, s.name FROM attendance a JOIN students s ON a.student_id = s.id";
$params = [];
if ($filter_date) {
    $query .= " WHERE a.date = ?";
    $params[] = $filter_date;
}
$query .= " ORDER BY a.date DESC, s.name";
$stmt = $conn->prepare($query);
if ($filter_date) {
    $stmt->bind_param('s', $filter_date);
}
$stmt->execute();
$result = $stmt->get_result();

$present_count = 0;
$absent_count = 0;
while ($row = $result->fetch_assoc()) {
    if ($row['status'] === 'Present') $present_count++;
    else $absent_count++;
}
// rewind cursor by querying again
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Attendance - Attendance System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
</head>
<body>
<div class="wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <header>
            <h1>Attendance Records</h1>
        </header>
        <section class="container">
            <form method="get" action="">
                <label>Filter by date:</label>
                <input type="date" name="date" value="<?=htmlspecialchars($filter_date)?>">
                <button class="btn" type="submit">Filter</button>
            </form>
            <?php if ($filter_date): ?>
                <p>Total present: <?= $present_count ?>, Total absent: <?= $absent_count ?></p>
            <?php endif; ?>
            <table>
                <tr><th>Date</th><th>Student</th><th>Status</th></tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['date']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </section>
    </div>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>