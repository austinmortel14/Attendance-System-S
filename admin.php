<!-- admin.php -->
<?php
session_start();
require_once 'database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

require_once 'admin_db.php';
$pending_excuses = getPendingExcuses($pdo);
$programs = getPrograms($pdo);
$selected_program = isset($_GET['program']) ? $_GET['program'] : 'all';
$excuses = $selected_program === 'all' ? 
    getAllExcuses($pdo) : 
    getExcusesByProgram($pdo, $selected_program);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Admin Dashboard</h1>
        <div class="nav">
            <a href="logout.php" class="btn">Logout</a>
        </div>
        
        <h2>Pending Excuse Letters (<?= count($pending_excuses) ?>)</h2>
        <table>
            <tr>
                <th>Student</th>
                <th>Program</th>
                <th>Date of Absence</th>
                <th>Reason</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($pending_excuses as $excuse): ?>
            <tr>
                <td><?= $excuse['full_name'] ?></td>
                <td><?= $excuse['program'] ?></td>
                <td><?= $excuse['absence_date'] ?></td>
                <td><?= $excuse['reason'] ?></td>
                <td>
                    <a href="excuse_letters.php?action=review&id=<?= $excuse['id'] ?>" class="btn">Review</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        
        <h2>All Excuse Letters</h2>
        <form method="GET">
            <div class="form-group">
                <label>Filter by Program:</label>
                <select name="program" onchange="this.form.submit()">
                    <option value="all" <?= $selected_program === 'all' ? 'selected' : '' ?>>All Programs</option>
                    <?php foreach ($programs as $program): ?>
                    <option value="<?= $program ?>" <?= $selected_program === $program ? 'selected' : '' ?>><?= $program ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
        
        <table>
            <tr>
                <th>Student</th>
                <th>Program</th>
                <th>Date of Absence</th>
                <th>Submission Date</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Admin Notes</th>
            </tr>
            <?php foreach ($excuses as $excuse): ?>
            <tr>
                <td><?= $excuse['full_name'] ?></td>
                <td><?= $excuse['program'] ?></td>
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