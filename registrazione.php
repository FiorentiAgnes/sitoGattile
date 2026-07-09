<?php
session_start();

// LOGICA: Se un utente è già loggato, non ha senso che si registri di nuovo
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrazione - Gattile</title><link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🐾</text></svg>">
    <link rel="stylesheet" href="assets/css/style.css"> 
</head>
<body>
    <header>
        <nav>
            <a href="index.php">Home</a>
            <a href="adozioni.php">Adottami</a>
            <a href="volontariato.php">Volontariato</a>
        </nav>
        <div class="user-status">
            Utente: non loggato | <a href="login.php">Accedi</a>
        </div>
    </header>

    <main>
        <h1>Registrazione Nuovo Utente</h1>
        <p>Unisciti alla nostra community per poter adottare i nostri amici a quattro zampe o fare volontariato!</p>

        <?php if (isset($_GET['errore']) && $_GET['errore'] == 'username'): ?>
            <div style="color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; margin-bottom: 20px; border-radius: 5px;">
                <strong>Errore:</strong> Questo username è già stato scelto. Scegline un altro.
            </div>
        <?php endif; ?>

        <div id="error-message" style="color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; margin-bottom: 20px; border-radius: 5px; display: none;"></div>
        
        <form id="formRegistrazione" action="api/processa_registrazione.php" method="POST">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>

            <div class="form-group">
                <label for="cognome">Cognome:</label>
                <input type="text" id="cognome" name="cognome" required>
            </div>

            <div class="form-group">
                <label for="indirizzo">Indirizzo:</label>
                <input type="text" id="indirizzo" name="indirizzo" required>
            </div>

            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
                <small style="color: gray; display: block; margin-top: 5px;">Deve cominciare con una lettera.</small>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                <small style="color: gray; display: block; margin-top: 5px;">Da 8 a 16 caratteri. Almeno: 1 MAIUSCOLA, 1 minuscola, 1 numero, 1 carattere speciale.</small>
            </div>

            <div class="form-group">
                <label for="conferma_password">Conferma Password:</label>
                <input type="password" id="conferma_password" name="conferma_password" required>
            </div>

            <button type="submit">Registrati</button>
            <p style="margin-top: 15px; font-size: 0.9em;">Hai già un account? <a href="login.php">Accedi qui</a>.</p>
        </form>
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

    <script src="assets/js/validazione.js"></script> 
</body>
</html>