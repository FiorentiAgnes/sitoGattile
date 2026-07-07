<?php
$host = '127.0.0.1'; 
$port = '3308';      //mia porta MySQL
$db   = 'gattile_db';
$user = 'registrator'; //utente con i permessi di INSERT
$pass = 'ToB31nsert?'; 

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
    
    //Connessione
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        $nome = $_POST['nome'] ?? '';
        $cognome = $_POST['cognome'] ?? '';
        $indirizzo = $_POST['indirizzo'] ?? '';
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $passwordHash = password_hash($password, PASSWORD_BCRYPT); //funzione di hash per crittografare le password

        //inserimento con Prepared Statement (per evitare SQL Injection)
        $stmt = $pdo->prepare("INSERT INTO utenti (nome, cognome, indirizzo, username, password, is_admin) VALUES (?, ?, ?, ?, ?, 0)"); //is_admin=0 di default

        
        $stmt->execute([$nome, $cognome, $indirizzo, $username, $passwordHash]);
        header("Location: ../login.php?msg=registrazione_ok"); //reindirizzamento a login.php
        exit;
    }

} catch (PDOException $e) {
    if ($e->getCode() == 23000) { //gestione violazione vincolo UNIQUE dello usenrname
        die("Errore: Questo username è già stato scelto. Torna indietro e riprova.");
    }
    die("Errore di connessione o inserimento: " . $e->getMessage());
}

?>