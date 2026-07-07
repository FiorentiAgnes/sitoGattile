document.getElementById('loginForm').addEventListener('submit', function(event) {
    const user = document.getElementById('username').value.trim();
    const pass = document.getElementById('password').value;
    const errorMsg = document.getElementById('errorMsg');

    //Validazione base: se i campi di username e password sono vuoti
    if (user === '' || pass === '') {
        event.preventDefault(); // Ferma la sottomissione del form
        errorMsg.textContent = "Errore: inserire sia l'username che la password.";
    } else {
        errorMsg.textContent = "";
    }
});