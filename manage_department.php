<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.html");
    exit;
}
require 'config.php';

// Handle adding a new department
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['department_name'])) {
    $deptName = trim($_POST['department_name']);
    if (!empty($deptName)) {
        $stmt = $conn->prepare("INSERT INTO departments (department_name) VALUES (?)");
        $stmt->bind_param("s", $deptName);
        if (!$stmt->execute()) {
            die("Error adding department: " . $stmt->error);
        }
        $stmt->close();
    }
    header("Location: manage_department.php");
    exit;
}

// Handle deleting a department (and employees in it)
if (isset($_GET['delete'])) {
    $deptId = intval($_GET['delete']);

    // Get department name by id
    $stmt = $conn->prepare("SELECT department_name FROM departments WHERE id = ?");
    $stmt->bind_param("i", $deptId);
    $stmt->execute();
    $stmt->bind_result($deptName);
    if (!$stmt->fetch()) {
        $stmt->close();
        die("Department not found.");
    }
    $stmt->close();

    // Delete employees with that department name
    $stmt = $conn->prepare("DELETE FROM employees WHERE department = ?");
    $stmt->bind_param("s", $deptName);
    if (!$stmt->execute()) {
        die("Error deleting employees: " . $stmt->error);
    }
    $stmt->close();

    // Delete the department itself
    $stmt = $conn->prepare("DELETE FROM departments WHERE id = ?");
    $stmt->bind_param("i", $deptId);
    if (!$stmt->execute()) {
        die("Error deleting department: " . $stmt->error);
    }
    $stmt->close();

    header("Location: manage_department.php");
    exit;
}

// Fetch departments
$departments = $conn->query("SELECT * FROM departments");
if (!$departments) {
    die("Error fetching departments: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Departments - Staff Sync</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body { background-color: #f4f6f9; }
        .table th, .table td { vertical-align: middle; }
        .navbar { background-color: #004080; }
        .navbar-nav .nav-link {
            color: #fff !important;
            margin: 0 8px;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease-in-out;
        }
        .navbar-nav .nav-link:hover {
            background-color: #0066cc;
            color: #fff;
        }
        th {
            background-color: #007bff !important;
            color: #fff !important;
            font-weight: bold;
            text-align: center;
        }
        footer { background-color: #002b4d; }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="bg-primary text-white p-3 text-center">
        <div class="container">
            <h1 class="mb-0">Staff Sync</h1>
        </div>
    </header>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="addEmployee.php">Add Employee</a></li>
                    <li class="nav-item"><a class="nav-link" href="view_employee.php">View Employees</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_department.php">Manage Departments</a></li>
                    <li class="nav-item"><a class="nav-link" href="view_department.php">View Departments</a></li>
                    <li class="nav-item"><a href="logout.php" class="btn btn-outline-danger">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="container">
        <h2 class="mb-4">Manage Departments</h2>

        <!-- Add Department Form -->
        <form method="POST" class="mb-4">
            <div class="input-group">
                <input type="text" name="department_name" class="form-control" placeholder="Enter new department" required />
                <button type="submit" class="btn btn-success">Add Department</button>
            </div>
        </form>

        <!-- Departments Table -->
        <table class="table table-bordered bg-white shadow-sm">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Department Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $departments->fetch_assoc()): ?>
                <tr>
                    <td class="text-center"><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['department_name']) ?></td>
                    <td class="text-center">
                        <a href="manage_department.php?delete=<?= $row['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this department and all employees in it?');">
                            Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if ($departments->num_rows === 0): ?>
                <tr><td colspan="3" class="text-center">No departments found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <footer class="text-white text-center text-lg-start p-4 mt-auto border-top">
        <div class="container">
            <div class="row text-start">
                <div class="col-md-4 mb-3">
                    <h5>About Staff Sync</h5>
                    <p>Staff Sync is a simple and efficient platform designed to manage employee records, payroll, departments, and reports — all in one place.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Terms & Conditions</h5>
                    <p>By using Staff Sync, you agree to our terms of service and privacy policy. Unauthorized access, duplication, or misuse of employee data is strictly prohibited and may lead to legal consequences.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Contact Us</h5>
                    <p>Email: support@staffsync.com</p>
                    <p>Phone: +91-98765-43210</p>
                    <p>Address: 101 Business St, Tech City, India</p>
                </div>
            </div>
            <hr class="border-light" />
            <div class="text-center">
                <p class="mb-0">&copy; 2025 Staff Sync. All rights reserved.</p>
                <small>Designed by Master</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
