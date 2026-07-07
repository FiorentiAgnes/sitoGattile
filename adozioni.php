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
            <a href="volontariato.php">Volontariato</a>
            
            <?php if (isset($_SESSION['username'])): ?>
                <a href="mie_prenotazioni.php">Le Mie Prenotazioni</a>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                <a href="inserimento_gatti.php">Gestione Gatti</a>
                <a href="admin_prenotazioni.php">Prenotazioni Utenti</a>
            <?php endif; ?>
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
        <script type="module" src="frontend/dist/assets/index-CEtPQdl4.js"></script>
        <div id="root"></div>

        <section id="sezione-prenotazione">
            <h2>Prenota una visita conoscitiva</h2>
            <?php if (isset($_GET['successo'])): ?>
                <div style="color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 15px; margin-bottom: 20px; border-radius: 5px; font-weight: bold;">
                    Visita prenotata con successo! I nostri mici ti aspettano.
                </div>
            <?php endif; ?>
            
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
        // Ascoltiamo il nuovo evento 'gattiSelezionati' che riceve un array
        document.addEventListener('gattiSelezionati', function(e) {
            const gattiScelti = e.detail; // Array es: [{id: 1, nome: "Fuffi"}, {id: 2, nome: "Leo"}]
            
            const gattoIdInput = document.getElementById('gatto_id');
            const gattoNomeInput = document.getElementById('gatto_nome');
            
            if(gattoIdInput && gattoNomeInput) {
                // Creiamo una stringa di ID separata da virgole (es: "1,2") utile per il database
                gattoIdInput.value = gattiScelti.map(g => g.id).join(',');
                
                // Creiamo una stringa di Nomi separata da virgole (es: "Fuffi, Leo") utile per l'utente
                gattoNomeInput.value = gattiScelti.map(g => g.nome).join(', ');
                
                console.log("Gatti pronti per la prenotazione:", gattoNomeInput.value);
            }
        });
    </script>
    
</body>
</html>