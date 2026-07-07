<?php
session_start();

$_SESSION = array(); //svuota array sessione

session_destroy(); //distrugge la sessione

header("Location: login.php"); //reindirizza alla pagina di login
exit;
?>