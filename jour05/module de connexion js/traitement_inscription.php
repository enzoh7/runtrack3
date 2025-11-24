<?php
header('Content-Type: application/json; charset=utf-8');

//Connexion BDD
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=utilisateurs;charset=utf8mb4",
        "root",
        "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Erreur de connexion DB"]);
    exit;
}

//Récupération des données
$prenom = $_POST['prenom'] ?? '';
$nom = $_POST['nom'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

//Chmaps remplis
if (empty($prenom) || empty($nom) || empty($email) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Tous les champs sont requis"]);
    exit;
}
//Validation email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Email invalide"]);
    exit;
}

//Vérification email unique
$stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
if($stmt->rowCount() > 0) {
    echo json_encode(["status" => "error", "message" => "Email deja utilisé"]);
    exit;
}
// Hachage du mot de passe
$hashPassword = password_hash($password, PASSWORD_DEFAULT);

//Insertion utilisateur
$stmt = $pdo->prepare("INSERT INTO utilisateurs (prenom, nom, email, password) Values (?, ?, ?, ?)");
try {
    $stmt ->execute([$prenom, $nom, $email, $hashPassword]);
    echo json_encode(["status" => "success", "message" => "Inscription réussie"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Erreur lors de l'inscription"]);
}
?>
