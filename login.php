<?php
session_start();
//reindirizzamento in base al ruolo dell'utente se già loggato
if (isset($_SESSION['username'])) { 
    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
        header("Location: inserimento_gatti.php");
    } else {
        header("Location: adozioni.php"); 
    }
    exit;
}
//recupero username nel cookie se presente
$saved_username = isset($_COOKIE['ricordami']) ? $_COOKIE['ricordami'] : '';
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🐾</text></svg>">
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
            Utente: non loggato | <a href="registrazione.php">Registrati</a>
        </div>
    </header>

    <main>
        <h1>Accedi al tuo profilo</h1>
        <p>Bentornato! Inserisci le tue credenziali per gestire le tue visite programmate o per iscriverti ai turni di volontariato</p>
        
        <?php if (isset($_GET['errore'])): ?>
            <div style="color: #721c24; background-color: #f8d7da; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <strong>Errore:</strong> Credenziali non valide. Riprova.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'registrazione_ok'): ?>
            <div style="color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 15px; margin-bottom: 20px; border-radius: 5px;">
                Registrazione completata con successo! Ora puoi accedere.
            </div>
        <?php endif; ?>

        <form id="loginForm" method="POST" action="api/processa_login.php">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($saved_username); ?>">
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password">
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" id="ricordami" name="ricordami" style="width: auto;"> Ricordami in questo browser
                </label>
            </div>

            <button type="submit" id="btn_login">Accedi</button>
            <div id="errorMsg" style="color: red; margin-top: 10px; display: none;"></div>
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
    <!--file JS per validazione lato client del form di login-->
    <script src="assets/js/login.js"></script>
</body>
</html>