<?php
session_start();

if (isset($_SESSION['username'])) { 
    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
        header("Location: inserimento_gatti.php");
    } else {
        header("Location: adozioni.php"); 
    }
    exit;
}

$saved_username = isset($_COOKIE['ricordami']) ? $_COOKIE['ricordami'] : '';
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gattile</title>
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
        <h1>Accedi al portale</h1>
        <p>Inserisci le tue credenziali per prenotare visite o turni di volontariato.</p>
        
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

            <button type="submit">Accedi</button>
            <div id="errorMsg" style="color: red; margin-top: 10px; display: none;"></div>
        </form>
    </main>

    <footer>
        <p>&copy; 2026 Gattile - Politecnico di Torino</p>
    </footer>

    <script src="assets/js/login.js"></script>
</body>
</html>