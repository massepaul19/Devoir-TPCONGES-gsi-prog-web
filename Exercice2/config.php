<?php

//Ici je mets les infos de connexion à ma bd

$host = 'localhost';
$dbname = 'TP6';
$user = 'MASSEPAUL';
$password = 'massepaul17';

try {
    //je créé la connexion PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);

    //je configure la gestion des erreurs
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    //si la connexion échoue, j'affiche le message d'erreur
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>