<?php
session_start();
include '../../db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: view_enrollment.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM enrollments WHERE enrollment_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header("Location: view_enrollment.php");
    exit();
}

if (isset($_POST['update'])) {
    $class = trim($_POST['class']);
    $year  = trim($_POST['year']);

    if (empty($class) || empty($year)) {
        $error = "Both fields are required!";
    } else {
        $update = $conn->prepare("UPDATE enrollments SET class=?, year=? WHERE enrollment_id=?");
        $update->bind_param("ssi", $class, $year, $id);
        $update->execute();

        header("Location: view_enrollment.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Enrollment</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f7fafc; }
        .navbar { background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.08); padding: 0 30px; }
        .nav-content { max-width: 800px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; height: 70px; }
        .nav-brand h2 { font-size: 20px; color: #2d3748; font-weight: 600; }
        .back-btn { padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 500; background: #e2e8f0; color: #4a5568; transition: all 0.3s ease; }
        .back-btn:hover { background: #cbd5e0; }
        .container { max-width: 800px; margin: 40px auto; padding: 0 30px; }
        .form-card { background: white; border-radius: 12px; padding: 40px; box-shadow: 0 2px 4px rgba(0,0,0,0.06); }
        .form-header { text-align: center; margin-bottom: 35px; }
        .form-header h1 { font-size: 28px; color: #2d3748; margin-bottom: 8px; }
        .form-header p { color: #718096; font-size: 14px; }
        .alert-error { padding: 14px 18px; border-radius: 8px; margin-bottom: 25px; font-size: 14px; font-weight: 500; background: #fed7d7; color: #c53030; border-left: 4px solid #fc8181; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 14px; font-weight: 500; color: #4a5568; margin-bottom: 8px; }
        input { width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px; transition: all 0.3s ease; background: #f7fafc; }
        input:focus { outline: none; border-color: #4299e1; background: white; }
        .submit-btn { width: 100%; padding: 14px; background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; margin-top: 10px; }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(66, 153, 225, 0.4); }
        @media (max-width: 768px) {
            .container { padding: 0 15px; }
            .form-card { padding: 30px 20px; }
            .nav-content { flex-direction: column; height: auto; padding: 15px 0; gap: 15px; }
        }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="nav-content">
        <div class="nav-brand"><h2>Edit Enrollment</h2></div>
        <a href="view_enrollment.php" class="back-btn">← Back to List</a>
    </div>
</nav>
<div class="container">
    <div class="form-card">
        <div class="form-header">
            <h1>Update Enrollment</h1>
            <p>Modify enrollment details</p>
        </div>
        <?php if(isset($error)): ?>
            <div class="alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Class *</label>
                <input type="text" name="class" value="<?= htmlspecialchars($data['class']) ?>" required>
            </div>
            <div class="form-group">
                <label>Year *</label>
                <input type="text" name="year" value="<?= htmlspecialchars($data['year']) ?>" required>
            </div>
            <button type="submit" name="update" class="submit-btn">Update Enrollment</button>
        </form>
    </div>
</div>
</body>
</html>
