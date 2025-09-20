<!-- excuse_letters.php -->
<?php
session_start();
require_once 'database.php';
require_once 'excuse_db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SESSION['role'] === 'student' && isset($_POST['submit_excuse'])) {
        $absence_date = $_POST['absence_date'];
        $reason = $_POST['reason'];
        
        if (submitExcuseLetter($pdo, $_SESSION['user_id'], $_SESSION['program'], $absence_date, $reason)) {
            $message = "Excuse letter submitted successfully!";
        } else {
            $message = "Error submitting excuse letter.";
        }
    } elseif ($_SESSION['role'] === 'admin' && isset($_POST['review_excuse'])) {
        $excuse_id = $_POST['excuse_id'];
        $status = $_POST['status'];
        $admin_notes = $_POST['admin_notes'];
        
        if (updateExcuseStatus($pdo, $excuse_id, $status, $admin_notes, $_SESSION['user_id'])) {
            $message = "Excuse letter updated successfully!";
        } else {
            $message = "Error updating excuse letter.";
        }
    }
}

// Get excuse for review if admin
$excuse_to_review = null;
if ($_SESSION['role'] === 'admin' && isset($_GET['action']) && $_GET['action'] === 'review' && isset($_GET['id'])) {
    $excuse_to_review = getExcuseById($pdo, $_GET['id']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Excuse Letters</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Excuse Letters</h1>
        
        <div class="nav">
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="admin.php" class="btn">Back to Admin Dashboard</a>
            <?php else: ?>
                <a href="student.php" class="btn">Back to Student Dashboard</a>
            <?php endif; ?>
            <a href="logout.php" class="btn">Logout</a>
        </div>
        
        <?php if ($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>
        
        <?php if ($_SESSION['role'] === 'student'): ?>
            <h2>Submit New Excuse Letter</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Date of Absence:</label>
                    <input type="date" name="absence_date" required max="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label>Reason:</label>
                    <textarea name="reason" required></textarea>
                </div>
                <button type="submit" name="submit_excuse" class="btn">Submit Excuse Letter</button>
            </form>
        <?php endif; ?>
        
        <?php if ($_SESSION['role'] === 'admin' && $excuse_to_review): ?>
            <h2>Review Excuse Letter</h2>
            <div class="excuse-details">
                <p><strong>Student:</strong> <?= $excuse_to_review['student_name'] ?></p>
                <p><strong>Program:</strong> <?= $excuse_to_review['program'] ?></p>
                <p><strong>Date of Absence:</strong> <?= $excuse_to_review['absence_date'] ?></p>
                <p><strong>Submission Date:</strong> <?= $excuse_to_review['submission_date'] ?></p>
                <p><strong>Reason:</strong> <?= $excuse_to_review['reason'] ?></p>
            </div>
            
            <form method="POST">
                <input type="hidden" name="excuse_id" value="<?= $excuse_to_review['id'] ?>">
                <div class="form-group">
                    <label>Status:</label>
                    <select name="status" required>
                        <option value="approved">Approve</option>
                        <option value="rejected">Reject</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Admin Notes:</label>
                    <textarea name="admin_notes"></textarea>
                </div>
                <button type="submit" name="review_excuse" class="btn">Submit Review</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>