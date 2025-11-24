<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
</head> 
<body>
    <?php if(isset($_SESSION['prenom'])): ?> 
    <h1>Bonjour, <?php echo $_SESSION['prenom']; ?>!</h1>
    <a href="deconnexion.php">Se déconnecter</a>
    <?php else: ?>
       <a href="inscription.php">Inscription</a>
       <br>
       <a href="connexion.php">Connexion</a>
    <?php endif; ?>
</body>
</html>