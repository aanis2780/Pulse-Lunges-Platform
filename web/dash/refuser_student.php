<?php
require_once __DIR__ . '/traitement/function.php'; require_role('id', '../login_admin.php');

require_once('traitement/function.php');

check_csrf();
$id = $_POST['id'] ?? '';

$query1=" DELETE FROM demande_student WHERE id =?;";
$value = array($id);

$result1= PDO($query1,$value);

if ($result1) {
  header("location: index.php");
}else{
  echo "erreur est produit";
}


?>