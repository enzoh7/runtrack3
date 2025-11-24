<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>
<body>
    <h1>Inscription</h1>
    <form id="formInscription" method="POST" action="traitement_inscription.php">
        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" required>
        <br>
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" required>
        <br>
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>
        <br>
        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>
        <br>
        <label for="confirm">Confirmer le mot de passe :</label>
        <input type="password" id="confirm" name="confirm" required>
        <br>
        <button type="submit">S'inscrire</button>
    </form>
    <script>
        document.getElementById('formInscription').addEventListener("submit", function(event) {
            event.preventDefault();//empeche refresh

            const prenom=document.getElementById('prenom').value;
            const nom=document.getElementById('nom').value;
            const email=document.getElementById('email').value;
            const password=document.getElementById('password').value;
            const confirm=document.getElementById('confirm').value;
            const maj = /[A-Z]/;
            const chiffre = /[0-9]/;

            if (prenom === "" || nom === "" || email === "" || password === "" || confirm === "") {
                alert("Veuillez remplir tous les champs.");
                return;
            }

            if(prenom.length < 2 || nom.length < 2){
                alert("Le prénom et le nom doivent contenir au moins 2 caractères.");
                return;
            }
            if(email.indexOf('@') === -1){
                alert("Veuillez entrer une adresse email valide.");
                return;
            }
            if(password.length < 6 || !maj.test(password) || !chiffre.test(password)) {
                alert("Le mot de passe doit contenir au moins 6 caractères, une majuscule et un chiffre.");
                return;
            }
            if(password !== confirm){
                alert("Les mots de passe ne correspondent pas.");
                return;
            }
            
            fetch("verif_email.php?email=" + encodeURIComponent(email))
            .then(response => response.text())//recupere reponse
            .then(rep => {
                if(rep === "taken"){
                    document.getElementById("email").textContent = "Email déjà utilisé";
                } else {
                    fetch("traitement_inscription.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded",
                        },
                        body: new URLSearchParams({
                            prenom: prenom,
                            nom: nom,
                            email: email,
                            password: password
                        })
                    })
                    .then(() => {
                        window.location.href = "connexion.php";
                    });
                }
            });
        });
        
    </script>
</body>
</html>