<?php
require_once __DIR__ . '/function.php'; require_role('teacher_id', '../login_teacher.php'); check_csrf();
require_once("function.php");
if (isset($_POST['id'])) {
    $query1 = "DELETE FROM cours where cours_id= ?";
    $query2 = "DELETE FROM cours_audio where cours_id = ?";
    $values = array($_POST['id']);
    PDO($query1, $values);
    PDO($query2, $values);
    echo '<script> document.location.replace("../index_teacher.php?etat=true"); </script>';
} else {
    echo '<script > document.location.replace("../index_teacher.php?etat=false"); </script>';
}
?>