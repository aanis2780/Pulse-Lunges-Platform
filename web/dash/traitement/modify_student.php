<?php
require_once __DIR__ . '/function.php'; require_role('id', '../../login_admin.php');
check_csrf();

$id = $_GET['id'] ?? '';
if ($id === '' || empty($_POST['name']) || empty($_POST['date_of_birth']) || empty($_POST['email'])) {
    header("Location: ../student.php?etat=false2");
    exit();
}

$fields = [$_POST['name'], $_POST['date_of_birth'], $_POST['email']];
$query = 'UPDATE student SET name=?, date_of_birth=?, email=?';
// Empty password field means keep the current one.
if (!empty($_POST['password'])) {
    $query .= ', password=?';
    $fields[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
}
$fields[] = $id;

try {
    PDO($query . ' WHERE student_id=?', $fields);
    header("Location: ../student.php?etat=true");
} catch (PDOException $e) {
    error_log("modify_student: " . $e->getMessage());
    header("Location: ../student.php?etat=false1");
}
exit();
