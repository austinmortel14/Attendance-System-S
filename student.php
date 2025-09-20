<!-- student.php -->
<?php
session_start();
require_once 'database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: index.php');
    exit();
}

require_once 'student_db.php';
$excuses = getStudentExcuses($pdo, $_SESSION['user_id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome, <?= $_SESSION['full_name'] ?></h1>
        <p>Program: <?= $_SESSION['program'] ?></p>
        
        <div class="nav">
            <a href="excuse_letters.php" class="btn">Submit Excuse Letter</a>
            <a href="logout.php" class="btn">Logout</a>
        </div>
        
        <h2>Your Excuse Letters</h2>
        <table>
            <tr>
                <th>Date of Absence</th>
                <th>Submission Date</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Admin Notes</th>
            </tr>
            <?php foreach ($excuses as $excuse): ?>
            <tr>
                <td><?= $excuse['absence_date'] ?></td>
                <td><?= $excuse['submission_date'] ?></td>
                <td><?= $excuse['reason'] ?></td>
                <td class="status-<?= $excuse['status'] ?>"><?= ucfirst($excuse['status']) ?></td>
                <td><?= $excuse['admin_notes'] ?: 'N/A' ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>