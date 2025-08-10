<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.html");
    exit;
}

require 'config.php';

$empId = $_POST['empId'];
$fullName = $_POST['fullName'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$salary = $_POST['salary'];
$department = $_POST['department'];

$profilePic = "";
if (isset($_FILES['profilePic']) && $_FILES['profilePic']['error'] === 0) {
    $uploadDir = "uploads/";
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir);
    }
    $fileName = basename($_FILES["profilePic"]["name"]);
    $targetFile = $uploadDir . time() . "_" . $fileName;
    if (move_uploaded_file($_FILES["profilePic"]["tmp_name"], $targetFile)) {
        $profilePic = $targetFile;
    }
}

// Insert employee into employees table
$sql = "INSERT INTO employees (empId, fullName, email, phone, address, salary, department, profilePic)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssdss", $empId, $fullName, $email, $phone, $address, $salary, $department, $profilePic);

if ($stmt->execute()) {
    // Update department employee count
    $updateSql = "UPDATE departments SET employee_count = employee_count + 1 WHERE department_name = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("s", $department);
    $updateStmt->execute();
    $updateStmt->close();

    // Redirect with success
    header("Location: addEmployee.php?success=1");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
