<?php
session_start();
require_once 'config/db.php';

// Se non sei loggato, via da qui!
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];

try {
    // Usiamo l'utente di sola lettura
    $pdo = getDbConnection('lecture');
    
    // 1. Ricaviamo l'ID dell'utente loggato
    $stmtUser = $pdo->prepare("SELECT id FROM utenti WHERE username = ?");
    $stmtUser->execute([$username]);
    $utente_id = $stmtUser->fetchColumn();

    // 2. Query per le visite (incrociamo prenotazioni, gatti_scelti e gatti)
    // Usiamo GROUP_CONCAT per unire in una sola riga tutti i gatti scelti per una singola visita!
    $sqlVisite = "SELECT pv.data_ora, GROUP_CONCAT(g.nome SEPARATOR ', ') as gatti_scelti 
                  FROM prenotazioni_visite pv 
                  JOIN visita_gatti vg ON pv.id = vg.prenotazione_id 
                  JOIN gatti g ON vg.gatto_id = g.id 
                  WHERE pv.utente_id = ? 
                  GROUP BY pv.id 
                  ORDER BY pv.data_ora DESC";
    $stmtVisite = $pdo->prepare($sqlVisite);
    $stmtVisite->execute([$utente_id]);
    $mie_visite = $stmtVisite->fetchAll(PDO::FETCH_ASSOC);

    // 3. Query per i turni di volontariato
    $sqlTurni = "SELECT fascia_oraria FROM turni_volontariato WHERE utente_id = ? ORDER BY fascia_oraria DESC";
    $stmtTurni = $pdo->prepare($sqlTurni);
    $stmtTurni->execute([$utente_id]);
    $miei_turni = $stmtTurni->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    die("Errore database: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Le Mie Prenotazioni - Gattile</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🐾</text></svg>">
    <link rel="stylesheet" href="assets/css/style.css"> 
    
</head>
<body>
    <header>
        <nav>
            <a href="index.php">Home</a>
            <a href="adozioni.php">Adottami</a>
            <a href="volontariato.php">Volontariato</a>
            <a href="mie_prenotazioni.php">Le Mie Prenotazioni</a>
            <?php if ($is_admin): ?>
                <a href="inserimento_gatti.php">Gestione Gatti</a>
                <a href="admin_prenotazioni.php">Prenotazioni Utenti</a>
            <?php endif; ?>
        </nav>
        <div class="user-status">
            Utente: <?php echo htmlspecialchars($username); ?> | <a href="logout.php">Logout</a>
        </div>
    </header>

    <main>
        <h1>Area Personale: Le tue attività</h1>
        
        <h2>Le tue visite per adozioni prenotate</h2>
        <?php if (empty($mie_visite)): ?>
            <p>Non hai ancora prenotato nessuna visita.</p>
        <?php else: ?>
            <table class="tabella-dati">
                <tr><th>Data e Ora</th><th>Gatti Selezionati per la visita</th></tr>
                <?php foreach ($mie_visite as $visita): ?>
                    <tr>
                        <td><?php echo date('d/m/Y - H:i', strtotime($visita['data_ora'])); ?></td>
                        <td><strong><?php echo htmlspecialchars($visita['gatti_scelti']); ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <h2>I tuoi turni di volontariato</h2>
        <?php if (empty($miei_turni)): ?>
            <p>Non hai ancora prenotato nessun turno di volontariato.</p>
        <?php else: ?>
            <table class="tabella-dati">
                <tr><th>Giorno</th><th>Fascia Oraria</th></tr>
                <?php foreach ($miei_turni as $turno): ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($turno['fascia_oraria'])); ?></td>
                        <td><?php echo date('H:i', strtotime($turno['fascia_oraria'])) == '09:00' ? 'Mattina (09:00 - 13:00)' : 'Pomeriggio (14:00 - 18:00)'; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </main>
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Dove Siamo</h3>
                <p>Via dei Gatti, 5 - 10118 Torino (TO)</p>
            </div>
            <div class="footer-section">
                <h3>Contatti</h3>
                <p>Email: adozioni@gattile.it - Tel: +39 123456789</p>
            </div>
            <div class="footer-section">
                <h3>Orari Visite</h3>
                <p>Lun - Sab: 09:00 - 18:00 - Domenica: Chiuso</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026  Gattile </p>
        </div>
    </footer>
</body>
</html>