<?php
session_start();
require('config.php');

// Gestion de la déconnexion
if(isset($_GET['afaire']) && $_GET['afaire'] == 'deconnexion') {
    session_destroy();
    header('Location: login.php?erreur=3');
    exit();
}

// Récupérer les données du formulaire
$login = isset($_POST['login']) ? trim($_POST['login']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Vérification des champs vides
if(empty($login) || empty($password)) {
    header('Location: login.php?erreur=1');
    exit();
}

// Vérification des identifiants
if($login != USERLOGIN || $password != USERPASS) {
    header('Location: login.php?erreur=2');
    exit();
}

// Connexion réussie
$_SESSION['CONNECT'] = 'OK';
$_SESSION['login'] = $login;
$_SESSION['password'] = $password;

header('Location: accueil.php');
exit();
?>