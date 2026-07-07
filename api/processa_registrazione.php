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
        // 2. Chiamata pulita all'utente con i permessi di INSERT
        $pdo = getDbConnection('registrator');
        
        $stmt = $pdo->prepare("INSERT INTO utenti (nome, cognome, indirizzo, username, password, is_admin) VALUES (?, ?, ?, ?, ?, 0)");
        $stmt->execute([$nome, $cognome, $indirizzo, $username, $passwordHash]);
        
        // 3. Inserimento ok: rimandiamo al login con una variabile di successo
        header("Location: ../login.php?msg=registrazione_ok");
        exit;

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { 
            // 4. Se lo username esiste già (violazione UNIQUE), redirigiamo SENZA usare die()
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