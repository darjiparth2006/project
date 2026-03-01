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
$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
header('Location: students.php?msg=deleted');
exit;
?>