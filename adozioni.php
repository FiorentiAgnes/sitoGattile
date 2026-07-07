<?php
// Avviamo la sessione all'inizio del file per leggere i dati dell'utente
session_start();
$username = $_SESSION['username'] ?? 'non loggato';
$is_logged_in = isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adozioni - Gattile</title>
    <link rel="stylesheet" href="assets/css/style.css"> 
    <link rel="stylesheet" crossorigin href="/sitoGattile/frontend/dist/assets/index-C8QtqEuk.css">
    
    <style>
        /* Stile veloce per mettere lo username in alto a destra (puoi spostarlo nel tuo style.css) */
        .user-status {
            position: absolute;
            top: 10px;
            right: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <a href="index.php">Home</a>
            <a href="adozioni.php">Adottami</a>
        </nav>
        
        <!-- Requisito PDF: Indicazione username o "non loggato" in alto a destra -->
        <div class="user-status">
            Utente: <?php echo htmlspecialchars($username); ?>
            <?php if ($is_logged_in): ?>
                | <a href="logout.php">Logout</a>
            <?php else: ?>
                | <a href="login.php">Accedi</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <h1>Adotta un gatto</h1>
        <p>Seleziona un gatto dalle card sottostanti e prenota una visita.</p>
        
        <!-- Componente React -->
        <script type="module" src="frontend/dist/assets/index-C1oHTUwV.js"></script>
        <div id="root"></div>

        <section id="sezione-prenotazione">
            <h2>Prenota una visita conoscitiva</h2>
            
            <?php if ($is_logged_in): ?>
                <!-- Il form è visibile solo se l'utente è loggato -->
                <form id="formPrenotazione" method="post" action="api/processa_visita.php">
                    <label for="gatto_nome">Gatto selezionato:</label>
                    <input type="text" id="gatto_nome" name="gatto_nome" readonly required>
                    <input type="hidden" id="gatto_id" name="gatto_id" required>
                    
                    <label for="data_visita">Data e ora visita:</label>
                    <input type="datetime-local" id="data_visita" name="data_visita" required>
                    
                    <button type="submit">Prenota Visita</button>
                </form>
            <?php else: ?>
                <!-- Requisito PDF: Avviso se non autenticato -->
                <p><em>Per poter prenotare una visita conoscitiva, ti invitiamo a effettuare prima l'<a href="login.php">accesso o la registrazione</a>.</em></p>
            <?php endif; ?>
            
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Gattile - Politecnico di Torino</p>
    </footer>

    <script>
        // Logica CustomEvent (Perfetta!)
        document.addEventListener('gattoSelezionato', function(e) {
            const { gattoId, nome } = e.detail;
            
            const gattoIdInput = document.getElementById('gatto_id');
            const gattoNomeInput = document.getElementById('gatto_nome');
            
            // Verifichiamo che il form esista nel DOM (potrebbe non esserci se l'utente non è loggato)
            if(gattoIdInput && gattoNomeInput) {
                gattoIdInput.value = gattoId;
                gattoNomeInput.value = nome;
                console.log("Gatto selezionato ricevuto:", nome);
            }
        });
    </script>
    
</body>
</html>