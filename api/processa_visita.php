<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //stringa degli id dei gatti selezionati, separati da virgola
    $gatti_ids = $_POST['gatto_id'] ?? '';
    $data_visita = $_POST['data_visita'] ?? '';
    $username = $_SESSION['username'];

    if (empty($gatti_ids) || empty($data_visita)) {
        die("Errore: Seleziona almeno un gatto e una data per la visita.");
    }

    //conversione data in formato MySQL DATETIME
    $data_ora = str_replace('T', ' ', $data_visita) . ':00';

    try {
        $pdo = getDbConnection('modifier');
        $stmtUser = $pdo->prepare("SELECT id FROM utenti WHERE username = ?");
        $stmtUser->execute([$username]);
        $utente_id = $stmtUser->fetchColumn();

        if (!$utente_id) {
            die("Errore: Utente non trovato.");
        }

        //inizio
        $pdo->beginTransaction();

        //creazione della prenotazione della visita
        $stmtPrenotazione = $pdo->prepare("INSERT INTO prenotazioni_visite (utente_id, data_ora) VALUES (?, ?)");
        $stmtPrenotazione->execute([$utente_id, $data_ora]);
        
        $prenotazione_id = $pdo->lastInsertId();

        $gatti_array = explode(',', $gatti_ids); //array degli id dei gatti selezionati
        $stmtVisitaGatti = $pdo->prepare("INSERT INTO visita_gatti (prenotazione_id, gatto_id) VALUES (?, ?)");

        foreach ($gatti_array as $gatto_id) {
            $gatto_id = (int)trim($gatto_id);
            if ($gatto_id > 0) {
                $stmtVisitaGatti->execute([$prenotazione_id, $gatto_id]);
            }
        }

        //conferma 
        $pdo->commit();

        //messaggio di successo e reindirizzamento alla pagina delle adozioni
        header("Location: ../adozioni.php?successo=1");
        exit;

    } catch (Exception $e) {
    
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        die("Errore durante la prenotazione: " . $e->getMessage());
    }
} else {
    header("Location: ../adozioni.php");
    exit;
}
?>