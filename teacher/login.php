<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../db.php'; 

if (isset($_SESSION['teacher'])) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM teachers WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $teacher = $result->fetch_assoc();

        if (password_verify($password, $teacher['password'])) {
            $_SESSION['teacher'] = $teacher['teacher_id'];
            $_SESSION['teacher_name'] = $teacher['name']; 
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password";
        }
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-container { background: white; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); padding: 40px; max-width: 420px; width: 100%; }
        .header { text-align: center; margin-bottom: 35px; }
        .header h2 { font-size: 28px; color: #2d3748; margin-bottom: 8px; font-weight: 600; }
        .header p { font-size: 14px; color: #718096; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 14px; font-weight: 500; color: #4a5568; margin-bottom: 8px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px; transition: all 0.3s ease; background: #f7fafc; }
        input[type="text"]:focus, input[type="password"]:focus { outline: none; border-color: #ed8936; background: white; }
        button { width: 100%; padding: 14px; background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; margin-top: 10px; }
        button:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(237, 137, 54, 0.4); }
        .error { background: #fed7d7; color: #c53030; padding: 12px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; border-left: 4px solid #fc8181; }
        .forgot-link { text-align: center; margin-top: 20px; }
        .forgot-link a { color: #ed8936; text-decoration: none; font-size: 14px; }
        .forgot-link a:hover { text-decoration: underline; }
        .back-link { text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #e2e8f0; }
        .back-link a { color: #718096; text-decoration: none; font-size: 14px; }
        .back-link a:hover { color: #4a5568; }
        @media (max-width: 480px) { .login-container { padding: 30px 25px; } .header h2 { font-size: 24px; } }
    </style>
</head>
<body>
<div class="login-container">
    <div class="header">
        <h2>Teacher Login</h2>
        <p>Access your teacher portal</p>
    </div>
    <?php if(isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required autocomplete="username">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required autocomplete="current-password">
        </div>
        <button type="submit" name="login">Sign In</button>
    </form>
    <div class="forgot-link">
        <a href="change_password.php">Forgot / Change Password?</a>
    </div>
    <div class="back-link">
        <a href="../index.php">← Back to Home</a>
    </div>
</div>
</body>
</html>
