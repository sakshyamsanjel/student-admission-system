<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'].'/student_management/db.php';

if(isset($_POST['add'])) {
    $name     = trim($_POST['name']);
    $dob      = trim($_POST['dob']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $class    = trim($_POST['class']);
    $year     = trim($_POST['year']);
    $address  = trim($_POST['address']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']); 

    if(empty($name) || empty($dob) || empty($email) || empty($phone) || empty($class) || empty($year) || empty($address) || empty($username) || empty($password)) {
        $error = "All fields are required!";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (name, dob, email, phone, class, year, address, username, password) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssssss",$name,$dob,$email,$phone,$class,$year,$address,$username,$password);

        if($stmt->execute()){
            $success = "Student added successfully!";
        } else {
            $error = "Error: ".$conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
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

        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-error {
            background: #fed7d7;
            color: #c53030;
            border-left: 4px solid #fc8181;
        }

        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border-left: 4px solid #48bb78;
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

        input, select, textarea {
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f7fafc;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #48bb78;
            background: white;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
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
            box-shadow: 0 4px 12px rgba(72, 187, 120, 0.4);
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
            <h2>Add New Student</h2>
        </div>
        <a href="view_student.php" class="back-btn">← Back to List</a>
    </div>
</nav>

<div class="container">
    <div class="form-card">
        <div class="form-header">
            <h1>Student Registration</h1>
            <p>Enter student details below</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label>Date of Birth *</label>
                    <input type="date" name="dob" required>
                </div>

                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="text" name="phone" required>
                </div>

                <div class="form-group">
                    <label>Class *</label>
                    <input type="text" name="class" required>
                </div>

                <div class="form-group">
                    <label>Year *</label>
                    <input type="text" name="year" required>
                </div>

                <div class="form-group full-width">
                    <label>Address *</label>
                    <textarea name="address" required></textarea>
                </div>

                <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username" required>
                </div>

                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required>
                </div>
            </div>

            <button type="submit" name="add" class="submit-btn">Add Student</button>
        </form>
    </div>
</div>

</body>
</html>
