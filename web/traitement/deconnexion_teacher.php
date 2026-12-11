<?php

//la deconexxion du compte pour fermer la connexion a la session :



if (session_status() === PHP_SESSION_NONE) { session_start(); }

session_unset();

session_destroy();

header("location: ../login_teacher.php");

?>