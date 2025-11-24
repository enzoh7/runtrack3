<?php
session_start();

try {
    $pdo = new PDO("mysql:host=localhost;dbname=utilisateurs;charset=utf8", "root", "");
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données";
    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT id, prenom, password FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();
if ($user && password_verify($password, $user['password'])) {
    $_SESSION['prenom'] = $user['prenom'];
    header("Location: accueil.php");
    exit;
} else {
    echo "Email ou mot de passe incorrect";
}