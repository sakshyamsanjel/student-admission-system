<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../db.php';

if (isset($_POST['register'])) {
    $name     = trim($_POST['name']);
    $dob      = trim($_POST['dob']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $class    = trim($_POST['class']);
    $year     = trim($_POST['year']);
    $address  = trim($_POST['address']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (
        empty($name) || empty($dob) || empty($email) || empty($phone) ||
        empty($class) || empty($year) || empty($address) ||
        empty($username) || empty($password)
    ) {
        $error = "All fields are required.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    }
    elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = "Phone number must be 10 digits.";
    }
    elseif (
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[\W]/', $password) ||
        strlen($password) < 8
    ) {
        $error = "Password must be at least 8 characters and include uppercase, lowercase, number, and special character.";
    }
    else {
        $check = $conn->prepare("SELECT student_id FROM students WHERE username=? OR email=?");
        $check->bind_param("ss", $username, $email);
        $check->execute();
        $checkResult = $check->get_result();

        if ($checkResult->num_rows > 0) {
            $error = "Username or email already exists.";
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO students (name, dob, email, phone, class, year, address, username, password)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssssssss",
                $name, $dob, $email, $phone, $class, $year, $address, $username, $password
            );

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px; }
        .container { background: white; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); padding: 40px; max-width: 600px; width: 100%; }
        .header { text-align: center; margin-bottom: 35px; }
        .header h2 { font-size: 28px; color: #2d3748; margin-bottom: 8px; font-weight: 600; }
        .header p { font-size: 14px; color: #718096; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full-width { grid-column: 1 / -1; }
        label { font-size: 14px; font-weight: 500; color: #4a5568; margin-bottom: 8px; }
        input, textarea { padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px; transition: all 0.3s ease; background: #f7fafc; }
        input:focus, textarea:focus { outline: none; border-color: #48bb78; background: white; }
        textarea { resize: vertical; min-height: 60px; }
        button { width: 100%; padding: 14px; background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; margin-top: 20px; }
        button:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(72, 187, 120, 0.4); }
        .error { background: #fed7d7; color: #c53030; padding: 12px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; border-left: 4px solid #fc8181; }
        .login-link { text-align: center; margin-top: 20px; font-size: 14px; color: #4a5568; }
        .login-link a { color: #48bb78; text-decoration: none; font-weight: 600; }
        .login-link a:hover { text-decoration: underline; }
        @media (max-width: 768px) { .container { padding: 30px 25px; } .form-grid { grid-template-columns: 1fr; } .header h2 { font-size: 24px; } }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Student Registration</h2>
        <p>Create your student account</p>
    </div>
    <?php if(isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group"><label>Full Name *</label><input type="text" name="name" required></div>
            <div class="form-group"><label>Date of Birth *</label><input type="date" name="dob" required></div>
            <div class="form-group"><label>Email *</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Phone *</label><input type="text" name="phone" required></div>
            <div class="form-group"><label>Class *</label><input type="text" name="class" required></div>
            <div class="form-group"><label>Year *</label><input type="text" name="year" required></div>
            <div class="form-group full-width"><label>Address *</label><textarea name="address" required></textarea></div>
            <div class="form-group"><label>Username *</label><input type="text" name="username" required></div>
            <div class="form-group"><label>Password *</label><input type="password" name="password" required></div>
        </div>
        <button type="submit" name="register">Register</button>
    </form>
    <div class="login-link">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>
</body>
</html>
