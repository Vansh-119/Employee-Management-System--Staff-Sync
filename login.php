<?php
session_start();
require 'config.php';

$username = $_POST['username'];
$password = md5($_POST['password']); // Matches with MD5 used in DB

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $_SESSION['loggedin'] = true;
    $_SESSION['username'] = $username;
    header("Location: index.php");
} else {
    echo "Invalid login. <a href='login.html'>Try again</a>";
}
?>
