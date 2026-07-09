<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['username']) || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header("Location: login.php");
    exit;
}
$username = $_SESSION['username'];

// Peschiamo tutti i gatti per popolare la tendina di modifica
$pdo = getDbConnection('lecture');
$lista_gatti = $pdo->query("SELECT * FROM gatti ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Area Admin - Gestione Gatti</title>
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
            Admin: <?php echo htmlspecialchars($username); ?> | <a href="logout.php">Logout</a>
        </div>
    </header>

    <main>
        <h1 id="titolo_form">Inserimento Nuovo Ospite</h1>
        
        <div style="background: #fff9f0; padding: 15px; border-radius: 8px; max-width: 600px; margin-bottom: 20px; border: 1px solid #ff9800;">
            <label for="selettore_modifica"><strong>Vuoi modificare un gatto esistente?</strong></label><br>
            <select id="selettore_modifica" style="width: 100%; padding: 8px; margin-top: 5px;">
                <option value="">-- NO, CREA UN NUOVO GATTO --</option>
                <?php foreach($lista_gatti as $g): ?>
                    <option value="<?php echo $g['id']; ?>"><?php echo htmlspecialchars($g['nome']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if (isset($_GET['successo'])): ?>
            <div style="color: green; border: 1px solid green; padding: 10px; max-width: 600px; margin-bottom: 15px;">Operazione completata con successo!</div>
        <?php endif; ?>
        
        <div id="error-message" style="color: red; display: none; margin-bottom: 15px; border: 1px solid red; padding: 10px; max-width: 600px;"></div>

        <form id="formGestione" action="api/processa_inserimento.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" id="gatto_id" name="gatto_id" value="">

            <div class="form-grid">
                <div class="form-group"><label>Nome:</label><input type="text" id="nome" name="nome" required></div>
                <div class="form-group"><label>Razza:</label><input type="text" id="razza" name="razza" required></div>
                
                <div class="form-group">
                    <label>Sesso:</label>
                    <select id="sesso" name="sesso" required>
                        <option value="M">Maschio</option><option value="F">Femmina</option>
                    </select>
                </div>
                <div class="form-group"><label>Età (mesi):</label><input type="number" id="eta" name="eta" required></div>
                
                <div class="form-group"><label>Colore Mantello:</label><input type="text" id="colore_mantello" name="colore_mantello" required></div>
                <div class="form-group">
                    <label>Lunghezza Pelo:</label>
                    <select id="lunghezza_pelo" name="lunghezza_pelo" required>
                        <option value="Corto">Corto</option><option value="Medio">Medio</option><option value="Lungo">Lungo</option>
                    </select>
                </div>
                
                <div class="form-group"><label>Colore Occhi:</label><input type="text" id="colore_occhi" name="colore_occhi" required></div>
                <div class="form-group"><label>Peso (Kg):</label><input type="number" step="0.1" id="peso" name="peso" required></div>
                
                <div class="form-group full-width"><label>Data Arrivo:</label><input type="date" id="data_arrivo" name="data_arrivo" required></div>
                
                <div class="form-group full-width">
                    <label>Descrizione / Storia:</label>
                    <textarea id="descrizione" name="descrizione" rows="4" required></textarea>
                </div>

                <div class="form-group full-width" style="background: #eef; padding: 10px; border-radius: 5px;">
                    <label>Carica/Aggiorna Foto (solo JPG/PNG):</label>
                    <input type="file" id="foto_gatto" name="foto_gatto" accept="image/jpeg, image/png">
                    <small>Se non carichi nulla, manterrà l'immagine precedente (o il placeholder).</small>
                </div>
            </div>
            
            <button type="submit" id="btn_submit" style="padding: 10px 20px; margin-top: 15px; font-weight: bold; background-color: #ff9800; color: white; border: none; border-radius: 5px; cursor: pointer;">Aggiungi Gatto</button>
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

    <script>
        // JS per l'autocompilazione del modulo
        const gattiData = <?php echo json_encode($lista_gatti); ?>;
        const form = document.getElementById('formGestione');
        const selectModifica = document.getElementById('selettore_modifica');

        selectModifica.addEventListener('change', function() {
            if (this.value === '') {
                form.reset();
                document.getElementById('gatto_id').value = '';
                document.getElementById('titolo_form').innerText = "Inserimento Nuovo Ospite";
                document.getElementById('btn_submit').innerText = "Aggiungi Gatto";
            } else {
                const gatto = gattiData.find(g => g.id == this.value);
                document.getElementById('gatto_id').value = gatto.id;
                document.getElementById('nome').value = gatto.nome;
                document.getElementById('razza').value = gatto.razza;
                document.getElementById('sesso').value = gatto.sesso;
                document.getElementById('eta').value = gatto.eta;
                document.getElementById('colore_mantello').value = gatto.colore_mantello;
                document.getElementById('lunghezza_pelo').value = gatto.lunghezza_pelo;
                document.getElementById('colore_occhi').value = gatto.colore_occhi;
                document.getElementById('peso').value = gatto.peso;
                document.getElementById('data_arrivo').value = gatto.data_arrivo;
                document.getElementById('descrizione').value = gatto.descrizione;
                
                document.getElementById('titolo_form').innerText = "Modifica Dati: " + gatto.nome;
                document.getElementById('btn_submit').innerText = "Salva Modifiche";
            }
        });
        form.addEventListener('submit', function(e) {
            const errorDiv = document.getElementById('error-message');
            errorDiv.style.display = 'none';
            errorDiv.innerHTML = '';
            let errori = [];

            const eta = document.getElementById('eta').value;
            const peso = document.getElementById('peso').value;

            if (eta < 0) errori.push("Errore: L'età non può essere un numero negativo.");
            if (peso <= 0) errori.push("Errore: Il peso deve essere maggiore di zero.");

            if (errori.length > 0) {
                e.preventDefault(); // Blocca l'invio
                errorDiv.innerHTML = errori.join('<br>');
                errorDiv.style.display = 'block';
            }
        });
        
    </script>
</body>
</html>