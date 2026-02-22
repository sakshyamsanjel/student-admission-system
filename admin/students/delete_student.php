<?php
session_start();
include '../../db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: view_student.php");
    exit();
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("DELETE FROM students WHERE student_id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: view_student.php");
exit();
