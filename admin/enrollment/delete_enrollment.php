<?php
session_start();
include '../../db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: view_enrollment.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("DELETE FROM enrollments WHERE enrollment_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: view_enrollment.php");
exit();
