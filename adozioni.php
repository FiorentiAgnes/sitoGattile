<?php
session_start();
$username = $_SESSION['username'] ?? 'non loggato';
$is_logged_in = isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adozioni</title>
    <link rel="stylesheet" href="assets/css/style.css"> 
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🐾</text></svg>">
    <link rel="stylesheet" crossorigin href="/sitoGattile/frontend/dist/assets/index-C8QtqEuk.css">
    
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
                | <a href="login.php">Accedi</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <h1>Adotta un gatto🐾</h1>
        <p>Esplora i profili dei nostri piccoli ospiti. Scorri le loro storie, seleziona chi ti fa battere il cuore e prenota un incontro dal vivo presso la nostra struttura.</p>
        
        <!--Componente React-->
        <script type="module" src="frontend/dist/assets/index-CEtPQdl4.js"></script>
        <div id="root"></div>

        <section id="sezione-prenotazione">
            <br>
            <h2>Prenota una visita conoscitiva</h2>
            <?php if (isset($_GET['successo'])): ?>
                <div style="color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 15px; margin-bottom: 20px; border-radius: 5px; font-weight: bold;">
                    Visita prenotata con successo! I nostri mici ti aspettano.
                </div>
            <?php endif; ?>
            
            <?php if ($is_logged_in): ?>
                <!--form visibile solo se l'utente è loggato -->
                <form id="formPrenotazione" method="post" action="api/processa_visita.php">
                    <label for="gatto_nome">Gatto selezionato:</label>
                    <input type="text" id="gatto_nome" name="gatto_nome" readonly required>
                    <input type="hidden" id="gatto_id" name="gatto_id" required>
                    
                    <label for="data_visita">Data e ora visita:</label>
                    <input type="datetime-local" id="data_visita" name="data_visita" required>
                    
                    <button type="submit" id="btn_prenota">Prenota Visita</button>
                </form>
            <?php else: ?>
                <!--messaggio visibile solo se l'utente non è loggato -->
                <p><em>Per poter prenotare una visita conoscitiva, ti invitiamo a effettuare prima l'<a href="login.php">accesso o la registrazione</a>.</em></p>
            <?php endif; ?>
            
        </section>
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

    <script>
        //ricezione dei dati dei gatti selezionati dal componente React
        document.addEventListener('gattiSelezionati', function(e) {
            const gattiScelti = e.detail; 
            const gattoIdInput = document.getElementById('gatto_id');
            const gattoNomeInput = document.getElementById('gatto_nome');
            
            if(gattoIdInput && gattoNomeInput) {
                gattoIdInput.value = gattiScelti.map(g => g.id).join(',');
                gattoNomeInput.value = gattiScelti.map(g => g.nome).join(', ');
            }
        });

        //controllo lato client per la prenotazione della visita
        const formPrenotazione = document.getElementById('formPrenotazione');
        const inputDataVisita = document.getElementById('data_visita');

        if (formPrenotazione && inputDataVisita) {
            
            //data minima selezionabile
            const oraAttuale = new Date();
            //formato corretto per il campo datetime-local, considerando il fuso orario locale
            oraAttuale.setMinutes(oraAttuale.getMinutes() - oraAttuale.getTimezoneOffset());
            inputDataVisita.min = oraAttuale.toISOString().slice(0, 16);

            //validazione lato client per la prenotazione della visita
            formPrenotazione.addEventListener('submit', function(e) {
                const dataSelezionata = new Date(inputDataVisita.value);
                const ora = dataSelezionata.getHours();
                const gattoId = document.getElementById('gatto_id').value;
                let errori = [];

                //selezione di almeno un gatto
                if (gattoId === "") {
                    errori.push("Devi selezionare almeno un gatto cliccando sulla sua card.");
                }

                //orario ammesso
                if (ora < 9 || ora >= 18) {
                    errori.push("Le visite sono consentite solo durante l'orario di apertura (dalle 09:00 alle 18:00).");
                }

                //data futura
                if (dataSelezionata < new Date()) {
                    errori.push("Non puoi prenotare una visita nel passato.");
                }

                //errori
                if (errori.length > 0) {
                    e.preventDefault();
                    alert("ATTENZIONE:\n\n" + errori.join("\n"));
                }
            });
        }
    </script>
    
</body>
</html>