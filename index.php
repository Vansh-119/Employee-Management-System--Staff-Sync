<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.html");
    exit;
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee Management System</title>

    <!-- Bootstrap CSS -->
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

        .btn-login {
            border-radius: 20px;
            padding: 6px 20px;
        }

        .card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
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
                    <li class="nav-item"><a class="nav-link" href="view_department.php">View departments</a></li>
                    <li class="nav-item"><a href="logout.php" class="btn btn-outline-danger">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container-fluid py-5">
        <section class="text-center mb-5">
            <h2 class="mb-3">Welcome to the Employee Management System</h2>
            <p class="lead">Use this platform to manage your organization's employee records efficiently.</p>
            <img src="images/background.jpg" alt="Employee management system" class="img-fluid rounded shadow mb-4"
                style="max-width: 900px;">
        </section>

        <!-- Key Features -->
        <section class="container mb-5">
            <h3 class="text-center mb-4">Core Features</h3>
            <div class="row text-center">
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Employee Registration</h5>
                            <p class="card-text">Easily add, edit, and remove employee records with a streamlined form
                                and photo upload system.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Department Management</h5>
                            <p class="card-text">Organize employees by departments, manage department heads, and control
                                roles efficiently.</p>
                        </div>
                    </div>
                </div>
                
            </div>
        </section>

        <!-- Getting Started -->
        <section class="bg-light py-5">
            <div class="container text-center">
                <h3 class="mb-3">Getting Started</h3>
                <p class="mb-4">To begin, go to the navigation bar and click <strong>"Add New Employee"</strong> or
                    explore other features such as managing departments, checking salaries, or generating reports.</p>
                <a href="addEmployee.php" class="btn btn-primary btn-lg rounded-pill">Add Your First Employee</a>
            </div>
        </section>
    </main>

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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>