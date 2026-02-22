<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../db.php';

if (!isset($_SESSION['teacher'])) {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['teacher'];

$t = $conn->prepare("SELECT * FROM teachers WHERE teacher_id=?");
$t->bind_param("i", $teacher_id);
$t->execute();
$teacher = $t->get_result()->fetch_assoc();

$class = $teacher['class_assigned'];

// Get search parameter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query with search
$query = "SELECT * FROM students WHERE class=?";
$params = [$class];
$types = "s";

if (!empty($search)) {
    $query .= " AND (name LIKE ? OR email LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ss";
}

$query .= " ORDER BY name ASC";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$students = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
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
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-content {
            max-width: 1200px;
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

        .nav-brand p {
            font-size: 13px;
            color: #718096;
        }

        .logout-btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            background: #fc8181;
            color: white;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #f56565;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 30px;
        }

        .welcome-card {
            background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
            color: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .welcome-card h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .welcome-card p {
            font-size: 16px;
            opacity: 0.9;
        }

        .search-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.06);
            margin-bottom: 25px;
        }

        .search-bar {
            display: flex;
            gap: 15px;
        }

        .search-input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #ed8936;
        }

        .search-btn {
            padding: 12px 30px;
            background: #ed8936;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            background: #dd6b20;
        }

        .clear-btn {
            padding: 12px 20px;
            background: #e2e8f0;
            color: #4a5568;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            line-height: 1;
        }

        .clear-btn:hover {
            background: #cbd5e0;
        }

        .results-info {
            background: #edf2f7;
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #4a5568;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #2d3748;
            color: white;
            padding: 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            color: #4a5568;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background: #f7fafc;
        }

        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #a0aec0;
        }

        .no-data-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .no-data p {
            font-size: 16px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }

            .nav-content {
                flex-direction: column;
                height: auto;
                padding: 15px 0;
                gap: 15px;
            }

            .search-bar {
                flex-direction: column;
            }

            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead tr {
                display: none;
            }

            tr {
                margin-bottom: 15px;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                padding: 15px;
            }

            td {
                border: none;
                position: relative;
                padding-left: 50%;
                text-align: right;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                font-weight: 600;
                color: #2d3748;
            }

            .welcome-card h1 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-content">
        <div class="nav-brand">
            <h2>Teacher Dashboard</h2>
            <p>Manage your students</p>
        </div>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="welcome-card">
        <h1>Welcome, <?= htmlspecialchars($teacher['name']) ?>!</h1>
        <p>Assigned Class: <?= htmlspecialchars($class) ?></p>
    </div>

    <div class="search-section">
        <form method="GET" action="">
            <div class="search-bar">
                <input 
                    type="text" 
                    name="search" 
                    class="search-input" 
                    placeholder="Search students by name or email..." 
                    value="<?= htmlspecialchars($search) ?>"
                >
                <button type="submit" class="search-btn">🔍 Search</button>
                <a href="dashboard.php" class="clear-btn">Clear</a>
            </div>
        </form>
    </div>

    <?php if(!empty($search)): ?>
    <div class="results-info">
        Found <?= $students->num_rows ?> student(s) matching "<?= htmlspecialchars($search) ?>"
    </div>
    <?php endif; ?>

    <div class="table-container">
        <?php if ($students->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Year</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $students->fetch_assoc()): ?>
                <tr>
                    <td data-label="ID"><?= $row['student_id'] ?></td>
                    <td data-label="Name"><?= htmlspecialchars($row['name']) ?></td>
                    <td data-label="Email"><?= htmlspecialchars($row['email']) ?></td>
                    <td data-label="Phone"><?= htmlspecialchars($row['phone']) ?></td>
                    <td data-label="Year"><?= htmlspecialchars($row['year']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="no-data">
            <div class="no-data-icon">🔍</div>
            <p>No students found in your class</p>
        </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
