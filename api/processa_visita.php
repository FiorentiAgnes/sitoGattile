<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Riceviamo la stringa degli ID (es: "1,3,4")
    $gatti_ids = $_POST['gatto_id'] ?? '';
    $data_visita = $_POST['data_visita'] ?? '';
    $username = $_SESSION['username'];

    if (empty($gatti_ids) || empty($data_visita)) {
        die("Errore: Seleziona almeno un gatto e una data per la visita.");
    }

    // Il campo datetime-local arriva dal form come "YYYY-MM-DDTHH:MM" (es: 2026-05-12T14:30)
    // MySQL vuole il formato "YYYY-MM-DD HH:MM:00". Lo convertiamo sostituendo la "T" con uno spazio!
    $data_ora = str_replace('T', ' ', $data_visita) . ':00';

    try {
        // Usiamo l'utente modifier perché scriviamo nel database
        $pdo = getDbConnection('modifier');

        // Trovo l'ID utente partendo dall'username in sessione
        $stmtUser = $pdo->prepare("SELECT id FROM utenti WHERE username = ?");
        $stmtUser->execute([$username]);
        $utente_id = $stmtUser->fetchColumn();

        if (!$utente_id) {
            die("Errore: Utente non trovato.");
        }

        // --- INIZIO TRANSAZIONE ---
        // Se una query fallisce, MySQL annullerà tutto, evitando dati a metà!
        $pdo->beginTransaction();

        // 1. Creo la prenotazione generale
        $stmtPrenotazione = $pdo->prepare("INSERT INTO prenotazioni_visite (utente_id, data_ora) VALUES (?, ?)");
        $stmtPrenotazione->execute([$utente_id, $data_ora]);
        
        // Pesco l'ID della prenotazione appena creata
        $prenotazione_id = $pdo->lastInsertId();

        // 2. Associo tutti i gatti scelti a questa prenotazione
        $gatti_array = explode(',', $gatti_ids); // Trasformo "1,3" nell'array [1, 3]
        $stmtVisitaGatti = $pdo->prepare("INSERT INTO visita_gatti (prenotazione_id, gatto_id) VALUES (?, ?)");

        foreach ($gatti_array as $gatto_id) {
            $gatto_id = (int)trim($gatto_id);
            if ($gatto_id > 0) {
                $stmtVisitaGatti->execute([$prenotazione_id, $gatto_id]);
            }
        }

        // --- CONFERMO LA TRANSAZIONE ---
        $pdo->commit();

        // Torno ad adozioni con il messaggio di successo!
        header("Location: ../adozioni.php?successo=1");
        exit;

    } catch (Exception $e) {
        // Se qualcosa va storto, annulliamo tutto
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