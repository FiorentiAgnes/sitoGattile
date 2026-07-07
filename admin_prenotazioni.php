<?php
session_start();
require_once 'config/db.php';

// Sicurezza: Solo Admin!
if (!isset($_SESSION['username']) || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

try {
    $pdo = getDbConnection('lecture');
    
    // 1. Tutte le visite (con Nome, Cognome e Username di chi ha prenotato)
    $sqlVisite = "SELECT pv.data_ora, u.nome, u.cognome, u.username, GROUP_CONCAT(g.nome SEPARATOR ', ') as gatti_scelti 
                  FROM prenotazioni_visite pv 
                  JOIN utenti u ON pv.utente_id = u.id
                  JOIN visita_gatti vg ON pv.id = vg.prenotazione_id 
                  JOIN gatti g ON vg.gatto_id = g.id 
                  GROUP BY pv.id 
                  ORDER BY pv.data_ora DESC";
    $tutte_visite = $pdo->query($sqlVisite)->fetchAll(PDO::FETCH_ASSOC);

    // 2. Tutti i turni di volontariato
    $sqlTurni = "SELECT tv.fascia_oraria, u.nome, u.cognome, u.username 
                 FROM turni_volontariato tv 
                 JOIN utenti u ON tv.utente_id = u.id
                 ORDER BY tv.fascia_oraria DESC";
    $tutti_turni = $pdo->query($sqlTurni)->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    die("Errore database: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Pannello Admin - Prenotazioni</title>
    <link rel="stylesheet" href="assets/css/style.css"> 
    <style>
        .user-status { position: absolute; top: 10px; right: 20px; font-weight: bold; }
        .tabella-dati { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .tabella-dati th, .tabella-dati td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .tabella-dati th { background-color: #ff5722; color: white;}
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="index.php">Home</a>
            <a href="adozioni.php">Adottami</a>
            <a href="volontariato.php">Volontariato</a>
            <a href="mie_prenotazioni.php">Le Mie Prenotazioni</a>
            <a href="inserimento_gatti.php">Gestione Gatti</a>
            <a href="admin_prenotazioni.php">Prenotazioni Utenti</a>
        </nav>
        <div class="user-status">
            Admin: <?php echo htmlspecialchars($username); ?> | <a href="logout.php">Logout</a>
        </div>
    </header>

    <main>
        <h1>Gestione Globale Prenotazioni</h1>
        <p>Qui puoi visualizzare le attività di tutti gli utenti registrati.</p>

        <h2>Visite Conoscitive Fissate</h2>
        <?php if (empty($tutte_visite)): ?>
            <p>Nessuna visita in programma.</p>
        <?php else: ?>
            <table class="tabella-dati">
                <tr><th>Data e Ora</th><th>Utente</th><th>Username</th><th>Gatti Richiesti</th></tr>
                <?php foreach ($tutte_visite as $visita): ?>
                    <tr>
                        <td><?php echo date('d/m/Y - H:i', strtotime($visita['data_ora'])); ?></td>
                        <td><?php echo htmlspecialchars($visita['nome'] . ' ' . $visita['cognome']); ?></td>
                        <td>@<?php echo htmlspecialchars($visita['username']); ?></td>
                        <td><strong><?php echo htmlspecialchars($visita['gatti_scelti']); ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <h2>Turni Volontari Fissati</h2>
        <?php if (empty($tutti_turni)): ?>
            <p>Nessun turno di volontariato prenotato.</p>
        <?php else: ?>
            <table class="tabella-dati">
                <tr><th>Giorno</th><th>Fascia Oraria</th><th>Utente Volontario</th></tr>
                <?php foreach ($tutti_turni as $turno): ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($turno['fascia_oraria'])); ?></td>
                        <td><?php echo date('H:i', strtotime($turno['fascia_oraria'])) == '09:00' ? 'Mattina (09:00 - 13:00)' : 'Pomeriggio (14:00 - 18:00)'; ?></td>
                        <td><?php echo htmlspecialchars($turno['nome'] . ' ' . $turno['cognome']); ?> (@<?php echo htmlspecialchars($turno['username']); ?>)</td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>