document.getElementById('formRegistrazione').addEventListener('submit', function(e) {
    const errorDiv = document.getElementById('error-message');
    errorDiv.style.display = 'none';
    errorDiv.innerHTML = '';
    let errori = [];

    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    const confermaPassword = document.getElementById('conferma_password').value;

    //Validazione Username: inizio con carattere alfabetico
    const usernameRegex = /^[a-zA-Z]/;
    if (!usernameRegex.test(username)) {
        errori.push("Errore: Lo username deve cominciare con una lettera.");
    }

    //Validazione Password: 8-16 caratteri, 1 maiuscola, 1 minuscola, 1 numero, 1 speciale
    //requisiti minimi:
    //(?=.*[a-z]) 1 minuscola
    //(?=.*[A-Z]) 1 maiuscola
    //(?=.*\d) 1 numero
    //(?=.*[\W_]) 1 carattere speciale
    //.{8,16} lunghezza tra 8 e 16
    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,16}$/;
    if (!passwordRegex.test(password)) {
        errori.push("Errore: La password non rispetta i requisiti di sicurezza richiesti.");
    }

    //Verifica corrispondenza password
    if (password !== confermaPassword) {
        errori.push("Errore: Le password inserite non coincidono.");
    }

    //Errori
    if (errori.length > 0) {
        e.preventDefault(); 
        errorDiv.innerHTML = errori.join('<br>');
        errorDiv.style.display = 'block';
    }
});