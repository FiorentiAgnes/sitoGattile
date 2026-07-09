<?php
session_start();

$host = '127.0.0.1'; 
$port = '3308';      //mia porta MySQL
$db   = 'gattile_db';
$user = 'lecture'; //utente con i permessi di SELECT
$pass = 'P@ssw0rd!';

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Errore di connessione al database: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_input = $_POST['username'] ?? '';
    $pass_input = $_POST['password'] ?? '';
    $ricordami = isset($_POST['ricordami']);

    try {
        $stmt = $pdo->prepare("SELECT * FROM utenti WHERE username = :username");
        $stmt->execute(['username' => $user_input]);
        $utente = $stmt->fetch(PDO::FETCH_ASSOC);

        $is_password_correct = false;

        if ($utente) {
            //doppio controllo: per password criptata o in chiaro 
            if (password_verify($pass_input, $utente['password']) || $utente['password'] === $pass_input) {
                $is_password_correct = true;
            }
        }

        if ($is_password_correct) {
            //variabili di sessione, incluso il flag is_admin
            $_SESSION['username'] = $utente['username'];
            $_SESSION['is_admin'] = (bool)$utente['is_admin'];

            if ($ricordami) {
                setcookie('ricordami', $user_input, time() + 259200, "/"); //72 ore -> 259200 secondi
            } else {
                setcookie('ricordami', '', time() - 3600, "/");
            }

            ob_clean();

            //gestione del reindirizzamento in base al ruolo dell'utente
            if ($_SESSION['is_admin']) {
                header("Location: ../inserimento_gatti.php");
            } else {
                header("Location: ../adozioni.php");
            }
            exit;

        } else {
            //credenziali errate: aggiunto ../
            header("Location: ../login.php?errore=1");
            exit;
        }

    } catch (PDOException $e) {
        die("Errore di connessione al database: " . $e->getMessage());
    }
} else {
    // aggiunto ../
    header("Location: ../login.php");
    exit;
}
?>