<?php
session_start();
require('config.php');
require('GuerrierMulti.php');

if(!isset($_SESSION['user_id'])) {
    header('Location: login_multi.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$message = '';

if(isset($_POST['creer'])) {
    $nom = trim($_POST['nom']);
    if(!empty($nom)) {
        try {
            $guerrier = new GuerrierMulti($pdo);
            $guerrier->creer($nom, $user_id);
            $message = "✅ Ton guerrier '$nom' est créé avec succès !";
        } catch(PDOException $e) {
            $message = "❌ Ce nom existe déjà";
        }
    }
}

if(isset($_POST['combattre'])) {
    $attaquant = new GuerrierMulti($pdo, $_POST['attaquant']);
    $defenseur = new GuerrierMulti($pdo, $_POST['defenseur']);
    
    if($attaquant->getProprietaire() != $user_id) {
        $message = "❌ Ce n'est pas ton guerrier !";
    } elseif($_POST['attaquant'] == $_POST['defenseur']) {
        $message = "❌ Tu ne peux pas t'attaquer toi-même !";
    } else {
        $message = $attaquant->frapper($defenseur);
    }
}

if(isset($_GET['logout'])) {
    session_destroy();
    header('Location: login_multi.php');
    exit();
}

$tous_guerriers = GuerrierMulti::getTous($pdo);
$mes_guerriers = GuerrierMulti::getMesGuerriers($pdo, $user_id);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎮 Jeu Multijoueur - Mini Combat</title>
    <link rel="stylesheet" href="static/styles/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>🎮 Joueur : <span style="color: #667eea;"><?php echo htmlspecialchars($username); ?></span></h2>
            <div>
                <a href="index.php" class="btn" style="background: linear-gradient(135deg, #667eea, #764ba2); margin-right: 10px;">🏠 Accueil</a>
                <a href="?logout" class="btn logout-btn">🚪 Déconnexion</a>
            </div>
        </div>
        
        <h1>⚔️ MODE MULTIJOUEUR ⚔️</h1>
        
        <?php if($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <div class="section">
            <h2>➕ Créer ton guerrier</h2>
            <form method="POST">
                <input type="text" name="nom" placeholder="Nom de ton guerrier" required />
                <button type="submit" name="creer" class="create-btn">Créer mon guerrier</button>
            </form>
        </div>
        
        <div class="section">
            <h2>👥 Tous les guerriers dans l'arène (<?php echo count($tous_guerriers); ?>)</h2>
            <?php if(count($tous_guerriers) > 0): ?>
                <div class="guerriers-container">
                    <?php foreach($tous_guerriers as $g): ?>
                        <div class="guerrier <?php echo $g['proprietaire_id'] == $user_id ? 'mon-guerrier' : ''; ?>" 
                             data-nom="<?php echo htmlspecialchars($g['nom']); ?>">
                            <h3>
                                <?php echo $g['proprietaire_id'] == $user_id ? '👑' : '⚔️'; ?> 
                                <?php echo htmlspecialchars($g['nom']); ?>
                            </h3>
                            <p style="font-size:0.9em; color:#666;">
                                Joueur: <strong><?php echo htmlspecialchars($g['username']); ?></strong>
                            </p>
                            <p>Dégâts : <strong><?php echo $g['degats']; ?></strong> / 100</p>
                            <div class="barre-vie">
                                <div class="vie" style="width: <?php echo 100 - $g['degats']; ?>%;">
                                    <?php echo 100 - $g['degats']; ?>%
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: #666; font-size: 1.2em;">
                    Aucun guerrier dans l'arène. Sois le premier à en créer un !
                </p>
            <?php endif; ?>
        </div>
        
        <?php if(count($mes_guerriers) >= 1 && count($tous_guerriers) >= 2): ?>
        <div class="section">
            <h2>⚔️ LANCER UN COMBAT</h2>
            <form method="POST">
                <label style="width: 100%; text-align: center; font-weight: bold; color: #333;">
                    Ton guerrier :
                </label>
                <select name="attaquant" required>
                    <option value="">-- Choisir ton guerrier --</option>
                    <?php foreach($mes_guerriers as $g): ?>
                        <option value="<?php echo htmlspecialchars($g['nom']); ?>">
                            <?php echo htmlspecialchars($g['nom']); ?> (Vie: <?php echo 100 - $g['degats']; ?>%)
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <label style="width: 100%; text-align: center; font-weight: bold; color: #333;">
                    Cible à attaquer :
                </label>
                <select name="defenseur" required>
                    <option value="">-- Choisir une cible --</option>
                    <?php foreach($tous_guerriers as $g): ?>
                        <option value="<?php echo htmlspecialchars($g['nom']); ?>">
                            <?php echo htmlspecialchars($g['nom']); ?> - 
                            <?php echo htmlspecialchars($g['username']); ?> 
                            (Vie: <?php echo 100 - $g['degats']; ?>%)
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <button type="submit" name="combattre">⚔️ ATTAQUER !</button>
            </form>
        </div>
        <?php elseif(count($mes_guerriers) == 0): ?>
        <div class="section" style="text-align: center;">
            <h2>⚠️ Crée d'abord ton guerrier</h2>
            <p style="color: #666; font-size: 1.1em;">
                Tu dois créer au moins un guerrier pour combattre !
            </p>
        </div>
        <?php endif; ?>
    </div>
    
    <script src="static/js/animation.js"></script>
</body>
</html>