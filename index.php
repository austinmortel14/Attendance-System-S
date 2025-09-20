<!-- index.php -->
<?php
session_start();
require_once 'database.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin.php');
    } else {
        header('Location: student.php');
    }
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>School Attendance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>School Attendance System</h1>
        <p>Please log in to access the system</p>
        <a href="login.php" class="btn">Login</a>
    </div>
</body>
</html>