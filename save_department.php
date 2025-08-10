<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.html");
    exit;
}
require 'config.php';

$deptName = $_POST['deptName'];
$noOfEmployees = $_POST['noOfEmployees'];

$sql = "INSERT INTO departments (deptName, noOfEmployees) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $deptName, $noOfEmployees);

if ($stmt->execute()) {
    header("Location: view_departments.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
