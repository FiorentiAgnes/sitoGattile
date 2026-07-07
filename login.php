<?php
session_start();

if (isset($_SESSION['username'])) { //utente già autenticato
    // Smistamento coerente con il resto del sito!
    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
        header("Location: inserimento_gatti.php");
    } else {
        header("Location: adozioni.php"); 
    }
    exit;
}

//cookie "ricordami" 
$saved_username = isset($_COOKIE['ricordami']) ? $_COOKIE['ricordami'] : '';
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login - Gattile</title>
</head>
<body>
    <h2>Accedi al portale</h2>
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'registrazione_ok'): ?>
        <div style="color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 15px; margin-bottom: 20px; border-radius: 5px;">
            Registrazione completata con successo! Ora puoi accedere.
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['errore'])): ?>
        <p style="color: red;">Credenziali non valide. Riprova.</p>
    <?php endif; ?>

    <form id="loginForm" method="POST" action="api/processa_login.php">
        <label for="username">Username:</label>
        <!-- Inseriamo il valore del cookie se presente-->
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($saved_username); ?>">
        <br><br>

        <label for="password">Password:</label>
        <!--password sempre vuota -->
        <input type="password" id="password" name="password">
        <br><br>

        <label>
            <input type="checkbox" id="ricordami" name="ricordami"> Ricordami in questo browser
        </label>
        <br><br>

        <button type="submit">Accedi</button>
        <p id="errorMsg" style="color: red;"></p>
    </form>

    <!--script Vanilla JS per la validazione -->
    <script src="js/login.js"></script>
</body>
</html>