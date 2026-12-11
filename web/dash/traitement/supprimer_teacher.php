<?php
require_once __DIR__ . '/function.php'; require_role('id', '../../login_admin.php');
check_csrf();

try {
    PDO("DELETE FROM teacher WHERE teacher_id=?", [$_POST['id'] ?? '']);
    header("Location: ../teacher.php?etat=true");
} catch (PDOException $e) {
    error_log("Erreur lors de la suppression du professeur : " . $e->getMessage());
    header("Location: ../teacher.php?etat=false");
}
exit();
