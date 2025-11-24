<?php
$pdo = new PDO("mysql:host=localhost;dbname=utilisateurs;charset=utf8", "root", "");

$email = $_GET['email'];

$stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);

echo $stmt->rowCount() > 0 ? "taken" : "free";
