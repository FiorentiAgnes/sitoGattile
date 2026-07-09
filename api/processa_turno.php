<?php
session_start();
require_once '../config/db.php';
header('Content-Type: application/json'); // Fondamentale! Diciamo che rispondiamo in JSON

if (!isset($_SESSION['username'])) {
    echo json_encode(["error" => "Utente non loggato"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data_turno = $_POST['data_turno'] ?? '';
    $orario = $_POST['orario'] ?? '';
    $username = $_SESSION['username'];

    if (!$data_turno || !$orario) {
        echo json_encode(["error" => "Dati mancanti."]);
        exit;
    }

    $fascia_oraria_datetime = $data_turno . ' ' . $orario;

    try {
        $pdo = getDbConnection('modifier'); 
        
        $stmtUser = $pdo->prepare("SELECT id FROM utenti WHERE username = ?");
        $stmtUser->execute([$username]);
        $utente_id = $stmtUser->fetchColumn();

        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM turni_volontariato WHERE fascia_oraria = ?");
        $checkStmt->execute([$fascia_oraria_datetime]);
        
        if ($checkStmt->fetchColumn() >= 2) {
            // ECCO IL JSON DI ERRORE RICHIESTO DAL PROF!
            echo json_encode(["error" => "Spiacenti, il limite di 2 volontari è già stato raggiunto per questo turno."]);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO turni_volontariato (utente_id, fascia_oraria) VALUES (?, ?)");
        $stmt->execute([$utente_id, $fascia_oraria_datetime]);

        echo json_encode(["success" => true]);
        exit;

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo json_encode(["error" => "Hai già prenotato un turno per questa fascia oraria."]);
            exit;
        }
        echo json_encode(["error" => "Errore di connessione o inserimento."]);
    }
}
?>