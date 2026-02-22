<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['admin'])){
    header("Location: ../admin_login.php");
    exit();
}

include '../../db.php';

if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: view_student.php");
    exit();
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if(!$data){ header("Location:view_student.php"); exit(); }

if(isset($_POST['update'])){
    $name = trim($_POST['name']);
    $dob = trim($_POST['dob']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $class = trim($_POST['class']);
    $year = trim($_POST['year']);
    $address = trim($_POST['address']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $up = $conn->prepare("UPDATE students SET name=?,dob=?,email=?,phone=?,class=?,year=?,address=?,username=?,password=? WHERE student_id=?");
    $up->bind_param("sssssssssi",$name,$dob,$email,$phone,$class,$year,$address,$username,$password,$id);
    $up->execute();
    header("Location:view_student.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f7fafc;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
            padding: 0 30px;
        }

        .nav-content {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
        }

        .nav-brand h2 {
            font-size: 20px;
            color: #2d3748;
            font-weight: 600;
        }

        .back-btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            background: #e2e8f0;
            color: #4a5568;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: #cbd5e0;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 30px;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.06);
        }

        .form-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .form-header h1 {
            font-size: 28px;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #718096;
            font-size: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            font-size: 14px;
            font-weight: 500;
            color: #4a5568;
            margin-bottom: 8px;
        }

        input, textarea {
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f7fafc;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #4299e1;
            background: white;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(66, 153, 225, 0.4);
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }

            .form-card {
                padding: 30px 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .nav-content {
                flex-direction: column;
                height: auto;
                padding: 15px 0;
                gap: 15px;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-content">
        <div class="nav-brand">
            <h2>Edit Student</h2>
        </div>
        <a href="view_student.php" class="back-btn">← Back to List</a>
    </div>
</nav>

<div class="container">
    <div class="form-card">
        <div class="form-header">
            <h1>Update Student Information</h1>
            <p>Modify student details below</p>
        </div>

        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($data['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Date of Birth *</label>
                    <input type="date" name="dob" value="<?= $data['dob'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($data['phone']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Class *</label>
                    <input type="text" name="class" value="<?= htmlspecialchars($data['class']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Year *</label>
                    <input type="text" name="year" value="<?= htmlspecialchars($data['year']) ?>" required>
                </div>

                <div class="form-group full-width">
                    <label>Address *</label>
                    <textarea name="address" required><?= htmlspecialchars($data['address']) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($data['username']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" value="<?= htmlspecialchars($data['password']) ?>" required>
                </div>
            </div>

            <button type="submit" name="update" class="submit-btn">Update Student</button>
        </form>
    </div>
</div>

</body>
</html>
