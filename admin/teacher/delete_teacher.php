<?php
session_start();
include '../../db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: view_teacher.php");
    exit();
}

$id = intval($_GET['id']); 

$stmt = $conn->prepare("DELETE FROM teachers WHERE teacher_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: view_teacher.php");
exit();
