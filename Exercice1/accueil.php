<?php
session_start();

// Vérifier si l'utilisateur est connecté
if(!isset($_SESSION['CONNECT']) || $_SESSION['CONNECT'] != 'OK') {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Accueil</title>
    <style>
        body { font-family: Arial; max-width: 600px; margin: 50px auto; }
        a { background: #f44336; color: white; padding: 10px 20px; text-decoration: none; }
    </style>
</head>
<body>
    <h2>Page d'accueil</h2>
    <p>Hello <?php echo $_SESSION['login']; ?></p>
    
    <a href="validation.php?afaire=deconnexion">Déconnexion</a>
</body>
</html>