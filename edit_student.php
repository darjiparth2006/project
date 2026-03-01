<?php
require_once 'config.php';
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: students.php');
    exit;
}

$id = intval($_GET['id']);

$name = $email = $course = '';
$errors = [];

// fetch existing
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    header('Location: students.php');
    exit;
}
$data = $res->fetch_assoc();
$name = $data['name'];
$email = $data['email'];
$course = $data['course'];
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);

    if ($name === '') $errors[] = 'Name is required';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if ($course === '') $errors[] = 'Course is required';

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
        $stmt->bind_param('sssi', $name, $email, $course, $id);
        if ($stmt->execute()) {
            header('Location: students.php?msg=updated');
            exit;
        } else {
            $errors[] = 'Database error: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student - Attendance System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
</head>
<body>
<div class="wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <header>
            <h1>Edit Student</h1>
        </header>
        <section class="container">
            <?php if ($errors): ?>
                <div class="alert error">
                    <?php foreach ($errors as $e) echo '<p>' . htmlspecialchars($e) . '</p>'; ?>
                </div>
            <?php endif; ?>
            <form method="post" action="" id="studentForm">
                <label>Name:</label>
                <input type="text" name="name" value="<?=htmlspecialchars($name)?>" required>
                <label>Email:</label>
                <input type="email" name="email" value="<?=htmlspecialchars($email)?>" required>
                <label>Course:</label>
                <input type="text" name="course" value="<?=htmlspecialchars($course)?>" required>
                <button type="submit" class="btn">Update</button>
            </form>
        </section>
    </div>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>