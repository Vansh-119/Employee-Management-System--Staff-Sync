<?php
require 'config.php'; // Database connection
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Add Employee - Staff Sync</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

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
        .form-section {
            background: #ffffff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        footer {
            background-color: #002b4d;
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

    <!-- Add Employee Form -->
    <main class="container my-5">
        <div class="form-section mx-auto col-md-8">
            <h2 class="text-center mb-4">Add New Employee</h2>
            <form action="add_employee.php" method="POST" enctype="multipart/form-data" id="employeeForm">
                <div class="mb-3">
                    <label for="empId" class="form-label">Employee ID</label>
                    <input type="text" name="empId" id="empId" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="fullName" class="form-label">Full Name</label>
                    <input type="text" name="fullName" id="fullName" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea name="address" id="address" class="form-control" rows="2"></textarea>
                </div>

                <div class="mb-3">
                    <label for="salary" class="form-label">Salary</label>
                    <input type="number" name="salary" id="salary" class="form-control" step="0.01">
                </div>

                <div class="mb-3">
                    <label for="department" class="form-label">Department</label>
                    <select name="department" id="department" class="form-control" required>
                        <option value="">Select Department</option>
                        <?php
                        $result = $conn->query("SELECT department_name FROM departments ORDER BY department_name ASC");
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='" . htmlspecialchars($row['department_name']) . "'>" . htmlspecialchars($row['department_name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="profilePic" class="form-label">Profile Picture</label>
                    <input type="file" name="profilePic" id="profilePic" class="form-control">
                </div>

                <div class="text-center mt-auto">
                    <button type="submit" class="btn btn-primary" style="border-radius: 10px; padding: 10px 10px;">Add Employee</button>
                </div>
            </form>

            <div class="text-center mt-4">
                <a href="view_employee.php" class="btn btn-success" style="border-radius: 10px; padding: 10px 10px;">
                    View Employees
                </a>
            </div>
        </div>
    </main>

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
                    <p>By using Staff Sync, you agree to our terms of service and privacy policy.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Contact Us</h5>
                    <p>Email: support@staffsync.com</p>
                    <p>Phone: +91-98765-43210</p>
                </div>
            </div>
            <hr class="border-light" />
            <div class="text-center">
                <p class="mb-0">&copy; 2025 Staff Sync. All rights reserved.</p>
                <small>Designed by Master</small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
