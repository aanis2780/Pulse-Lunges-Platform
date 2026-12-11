<?php
require_once __DIR__ . '/function.php'; require_role('id', '../../login_admin.php');
check_csrf();

$id = $_POST['id'] ?? '';
try {
    // Results first, then the student (foreign keys).
    PDO("DELETE FROM quiz_resultat1 WHERE student_id = ?", [$id]);
    PDO("DELETE FROM quiz_resultat2 WHERE student_id = ?", [$id]);
    PDO("DELETE FROM quiz_resultat3 WHERE student_id = ?", [$id]);
    PDO("DELETE FROM student WHERE student_id = ?", [$id]);
    header("Location: ../student.php?etat=true");
} catch (PDOException $e) {
    error_log("Erreur lors de la suppression de l'étudiant : " . $e->getMessage());
    header("Location: ../student.php?etat=false");
}
exit();
