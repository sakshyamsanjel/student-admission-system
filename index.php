<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 50px 40px;
            max-width: 450px;
            width: 100%;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 35px;
        }

        h1 {
            font-size: 24px;
            color: #2d3748;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .subtitle {
            font-size: 14px;
            color: #718096;
            margin-bottom: 10px;
        }

        .divider {
            height: 3px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            border-radius: 3px;
            margin: 20px auto;
            width: 60px;
        }

        .login-options {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .login-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .admin-btn {
            background: #4299e1;
            color: white;
        }

        .admin-btn:hover {
            background: #3182ce;
        }

        .student-btn {
            background: #48bb78;
            color: white;
        }

        .student-btn:hover {
            background: #38a169;
        }

        .teacher-btn {
            background: #ed8936;
            color: white;
        }

        .teacher-btn:hover {
            background: #dd6b20;
        }

        .btn-icon {
            font-size: 20px;
        }

        .btn-text {
            flex: 1;
            text-align: left;
            margin-left: 12px;
        }

        .arrow {
            font-size: 18px;
            opacity: 0.7;
        }

        @media (max-width: 480px) {
            .container {
                padding: 35px 25px;
            }
            
            h1 {
                font-size: 20px;
            }
            
            .login-btn {
                padding: 14px 16px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="logo-section">
        <h1>Student Management System</h1>
        <p class="subtitle">Admission & Enrollment Portal</p>
        <div class="divider"></div>
    </div>

    <div class="login-options">
        <a href="admin/admin_login.php" class="login-btn admin-btn">
            <span class="btn-icon">👨‍💼</span>
            <span class="btn-text">Admin Portal</span>
            <span class="arrow">→</span>
        </a>

        <a href="student/login.php" class="login-btn student-btn">
            <span class="btn-icon">🎓</span>
            <span class="btn-text">Student Portal</span>
            <span class="arrow">→</span>
        </a>

        <a href="teacher/login.php" class="login-btn teacher-btn">
            <span class="btn-icon">👩‍🏫</span>
            <span class="btn-text">Teacher Portal</span>
            <span class="arrow">→</span>
        </a>
    </div>
</div>

</body>
</html>
