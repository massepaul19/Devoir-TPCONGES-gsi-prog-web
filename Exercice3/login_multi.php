<?php
session_start();
require('config.php');

if(isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    $sql = "SELECT * FROM utilisateur WHERE username = :user AND password = :pass";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user' => $username, ':pass' => $password]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: jeu_multi.php');
        exit();
    } else {
        $error = "Identifiants incorrects";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Multijoueur</title>
    <link rel="stylesheet" href="static/styles/style.css">
</head>
<body>
    <div class="login-box">
        <h2>🎮 Connexion Multijoueur</h2>
        
        <?php if(isset($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" name="username" placeholder="Nom d'utilisateur" required />
            <input type="password" name="password" placeholder="Mot de passe" required />
            <button type="submit" name="login">Se connecter</button>
        </form>
        
        <div class="info">
            <p>Comptes de test :</p>
            <p>• test / test123</p>
            <p>• paul / paul123</p>
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" style="color: #667eea; text-decoration: none; font-weight: bold;">
                ← Retour à l'accueil
            </a>
        </div>
    </div>
    
    <script>
        // Animation au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const loginBox = document.querySelector('.login-box');
            loginBox.style.opacity = '0';
            loginBox.style.transform = 'scale(0.8)';
            
            setTimeout(() => {
                loginBox.style.transition = 'all 0.5s ease-out';
                loginBox.style.opacity = '1';
                loginBox.style.transform = 'scale(1)';
            }, 100);
        });
    </script>
</body>
</html>