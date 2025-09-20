<!-- excuse_db.php -->
<?php
function submitExcuseLetter($pdo, $student_id, $program, $absence_date, $reason) {
    $stmt = $pdo->prepare("INSERT INTO excuse_letters (student_id, program, absence_date, reason) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$student_id, $program, $absence_date, $reason]);
}

function updateExcuseStatus($pdo, $excuse_id, $status, $admin_notes, $admin_id) {
    $stmt = $pdo->prepare("
        UPDATE excuse_letters 
        SET status = ?, admin_notes = ?, admin_id = ?, reviewed_at = NOW() 
        WHERE id = ?
    ");
    return $stmt->execute([$status, $admin_notes, $admin_id, $excuse_id]);
}

function getExcuseById($pdo, $excuse_id) {
    $stmt = $pdo->prepare("
        SELECT el.*, u.full_name as student_name, u.program 
        FROM excuse_letters el 
        JOIN users u ON el.student_id = u.id 
        WHERE el.id = ?
    ");
    $stmt->execute([$excuse_id]);
    return $stmt->fetch();
}