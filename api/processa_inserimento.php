<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['username']) || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ricezione Dati
    $gatto_id = $_POST['gatto_id'] ?? '';
    $nome = trim($_POST['nome'] ?? '');
    $razza = trim($_POST['razza'] ?? '');
    $colore_mantello = trim($_POST['colore_mantello'] ?? '');
    $eta = (int)($_POST['eta'] ?? 0);
    $data_arrivo = $_POST['data_arrivo'] ?? '';
    $descrizione = trim($_POST['descrizione'] ?? '');
    
    // Nuovi Campi
    $peso = (float)($_POST['peso'] ?? 0.0);
    $sesso = $_POST['sesso'] ?? 'M';
    $lunghezza_pelo = $_POST['lunghezza_pelo'] ?? 'Corto';
    $colore_occhi = trim($_POST['colore_occhi'] ?? '');

    try {
        $pdo = getDbConnection('modifier');

        if ($gatto_id === '') {
            // È UN INSERIMENTO NUOVO
            $sql = "INSERT INTO gatti (nome, razza, colore_mantello, eta, data_arrivo, descrizione, peso, sesso, lunghezza_pelo, colore_occhi) 
                    VALUES (:nome, :razza, :colore_mantello, :eta, :data_arrivo, :descrizione, :peso, :sesso, :lunghezza_pelo, :colore_occhi)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':nome'=>$nome, ':razza'=>$razza, ':colore_mantello'=>$colore_mantello, ':eta'=>$eta, ':data_arrivo'=>$data_arrivo, ':descrizione'=>$descrizione, ':peso'=>$peso, ':sesso'=>$sesso, ':lunghezza_pelo'=>$lunghezza_pelo, ':colore_occhi'=>$colore_occhi]);
            
            // Prendiamo l'ID appena generato
            $id_definitivo = $pdo->lastInsertId();
        } else {
            // È UNA MODIFICA
            $sql = "UPDATE gatti SET nome=:nome, razza=:razza, colore_mantello=:colore_mantello, eta=:eta, data_arrivo=:data_arrivo, descrizione=:descrizione, peso=:peso, sesso=:sesso, lunghezza_pelo=:lunghezza_pelo, colore_occhi=:colore_occhi 
                    WHERE id=:id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':nome'=>$nome, ':razza'=>$razza, ':colore_mantello'=>$colore_mantello, ':eta'=>$eta, ':data_arrivo'=>$data_arrivo, ':descrizione'=>$descrizione, ':peso'=>$peso, ':sesso'=>$sesso, ':lunghezza_pelo'=>$lunghezza_pelo, ':colore_occhi'=>$colore_occhi, ':id'=>$gatto_id]);
            
            $id_definitivo = $gatto_id;
        }

        // --- GESTIONE UPLOAD IMMAGINE FANTASMA ---
        if (isset($_FILES['foto_gatto']) && $_FILES['foto_gatto']['error'] === UPLOAD_ERR_OK) {
            $cartella_destinazione = '../assets/img/gatti/';
            
            // Se la cartella non esiste, la crea in automatico!
            if (!is_dir($cartella_destinazione)) {
                mkdir($cartella_destinazione, 0777, true);
            }

            $nome_file_finale = $id_definitivo . '.jpg';
            $percorso_completo = $cartella_destinazione . $nome_file_finale;

            // Sposta il file dal file temporaneo alla cartella definitiva
            move_uploaded_file($_FILES['foto_gatto']['tmp_name'], $percorso_completo);
        }

        header("Location: ../inserimento_gatti.php?successo=1");
        exit;

    } catch (Exception $e) {
        die("Errore database: " . $e->getMessage());
    }
}
?>