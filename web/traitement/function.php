<?php
require_once __DIR__ . '/../config.php';
ini_set('display_errors', '0');

function is_admin($type){
    return $type === "admin" ? 1 : 0;
}

function is_professeur($type){
    return $type === "professeur" ? 1 : 0;
}

function is_etudiant($type){
    return $type === "etudiant" ? 1 : 0;
}

function TypeUser($type){
    $type = strtolower($type);
    return $type === "admin" ? 1 : ($type === "professeur" ? 0 : ($type === "etudiant" ? -1 : null));
}

// Must run before any output. $key: 'id' (admin), 'teacher_id' or 'student_id'.
function require_role($key, $loginPage){
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION[$key])) {
        header("Location: " . $loginPage);
        exit();
    }
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
}

// Hidden input for every POST form that changes data.
function csrf_field(){
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf'] ?? '') . '">';
}

function check_csrf(){
    if ($_SERVER['REQUEST_METHOD'] !== 'POST'
        || !hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Requête invalide.');
    }
}

function e($s){
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8', false); // false: some DB rows are already escaped by test_input()
}

function connecte(){
    static $db = null;
    if ($db) {
        return $db;
    }
    try {
        $db = new PDO(DB_DSN, DB_USER, DB_PASS);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $db;
    } catch (PDOException $e) {
        error_log("DB connection error: " . $e->getMessage());
        http_response_code(503);
        exit("Service momentanément indisponible.");
    }
}

function PDO($query, $array = []) {
    $db = connecte();
    $stm = $db->prepare($query);

    // Count placeholders in query
    $placeholdersCount = substr_count($query, '?');

    // Only bind values if placeholders exist
    if ($placeholdersCount > 0) {
        if ($placeholdersCount !== count($array)) {
            throw new PDOException("Error: Mismatch between placeholders and bound values.");
        }
        foreach ($array as $index => $value) {
            $stm->bindValue($index + 1, $value);
        }
    } else {
        // Ignore extra values instead of throwing an error
        $array = []; 
    }

    $stm->execute();
    return $stm;
}

function display_message($values){
    $query = "SELECT * FROM message WHERE recepteur_id = ? AND recepteur_type = ? ORDER BY id_msg DESC";
    $stm = PDO($query, $values);
    return $stm->rowCount() ? $stm : null;
}

function search_image($path, $code){
    foreach (scandir($path) as $file) {
        if ($file !== "." && $file !== ".." && pathinfo($file, PATHINFO_FILENAME) === $code) {
            return 1;
        }
    }
    return 0;
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}

function test_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? 1 : 0;
}

function check_existe_email_student($email){
    $queries = [
        "SELECT email FROM student WHERE email=?",
        "SELECT email FROM demande_student WHERE email=?"
    ];
    foreach ($queries as $query) {
        if (PDO($query, [$email])->rowCount() != 0) return 0;
    }
    return 1;
}

function check_existe_email_teacher($email){
    $queries = [
        "SELECT email FROM teacher WHERE email=?",
        "SELECT email FROM demande_teacher WHERE email=?"
    ];
    foreach ($queries as $query) {
        if (PDO($query, [$email])->rowCount() != 0) return 0;
    }
    return 1;
}

function check_existe_filiere_id($filiere_id){
    return PDO("SELECT filiere_id FROM user WHERE filiere_id=?", [$filiere_id])->rowCount() ? 0 : 1;
}

function check_existe_filiere_nom($filiere){
    return PDO("SELECT filiere FROM user WHERE filiere=?", [$filiere])->rowCount() ? 0 : 1;
}
?>
