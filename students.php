<?php
require_once 'config.php';
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$search = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// get students
if ($search !== '') {
    $stmt = $conn->prepare("SELECT * FROM students WHERE name LIKE CONCAT('%',?,'%') ORDER BY id DESC");
    $stmt->bind_param('s', $search);
} else {
    $stmt = $conn->prepare("SELECT * FROM students ORDER BY id DESC");
}
$stmt->execute();
$result = $stmt->get_result();

// total count
$res2 = $conn->query("SELECT COUNT(*) AS cnt FROM students");
$total_students = 0;
if ($res2) {
    $total_students = $res2->fetch_assoc()['cnt'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students - Attendance System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
</head>
<body>
<div class="wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <header>
            <h1>Students</h1>
        </header>
        <section class="container">
            <?php if (isset($_GET['msg'])): ?>
                <?php if ($_GET['msg'] === 'added'): ?>
                    <div class="alert success">Student added successfully.</div>
                <?php elseif ($_GET['msg'] === 'updated'): ?>
                    <div class="alert success">Student updated successfully.</div>
                <?php elseif ($_GET['msg'] === 'deleted'): ?>
                    <div class="alert success">Student deleted successfully.</div>
                <?php endif; ?>
            <?php endif; ?>
            <div class="top-bar">
                <a href="add_student.php" class="btn">Add Student</a>
                <form method="get" action="" class="search-form">
                    <input type="text" name="search" placeholder="Search by name" value="<?=htmlspecialchars($search)?>">
                    <button type="submit">Search</button>
                </form>
            </div>
            <p>Total students: <?= $total_students ?></p>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['course']) ?></td>
                        <td>
                            <a href="edit_student.php?id=<?= $row['id'] ?>">Edit</a> |
                            <a href="delete_student.php?id=<?= $row['id'] ?>" class="delete-link">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </section>
    </div>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>