<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        margin: 0;
        padding: 0;
    }

    .header {
        background-color: #2e3b4e;
        color: white;
        text-align: center;
        padding: 20px 0;
    }

    .header h1 { margin: 0; font-size: 26px; }
    .header p { margin: 5px 0 0 0; font-size: 14px; }

    .logout {
        text-align: right;
        padding: 10px 20px;
    }

    .logout a {
        text-decoration: none;
        color: white;
        background-color: #ff4b5c;
        padding: 8px 15px;
        border-radius: 4px;
        font-weight: bold;
    }

    .logout a:hover { background-color: #e03e50; }

    .container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        margin: 30px auto;
        gap: 20px;
        max-width: 1000px;
    }

    .card {
        background-color: white;
        width: 280px;
        padding: 20px;
        border-radius: 6px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        text-align: center;
        transition: transform 0.1s;
    }

    .card:hover { transform: translateY(-3px); }

    .card h3 { margin-top: 0; color: #2e3b4e; }
    .card p { font-size: 14px; color: #555; }

    .student-card { border-top: 4px solid #28a745; }
    .enrollment-card { border-top: 4px solid #ff8c42; }
    .teacher-card { border-top: 4px solid #6a5acd; }

    .card a {
        display: block;
        margin-top: 10px;
        padding: 10px 0;
        color: white;
        border-radius: 4px;
        text-decoration: none;
        font-weight: bold;
    }

    .student-card a { background-color: #28a745; }
    .student-card a:hover { background-color: #218838; }

    .enrollment-card a { background-color: #ff8c42; }
    .enrollment-card a:hover { background-color: #e67e22; }

    .teacher-card a { background-color: #6a5acd; }
    .teacher-card a:hover { background-color: #5b4fc7; }

    .footer {
        text-align: center;
        color: #888;
        padding: 20px 0;
        font-size: 13px;
    }

    @media(max-width:768px){
        .container { flex-direction: column; align-items: center; }
    }
</style>
</head>
<body>

<div class="header">
    <h1>Admin Dashboard</h1>
    <p>Student Admission & Enrollment Management System</p>
</div>

<div class="logout">
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <div class="card student-card">
        <h3>Student Management</h3>
        <p>Add, edit, view, and delete student records.</p>
        <a href="/student_management/admin/students/add_student.php">Add Student</a>
        <a href="/student_management/admin/students/view_student.php">View Students</a>
    </div>

    <div class="card enrollment-card">
        <h3>Enrollment Management</h3>
        <p>Manage student enrollment by class and year.</p>
        <a href="/student_management/admin/enrollment/add_enrollment.php">Add Enrollment</a>
        <a href="/student_management/admin/enrollment/view_enrollment.php">View Enrollments</a>
    </div>

    <div class="card teacher-card">
        <h3>Teacher Management</h3>
        <p>Add, edit, view, and delete teacher accounts.</p>
        <a href="/student_management/admin/teacher/add_teacher.php">Add Teacher</a>
        <a href="/student_management/admin/teacher/view_teacher.php">View Teachers</a>
    </div>
</div>

<div class="footer">
    &copy; <?= date('Y') ?> Student Admission & Enrollment System
</div>

</body>
</html>
