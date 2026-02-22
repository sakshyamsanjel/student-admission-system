<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../db.php'; 

if (!isset($_SESSION['student'])) {
    header("Location: login.php");
    exit();
}
$student_id = $_SESSION['student'];

$stmt = $conn->prepare("SELECT * FROM students WHERE student_id=?");
if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Get assigned teacher for this student's class
$student_class = $student['class'];
$teacher_stmt = $conn->prepare("SELECT name, email, phone FROM teachers WHERE class_assigned=?");
$teacher_stmt->bind_param("s", $student_class);
$teacher_stmt->execute();
$teacher_result = $teacher_stmt->get_result();
$teacher = $teacher_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f7fafc; }
        .navbar { background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.08); padding: 0 30px; }
        .nav-content { max-width: 900px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; height: 70px; }
        .nav-brand h2 { font-size: 20px; color: #2d3748; font-weight: 600; }
        .logout-btn { padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 500; background: #fc8181; color: white; transition: all 0.3s ease; }
        .logout-btn:hover { background: #f56565; }
        .container { max-width: 900px; margin: 40px auto; padding: 0 30px; }
        .welcome-card { background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); color: white; border-radius: 12px; padding: 30px; margin-bottom: 30px; text-align: center; }
        .welcome-card h1 { font-size: 32px; margin-bottom: 10px; }
        .welcome-card p { font-size: 16px; opacity: 0.9; }
        .info-card { background: white; border-radius: 12px; padding: 35px; box-shadow: 0 2px 4px rgba(0,0,0,0.06); margin-bottom: 25px; }
        .info-card h3 { font-size: 20px; color: #2d3748; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #e2e8f0; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .info-item { padding: 12px 0; }
        .info-label { font-size: 13px; font-weight: 600; color: #718096; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; }
        .info-value { font-size: 16px; color: #2d3748; }
        
        /* Teacher card styling */
        .teacher-card { background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%); color: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.06); }
        .teacher-card h3 { font-size: 20px; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid rgba(255,255,255,0.3); color: white; }
        .teacher-info { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .teacher-info-item { padding: 10px 0; }
        .teacher-info-label { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; opacity: 0.9; }
        .teacher-info-value { font-size: 15px; font-weight: 500; }
        .no-teacher { text-align: center; padding: 20px; opacity: 0.9; font-size: 15px; }
        
        @media (max-width: 768px) { 
            .container { padding: 0 15px; } 
            .info-grid, .teacher-info { grid-template-columns: 1fr; } 
            .nav-content { flex-direction: column; height: auto; padding: 15px 0; gap: 15px; } 
            .welcome-card h1 { font-size: 24px; } 
        }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="nav-content">
        <div class="nav-brand"><h2>Student Portal</h2></div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</nav>
<div class="container">
    <div class="welcome-card">
        <h1>Welcome, <?= htmlspecialchars($student['name']) ?>!</h1>
        <p>Your Student Dashboard</p>
    </div>
    
    <div class="info-card">
        <h3>Personal Information</h3>
        <div class="info-grid">
            <div class="info-item"><div class="info-label">Full Name</div><div class="info-value"><?= htmlspecialchars($student['name']) ?></div></div>
            <div class="info-item"><div class="info-label">Date of Birth</div><div class="info-value"><?= htmlspecialchars($student['dob']) ?></div></div>
            <div class="info-item"><div class="info-label">Email</div><div class="info-value"><?= htmlspecialchars($student['email']) ?></div></div>
            <div class="info-item"><div class="info-label">Phone</div><div class="info-value"><?= htmlspecialchars($student['phone']) ?></div></div>
            <div class="info-item"><div class="info-label">Class</div><div class="info-value"><?= htmlspecialchars($student['class']) ?></div></div>
            <div class="info-item"><div class="info-label">Year</div><div class="info-value"><?= htmlspecialchars($student['year']) ?></div></div>
            <div class="info-item"><div class="info-label">Address</div><div class="info-value"><?= htmlspecialchars($student['address']) ?></div></div>
            <div class="info-item"><div class="info-label">Username</div><div class="info-value"><?= htmlspecialchars($student['username']) ?></div></div>
        </div>
    </div>

    <!-- Assigned Teacher Section -->
    <div class="teacher-card">
        <h3>👨‍🏫 Your Class Teacher</h3>
        <?php if($teacher): ?>
            <div class="teacher-info">
                <div class="teacher-info-item">
                    <div class="teacher-info-label">Teacher Name</div>
                    <div class="teacher-info-value"><?= htmlspecialchars($teacher['name']) ?></div>
                </div>
                <div class="teacher-info-item">
                    <div class="teacher-info-label">Contact Email</div>
                    <div class="teacher-info-value"><?= htmlspecialchars($teacher['email']) ?></div>
                </div>
                <div class="teacher-info-item">
                    <div class="teacher-info-label">Phone Number</div>
                    <div class="teacher-info-value"><?= htmlspecialchars($teacher['phone']) ?></div>
                </div>
                <div class="teacher-info-item">
                    <div class="teacher-info-label">Assigned Class</div>
                    <div class="teacher-info-value">Class <?= htmlspecialchars($student_class) ?></div>
                </div>
            </div>
        <?php else: ?>
            <div class="no-teacher">
                <p>📋 No teacher assigned to Class <?= htmlspecialchars($student_class) ?> yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>