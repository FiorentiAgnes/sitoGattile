<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data_turno = $_POST['data_turno'] ?? '';
    $orario = $_POST['orario'] ?? '';
    $username = $_SESSION['username'];

    if (!$data_turno || !$orario) {
        die("Errore: Dati mancanti.");
    }

    $fascia_oraria_datetime = $data_turno . ' ' . $orario;

    try {
        $pdo = getDbConnection('modifier'); 
        
        // 1. Ricaviamo l'utente_id partendo dallo username in sessione
        $stmtUser = $pdo->prepare("SELECT id FROM utenti WHERE username = ?");
        $stmtUser->execute([$username]);
        $utente_id = $stmtUser->fetchColumn();

        if (!$utente_id) {
            die("Errore critico: Impossibile trovare l'ID utente.");
        }

        // 2. Controllo di sicurezza: verifichiamo che ci siano posti (se bypassano JS)
        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM turni_volontariato WHERE fascia_oraria = ?");
        $checkStmt->execute([$fascia_oraria_datetime]);
        
        if ($checkStmt->fetchColumn() >= 2) {
            die("Spiacenti, mentre compilavi il form qualcun altro ha prenotato l'ultimo posto disponibile in questo turno. Torna indietro.");
        }

        // 3. Inserimento del turno di volontariato
        $stmt = $pdo->prepare("INSERT INTO turni_volontariato (utente_id, fascia_oraria) VALUES (?, ?)");
        $stmt->execute([$utente_id, $fascia_oraria_datetime]);

        header("Location: ../volontariato.php?successo=1");
        exit;

    } catch (PDOException $e) {
        // Se si scatena l'errore 23000, significa che si è attivato il tuo 'vincolo_unico_turno'
        if ($e->getCode() == 23000) {
            header("Location: ../volontariato.php?errore=gia_prenotato");
            exit;
        }
        die("Errore di connessione o inserimento: " . $e->getMessage());
    }
} else {
    header("Location: ../volontariato.php");
    exit;
}
?>