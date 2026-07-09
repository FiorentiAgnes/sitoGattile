<?php
session_start();

$is_logged_in = isset($_SESSION['username']); 
$username = $is_logged_in ? $_SESSION['username'] : 'non loggato';
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volontariato - Gattile</title>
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
                | <a href="login.php">Accedi</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <h1>Dona il Tuo Tempo🐾</h1>
        <p>Il tuo tempo è il regalo più prezioso per i nostri amici a quattro zampe. Offrendo anche solo mezza giornata potrai aiutarci a nutrirli, spazzolarli, pulire gli spazi e, soprattutto, riempirli di coccole.</p>
        
        <?php if (isset($_GET['successo'])): ?>
            <div style="color: green; border: 1px solid green; padding: 10px; margin-bottom: 15px; max-width: 400px;">
                Turno prenotato con successo! Ti aspettiamo al gattile.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['errore']) && $_GET['errore'] == 'gia_prenotato'): ?>
            <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 15px; max-width: 400px;">
                Errore: Hai già prenotato un turno per questa fascia oraria.
            </div>
        <?php endif; ?>

        <section id="sezione-volontariato">
            <?php if ($is_logged_in): ?>
                <form id="formVolontariato" method="post" action="api/processa_turno.php">
                    <div class="form-group">
                        <label for="data_turno">Seleziona il giorno:</label>
                        <input type="date" id="data_turno" name="data_turno" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="orario">Fascia oraria disponibile:</label>
                        <select id="orario" name="orario" required disabled>
                            <option value="">-- Seleziona prima una data --</option>
                        </select>
                    </div>
                    
                    <button type="submit" id="btn-prenota" disabled style="padding: 10px 20px;">Prenota Turno</button>
                </form>
            <?php else: ?>
                <p><em>Per poter prenotare un turno di volontariato, ti invitiamo a effettuare prima l'<a href="login.php">accesso o la registrazione</a>.</em></p>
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

    <?php if ($is_logged_in): ?>
    <script>
        const inputData = document.getElementById('data_turno');
        // Impedisce di selezionare giorni passati
        inputData.min = new Date().toISOString().split("T")[0];

        inputData.addEventListener('change', function() {
            const dataSelezionata = this.value;
            const selectFascia = document.getElementById('orario');
            const btnPrenota = document.getElementById('btn-prenota');
            
            selectFascia.innerHTML = '<option value="">Verifica in corso...</option>';
            selectFascia.disabled = true;
            btnPrenota.disabled = true;

            fetch(`api/check_turni.php?data=${dataSelezionata}`)
                .then(response => response.json())
                .then(disponibilita => {
                    selectFascia.innerHTML = '<option value="">-- Scegli un turno --</option>';
                    selectFascia.disabled = false;
                    btnPrenota.disabled = false;

                    const fasce = [
                        { orario: '09:00:00', label: 'Mattina (09:00 - 13:00)' },
                        { orario: '14:00:00', label: 'Pomeriggio (14:00 - 18:00)' }
                    ];

                    fasce.forEach(fascia => {
                        const iscritti = disponibilita[fascia.orario] || 0;
                        const option = document.createElement('option');
                        option.value = fascia.orario;
                        
                        if (iscritti >= 2) {
                            option.textContent = `${fascia.label} - COMPLETO`;
                            option.disabled = true;
                        } else {
                            option.textContent = `${fascia.label} - (${2 - iscritti} posti liberi)`;
                        }
                        selectFascia.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Errore:', error);
                    selectFascia.innerHTML = '<option value="">Errore server</option>';
                });
        });
        document.getElementById('formVolontariato').addEventListener('submit', function(e) {
            e.preventDefault(); // Blocchiamo l'invio standard della pagina
            
            const btnPrenota = document.getElementById('btn-prenota');
            btnPrenota.disabled = true;
            btnPrenota.innerText = "Prenotazione...";

            const formData = new FormData(this);

            fetch('api/processa_turno.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    // INTERCETTATO ERRORE JSON! Lo mostriamo con un alert Vanilla JS
                    alert("⚠️ ERRORE PRENOTAZIONE:\n" + data.error);
                    btnPrenota.disabled = false;
                    btnPrenota.innerText = "Prenota Turno";
                } else if (data.success) {
                    // Tutto ok, ricarichiamo la pagina per mostrare il banner verde
                    window.location.href = "volontariato.php?successo=1";
                }
            })
            .catch(err => {
                alert("Errore di connessione al server.");
                btnPrenota.disabled = false;
                btnPrenota.innerText = "Prenota Turno";
            });
        });
    </script>
    <?php endif; ?>
</body>
</html>