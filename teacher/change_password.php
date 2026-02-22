<?php
session_start();
include '../db.php';

$error = $success = "";

if (isset($_POST['change'])) {
    $username = trim($_POST['username']);
    $old_pass = trim($_POST['old_password']);
    $new_pass = trim($_POST['new_password']);
    $confirm_pass = trim($_POST['confirm_password']);

    if (empty($username) || empty($old_pass) || empty($new_pass) || empty($confirm_pass)) {
        $error = "All fields are required!";
    } elseif ($new_pass !== $confirm_pass) {
        $error = "New password and confirm password do not match!";
    } elseif (!preg_match('/[\W]/', $new_pass)) {
        $error = "New password must include at least one special character!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM teachers WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $teacher = $result->fetch_assoc();
            if (password_verify($old_pass, $teacher['password'])) {
                $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
                $upd = $conn->prepare("UPDATE teachers SET password=? WHERE username=?");
                $upd->bind_param("ss", $hashed, $username);
                if ($upd->execute()) {
                    $success = "Password updated successfully!";
                } else {
                    $error = "Error updating password!";
                }
            } else {
                $error = "Old password is incorrect!";
            }
        } else {
            $error = "Username not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .container { background: white; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); padding: 40px; max-width: 420px; width: 100%; }
        .header { text-align: center; margin-bottom: 35px; }
        .header h2 { font-size: 28px; color: #2d3748; margin-bottom: 8px; font-weight: 600; }
        .header p { font-size: 14px; color: #718096; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 14px; font-weight: 500; color: #4a5568; margin-bottom: 8px; }
        input { width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px; transition: all 0.3s ease; background: #f7fafc; }
        input:focus { outline: none; border-color: #ed8936; background: white; }
        button { width: 100%; padding: 14px; background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; margin-top: 10px; }
        button:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(237, 137, 54, 0.4); }
        .alert { padding: 12px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; }
        .alert-error { background: #fed7d7; color: #c53030; border-left: 4px solid #fc8181; }
        .alert-success { background: #c6f6d5; color: #22543d; border-left: 4px solid #48bb78; }
        .back-link { text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #e2e8f0; }
        .back-link a { color: #ed8936; text-decoration: none; font-size: 14px; }
        .back-link a:hover { text-decoration: underline; }
        @media (max-width: 480px) { .container { padding: 30px 25px; } .header h2 { font-size: 24px; } }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Change Password</h2>
        <p>Update your teacher account password</p>
    </div>
    <?php if($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group"><label>Username</label><input type="text" name="username" required></div>
        <div class="form-group"><label>Old Password</label><input type="password" name="old_password" required></div>
        <div class="form-group"><label>New Password</label><input type="password" name="new_password" required></div>
        <div class="form-group"><label>Confirm New Password</label><input type="password" name="confirm_password" required></div>
        <button type="submit" name="change">Change Password</button>
    </form>
    <div class="back-link">
        <a href="login.php">← Back to Login</a>
    </div>
</div>
</body>
</html>
