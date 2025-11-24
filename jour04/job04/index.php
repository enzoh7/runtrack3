<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Utilisateurs</title>
</head>
<body>

<button id="update">Mettre à jour</button>

<table id="table-users">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

<script>
document.getElementById("update").addEventListener("click", () => {
    fetch("users.php")//recupère les données JSON depuis le fichier users.php
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector("#table-users tbody");//sélectionne le corps du tableau
            tbody.innerHTML = "";//vide le contenu actuel du corps du tableau

            data.forEach(user => {
                tbody.innerHTML += `//ajoute une nouvelle ligne pour chaque utilisateur
                    <tr>
                        <td>${user.id}</td>
                        <td>${user.nom}</td>
                        <td>${user.prenom}</td>
                        <td>${user.email}</td>
                    </tr>`;
            });
        });
});
</script>

</body>
</html>
