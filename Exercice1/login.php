<?php
session_start();

$erreur = isset($_GET['erreur']) ? $_GET['erreur'] : 0;

$message = '';

if($erreur == 1) {
    $message = "Veuillez saisir un login et un mot de passe";
} elseif($erreur == 2) {
    $message = "Erreur de login/mot de passe";
} elseif($erreur == 3) {
    $message = "Vous avez été déconnecté du service";
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Connexion</title>
    <style>
        body { font-family: Arial; max-width: 400px; margin: 50px auto; }
        .error { color: red; background: #ffeeee; padding: 10px; margin-bottom: 10px; }
        input { margin: 5px 0; padding: 8px; width: 100%; box-sizing: border-box; }
        button { padding: 10px; background: #4CAF50; color: white; border: none; cursor: pointer; width: 100%; }
    </style>
</head>
<body>
    <h2>Connexion</h2>
    
    <?php if($message): ?>
        <div class="error"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="validation.php">
        <label>Login :</label>
        <input type="text" name="login" />
        
        <label>Mot de passe :</label>
        <input type="password" name="password" />
        
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>