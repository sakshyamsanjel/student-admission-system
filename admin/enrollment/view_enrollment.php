<?php
session_start();
include '../../db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: ../admin_login.php");
    exit();
}

// Get search and filter parameters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_class = isset($_GET['class']) ? trim($_GET['class']) : '';
$filter_year = isset($_GET['year']) ? trim($_GET['year']) : '';
$filter_status = isset($_GET['status']) ? trim($_GET['status']) : '';

// Build query with filters
$query = "SELECT e.*, s.name AS student_name 
          FROM enrollments e
          JOIN students s ON e.student_id = s.student_id
          WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $query .= " AND s.name LIKE ?";
    $search_param = "%$search%";
    $params[] = $search_param;
    $types .= "s";
}

if (!empty($filter_class)) {
    $query .= " AND e.class = ?";
    $params[] = $filter_class;
    $types .= "s";
}

if (!empty($filter_year)) {
    $query .= " AND e.year = ?";
    $params[] = $filter_year;
    $types .= "s";
}

if (!empty($filter_status)) {
    $query .= " AND e.status = ?";
    $params[] = $filter_status;
    $types .= "s";
}

$query .= " ORDER BY e.enrollment_date DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Get unique values for filters
$classes = $conn->query("SELECT DISTINCT class FROM enrollments ORDER BY class");
$years = $conn->query("SELECT DISTINCT year FROM enrollments ORDER BY year DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Enrollments</title>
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
            max-width: 1400px;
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

        .nav-links {
            display: flex;
            gap: 15px;
        }

        .nav-btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #ed8936;
            color: white;
        }

        .btn-primary:hover {
            background: #dd6b20;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }

        .btn-secondary:hover {
            background: #cbd5e0;
        }

        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 30px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 28px;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #718096;
            font-size: 14px;
        }

        .filter-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.06);
            margin-bottom: 25px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }

        .filter-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #4a5568;
            margin-bottom: 6px;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            outline: none;
            border-color: #ed8936;
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-filter {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-search {
            background: #ed8936;
            color: white;
        }

        .btn-search:hover {
            background: #dd6b20;
        }

        .btn-reset {
            background: #e2e8f0;
            color: #4a5568;
        }

        .btn-reset:hover {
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

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-enrolled {
            background: #c6f6d5;
            color: #22543d;
        }

        .status-pending {
            background: #fed7d7;
            color: #742a2a;
        }

        .status-completed {
            background: #bee3f8;
            color: #2c5282;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: #4299e1;
            color: white;
        }

        .btn-edit:hover {
            background: #3182ce;
        }

        .btn-delete {
            background: #fc8181;
            color: white;
        }

        .btn-delete:hover {
            background: #f56565;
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

        @media (max-width: 1024px) {
            .filter-grid {
                grid-template-columns: 1fr;
            }

            .filter-buttons {
                justify-content: flex-start;
            }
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

            .nav-links {
                width: 100%;
                justify-content: space-between;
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

            .action-buttons {
                justify-content: flex-end;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-content">
        <div class="nav-brand">
            <h2>Enrollments List</h2>
        </div>
        <div class="nav-links">
            <a href="add_enrollment.php" class="nav-btn btn-primary">➕ Add Enrollment</a>
            <a href="../dashboard.php" class="nav-btn btn-secondary">← Dashboard</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h1>Enrollment Management</h1>
        <p>Search and manage all student enrollments</p>
    </div>

    <div class="filter-section">
        <form method="GET" action="">
            <div class="filter-grid">
                <div class="filter-group">
                    <label>Search by Student Name</label>
                    <input type="text" name="search" placeholder="Enter student name..." value="<?= htmlspecialchars($search) ?>">
                </div>

                <div class="filter-group">
                    <label>Filter by Class</label>
                    <select name="class">
                        <option value="">All Classes</option>
                        <?php while($class = $classes->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($class['class']) ?>" <?= $filter_class == $class['class'] ? 'selected' : '' ?>>
                                Class <?= htmlspecialchars($class['class']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Filter by Year</label>
                    <select name="year">
                        <option value="">All Years</option>
                        <?php while($year = $years->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($year['year']) ?>" <?= $filter_year == $year['year'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($year['year']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Filter by Status</label>
                    <select name="status">
                        <option value="">All Status</option>
                        <option value="Enrolled" <?= $filter_status == 'Enrolled' ? 'selected' : '' ?>>Enrolled</option>
                        <option value="Pending" <?= $filter_status == 'Pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="Completed" <?= $filter_status == 'Completed' ? 'selected' : '' ?>>Completed</option>
                    </select>
                </div>

                <div class="filter-buttons">
                    <button type="submit" class="btn-filter btn-search">🔍 Search</button>
                    <a href="view_enrollment.php" class="btn-filter btn-reset" style="text-decoration:none; text-align:center; line-height:38px;">Clear</a>
                </div>
            </div>
        </form>
    </div>

    <?php if(!empty($search) || !empty($filter_class) || !empty($filter_year) || !empty($filter_status)): ?>
    <div class="results-info">
        Found <?= $result->num_rows ?> enrollment(s) matching your criteria
    </div>
    <?php endif; ?>

    <div class="table-container">
        <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Class</th>
                    <th>Year</th>
                    <th>Enrollment Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td data-label="Student"><?= htmlspecialchars($row['student_name']) ?></td>
                    <td data-label="Class"><?= htmlspecialchars($row['class']) ?></td>
                    <td data-label="Year"><?= htmlspecialchars($row['year']) ?></td>
                    <td data-label="Date"><?= htmlspecialchars($row['enrollment_date']) ?></td>
                    <td data-label="Status">
                        <span class="status-badge status-<?= strtolower($row['status']) ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>
                    <td data-label="Actions">
                        <div class="action-buttons">
                            <a href="edit_enrollment.php?id=<?= $row['enrollment_id'] ?>" class="action-btn btn-edit">Edit</a>
                            <a href="delete_enrollment.php?id=<?= $row['enrollment_id'] ?>" class="action-btn btn-delete" onclick="return confirm('Are you sure you want to delete this enrollment?')">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="no-data">
            <div class="no-data-icon">🔍</div>
            <p>No enrollments found matching your criteria</p>
        </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
