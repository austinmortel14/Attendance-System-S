<!-- admin_db.php -->
<?php
function getPendingExcuses($pdo) {
    $stmt = $pdo->prepare("
        SELECT el.*, u.full_name 
        FROM excuse_letters el 
        JOIN users u ON el.student_id = u.id 
        WHERE el.status = 'pending' 
        ORDER BY el.submission_date DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getAllExcuses($pdo) {
    $stmt = $pdo->prepare("
        SELECT el.*, u.full_name 
        FROM excuse_letters el 
        JOIN users u ON el.student_id = u.id 
        ORDER BY el.submission_date DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getExcusesByProgram($pdo, $program) {
    $stmt = $pdo->prepare("
        SELECT el.*, u.full_name 
        FROM excuse_letters el 
        JOIN users u ON el.student_id = u.id 
        WHERE el.program = ?
        ORDER BY el.submission_date DESC
    ");
    $stmt->execute([$program]);
    return $stmt->fetchAll();
}

function getPrograms($pdo) {
    $stmt = $pdo->prepare("SELECT DISTINCT program FROM excuse_letters WHERE program IS NOT NULL");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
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
?>