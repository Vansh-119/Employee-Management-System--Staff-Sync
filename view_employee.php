<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.html");
    exit;
}
require 'config.php';
$result = $conn->query("SELECT * FROM employees");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>View Employees</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #f4f6f9;
    }

    .navbar {
        background-color: #004080;
    }

    .navbar-nav .nav-link {
        color: #ffffff !important;
        margin: 0 8px;
        padding: 8px 16px;
        border-radius: 20px;
        transition: all 0.3s ease-in-out;
    }

    .navbar-nav .nav-link:hover {
        background-color: #0066cc;
        color: #fff;
    }

    footer {
        background-color: #002b4d;
    }

    /* Table styling */
    .table-container {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    table {
        border-radius: 10px;
        overflow: hidden;
    }

    th {
        background-color: #007bff !important;
        /* Soft blue */
        color: #fff !important;
        /* White text */
        font-weight: bold;
        text-align: center;
    }

    tbody tr:hover {
        background-color: #f1f7ff;
        transition: background-color 0.3s;
    }

    td img {
        border-radius: 50%;
        border: 2px solid #004080;
    }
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

    <!-- Table Section -->
    <div class="container mt-5">
        <div class="table-container">
            <h2 class="mb-4 text-primary">Employee List</h2>
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>Emp ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Dept</th>
                        <th>Salary</th>
                        <th>Profile Pic</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['empId'] ?></td>
                        <td><?= $row['fullName'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['phone'] ?></td>
                        <td><?= $row['department'] ?></td>
                        <td>₹<?= number_format($row['salary'], 2) ?></td>
                        <td>
                            <?php if ($row['profilePic']): ?>
                            <img src="<?= $row['profilePic'] ?>" width="50" height="50" style="object-fit: cover;">
                            <?php else: ?>N/A<?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-white text-center text-lg-start p-4 mt-auto border-top">
        <div class="container">
            <div class="row text-start">
                <div class="col-md-4 mb-3">
                    <h5>About Staff Sync</h5>
                    <p>Staff Sync is a simple and efficient platform designed to manage employee records, payroll,
                        departments, and reports — all in one place.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Terms & Conditions</h5>
                    <p>By using Staff Sync, you agree to our terms of service and privacy policy. Unauthorized access,
                        duplication, or misuse of employee data is strictly prohibited and may lead to legal
                        consequences.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Contact Us</h5>
                    <p>Email: support@staffsync.com</p>
                    <p>Phone: +91-98765-43210</p>
                    <p>Address: 101 Business St, Tech City, India</p>
                </div>
            </div>
            <hr class="border-light">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 Staff Sync. All rights reserved.</p>
                <small>Designed by Master</small>
            </div>
        </div>
    </footer>

</body>

</html>