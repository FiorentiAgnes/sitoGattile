<?php
session_start();
require_once 'config/db.php';

// Gestione sessione per header dinamico
$is_logged_in = isset($_SESSION['username']);
$username = $is_logged_in ? $_SESSION['username'] : 'non loggato';

// Peschiamo gli ultimi 2 gatti arrivati usando l'utente in sola lettura
try {
    $pdo = getDbConnection('lecture');
    $stmt = $pdo->query("SELECT * FROM gatti ORDER BY data_arrivo DESC LIMIT 2");
    $ultimi_arrivi = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $ultimi_arrivi = [];
    $errore_db = "Impossibile caricare gli ultimi arrivi in questo momento.";
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Gattile</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🐾</text></svg>">
    <link rel="stylesheet" href="assets/css/style.css"> 
    
</head>
<body>

    <header>
        <nav>
            <a href="index.php">Home</a>
            <a href="adozioni.php">Adottami</a>
            <a href="volontariato.php">Volontariato</a>
            
            <?php if (isset($_SESSION['username'])): ?>
                <a href="mie_prenotazioni.php">Le Mie Prenotazioni</a>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                <a href="inserimento_gatti.php">Gestione Gatti</a>
                <a href="admin_prenotazioni.php">Prenotazioni Utenti</a>
            <?php endif; ?>
        </nav>
        
        <div class="user-status">
            Utente: <?php echo htmlspecialchars($username); ?>
            <?php if ($is_logged_in): ?>
                | <a href="logout.php">Logout</a>
            <?php else: ?>
                | <a href="login.php">Accedi</a> | <a href="registrazione.php">Registrati</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <h1>Benvenuti al Gattile!🐾</h1>
        <p>Ogni giorno ci dedichiamo con amore alla cura dei gatti meno fortunati, 
            curandoli e preparandoli a una nuova vita. 
            Scopri chi sta aspettando proprio te</p>
        
        

        <h2>I Nuovi Ospiti in Cerca di Casa🐾</h2>
        <p>Scopri i due nuovi arrivati nella nostra famiglia:</p>

        <?php if (isset($errore_db)): ?>
            <p style="color: red;"><?php echo $errore_db; ?></p>
        <?php else: ?>
            <div class="ultimi-arrivi-container">
                <?php foreach ($ultimi_arrivi as $gatto): 
                    
                    // --- TRUCCO IMMAGINE IN PHP ---
                    // Costruiamo il percorso dove DOVREBBE essere la foto (es: assets/img/gatti/1.jpg)
                    $percorso_ideale = "assets/img/gatti/" . $gatto['id'] . ".jpg";
                    
                    // Se il file esiste usiamo quello, altrimenti carichiamo il placeholder!
                    $immagine_da_mostrare = file_exists($percorso_ideale) ? $percorso_ideale : "assets/placeholder_gatto.png";
                ?>
                    <div class="gatto-card">
                        <img src="<?php echo htmlspecialchars($immagine_da_mostrare); ?>" alt="Foto di <?php echo htmlspecialchars($gatto['nome']); ?>">
                        
                        <h3 style="color: #ff9800; margin: 0 0 5px 0;"><?php echo htmlspecialchars($gatto['nome']); ?> (<?php echo htmlspecialchars($gatto['sesso']); ?>)</h3>
                        <p style="font-size: 0.9em; color: #555; margin-top: 0;"><strong>Arrivato il:</strong> <?php echo date('d/m/Y', strtotime($gatto['data_arrivo'])); ?></p>
                        
                        <hr style="border: 0; border-top: 1px solid #ffcc80;">
                        
                        <div class="info-grid">
                            <p><strong>Razza:</strong><br><?php echo htmlspecialchars($gatto['razza']); ?></p>
                            <p><strong>Età:</strong><br><?php echo (int)$gatto['eta']; ?> mesi</p>
                            <p><strong>Mantello:</strong><br><?php echo htmlspecialchars($gatto['colore_mantello']); ?></p>
                            <p><strong>Pelo:</strong><br><?php echo htmlspecialchars($gatto['lunghezza_pelo']); ?></p>
                            <p><strong>Occhi:</strong><br><?php echo htmlspecialchars($gatto['colore_occhi']); ?></p>
                            <p><strong>Peso:</strong><br><?php echo htmlspecialchars($gatto['peso']); ?> Kg</p>
                        </div>
                        
                        <hr style="border: 0; border-top: 1px solid #ffcc80;">
                        
                        <p style="font-size: 0.9em; font-style: italic;">"<?php echo htmlspecialchars($gatto['descrizione']); ?>"</p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <p style="margin-top: 20px;">
            Vuoi vedere tutti gli altri gatti? <a href="adozioni.php">Visita la pagina delle adozioni!</a>
        </p>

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