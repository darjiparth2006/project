<?php
require_once 'config.php';
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$name = $email = $course = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);

    if ($name === '') $errors[] = 'Name is required';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if ($course === '') $errors[] = 'Course is required';

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO students (name, email, course) VALUES (?,?,?)");
        $stmt->bind_param('sss', $name, $email, $course);
        if ($stmt->execute()) {
            header('Location: students.php?msg=added');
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
    <title>Add Student - Attendance System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
</head>
<body>
<div class="wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <header>
            <h1>Add Student</h1>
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
                <button type="submit" class="btn">Save</button>
            </form>
        </section>
    </div>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>