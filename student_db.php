<!-- student_db.php -->
<?php
function getStudentExcuses($pdo, $student_id) {
    $stmt = $pdo->prepare("SELECT * FROM excuse_letters WHERE student_id = ? ORDER BY submission_date DESC");
    $stmt->execute([$student_id]);
    return $stmt->fetchAll();
}

function submitExcuseLetter($pdo, $student_id, $program, $absence_date, $reason) {
    $stmt = $pdo->prepare("INSERT INTO excuse_letters (student_id, program, absence_date, reason) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$student_id, $program, $absence_date, $reason]);
}
