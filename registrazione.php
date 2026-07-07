<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrazione - Gattile</title>
    
</head>
<body>
    <main style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h1>Registrazione Nuovo Utente</h1>
        <!--errori-->
        <div id="error-message" style="color: red; background: #ffe6e6; padding: 10px; margin-bottom: 15px; display: none; border: 1px solid red; border-radius: 5px;"></div>
        
        <form id="formRegistrazione" action="api/processa_registrazione.php" method="POST">
            <div style="margin-bottom: 10px;">
                <label for="nome">Nome:</label><br>
                <input type="text" id="nome" name="nome" required style="width: 100%;">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="cognome">Cognome:</label><br>
                <input type="text" id="cognome" name="cognome" required style="width: 100%;">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="indirizzo">Indirizzo:</label><br>
                <input type="text" id="indirizzo" name="indirizzo" required style="width: 100%;">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="username">Username:</label><br>
                <input type="text" id="username" name="username" required style="width: 100%;">
                <small style="color: gray;">Deve cominciare con una lettera.</small>
            </div>

            <div style="margin-bottom: 10px;">
                <label for="password">Password:</label><br>
                <input type="password" id="password" name="password" required style="width: 100%;">
                <small style="color: gray;">Da 8 a 16 caratteri, almeno: 1 maiuscola, 1 minuscola, 1 numero, 1 carattere speciale.</small>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="conferma_password">Conferma Password:</label><br>
                <input type="password" id="conferma_password" name="conferma_password" required style="width: 100%;">
            </div>

            <button type="submit" style="padding: 10px 20px; cursor: pointer;">Registrati</button>
        </form>
    </main>

    <script src="assets/js/validazione.js"></script> <!--script vanilla JS-->
</body>
</html>