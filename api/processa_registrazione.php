<?php
session_start();

require_once '../config/db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nome = trim($_POST['nome'] ?? '');
    $cognome = trim($_POST['cognome'] ?? '');
    $indirizzo = trim($_POST['indirizzo'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $passwordHash = password_hash($password, PASSWORD_BCRYPT);

    try {
        //connessione utente registrator
        $pdo = getDbConnection('registrator');
        //inserimento utenti, id_admin: 0
        $stmt = $pdo->prepare("INSERT INTO utenti (nome, cognome, indirizzo, username, password, is_admin) VALUES (?, ?, ?, ?, ?, 0)");
        $stmt->execute([$nome, $cognome, $indirizzo, $username, $passwordHash]);
        //inserimento riuscito
        header("Location: ../login.php?msg=registrazione_ok");
        exit;

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { 
            //se esiste già un utente con stesso username
            header("Location: ../registrazione.php?errore=username");
            exit;
        }
        die("Errore di connessione o inserimento: " . $e->getMessage());
    }
} else {
    header("Location: ../registrazione.php"); 
    exit;
}
?>