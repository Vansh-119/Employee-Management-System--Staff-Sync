<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.html");
    exit;
}
require 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM departments WHERE id=$id");
    $dept = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $deptName = $_POST['deptName'];
    $noOfEmployees = $_POST['noOfEmployees'];

    $sql = "UPDATE departments SET deptName=?, noOfEmployees=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $deptName, $noOfEmployees, $id);
    $stmt->execute();

    header("Location: view_departments.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Department</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h2>Edit Department</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Department Name</label>
            <input type="text" name="deptName" class="form-control" value="<?= $dept['deptName'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Number of Employees</label>
            <input type="number" name="noOfEmployees" class="form-control" value="<?= $dept['noOfEmployees'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</body>
</html>
