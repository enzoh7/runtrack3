<?php
header("Content-Type: application/json; charset=UTF-8");

$pdo = new PDO("mysql:host=localhost;dbname=utilisateurs;charset=utf8", "root", "");
$sql = $pdo->query("SELECT * FROM utilisateurs");//Sélectionne toutes les colonnes de la table utilisateurs
echo json_encode($sql->fetchAll(PDO::FETCH_ASSOC));//fetchAll pour récupérer toutes les lignes de la table utilisateurs et les encoder en JSON
