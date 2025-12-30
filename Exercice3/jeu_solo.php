<?php
require('config.php');
require('Guerrier.php');

$message = '';

if(isset($_POST['creer'])) {
    $nom = trim($_POST['nom']);
    if(!empty($nom)) {
        try {
            $guerrier = new Guerrier($pdo);
            $guerrier->creer($nom);
            $message = "✅ Guerrier '$nom' créé avec succès !";
        } catch(PDOException $e) {
            $message = "❌ Ce nom existe déjà";
        }
    }
}

if(isset($_POST['combattre'])) {
    $attaquant = new Guerrier($pdo, $_POST['attaquant']);
    $defenseur = new Guerrier($pdo, $_POST['defenseur']);
    if($_POST['attaquant'] != $_POST['defenseur']) {
        $message = $attaquant->frapper($defenseur);
    } else {
        $message = "❌ Un guerrier ne peut pas s'attaquer lui-même !";
    }
}

$guerriers = Guerrier::getTous($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎮 Jeu Solo - Mini Combat</title>
    <link rel="stylesheet" href="static/styles/style.css">
</head>
<body>
    <div class="container">
        <h1>⚔️ MINI JEU DE COMBAT ⚔️</h1>
        
        <?php if($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <div class="section">
            <h2>➕ Créer un nouveau guerrier</h2>
            <form method="POST">
                <input type="text" name="nom" placeholder="Nom du guerrier" required />
                <button type="submit" name="creer" class="create-btn">Créer</button>
            </form>
        </div>
        
        <div class="section">
            <h2>👥 Guerriers en arène (<?php echo count($guerriers); ?>)</h2>
            <?php if(count($guerriers) > 0): ?>
                <div class="guerriers-container">
                    <?php foreach($guerriers as $g): ?>
                        <div class="guerrier" data-nom="<?php echo htmlspecialchars($g['nom']); ?>">
                            <h3>⚔️ <?php echo htmlspecialchars($g['nom']); ?></h3>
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
                    Aucun guerrier dans l'arène. Créez-en un pour commencer !
                </p>
            <?php endif; ?>
        </div>
        
        <?php if(count($guerriers) >= 2): ?>
        <div class="section">
            <h2>⚔️ LANCER UN COMBAT</h2>
            <form method="POST">
                <label style="width: 100%; text-align: center; font-weight: bold; color: #333;">
                    Choisir l'attaquant :
                </label>
                <select name="attaquant" required>
                    <option value="">-- Sélectionner un guerrier --</option>
                    <?php foreach($guerriers as $g): ?>
                        <option value="<?php echo htmlspecialchars($g['nom']); ?>">
                            <?php echo htmlspecialchars($g['nom']); ?> (Vie: <?php echo 100 - $g['degats']; ?>%)
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <label style="width: 100%; text-align: center; font-weight: bold; color: #333;">
                    Choisir la cible :
                </label>
                <select name="defenseur" required>
                    <option value="">-- Sélectionner une cible --</option>
                    <?php foreach($guerriers as $g): ?>
                        <option value="<?php echo htmlspecialchars($g['nom']); ?>">
                            <?php echo htmlspecialchars($g['nom']); ?> (Vie: <?php echo 100 - $g['degats']; ?>%)
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <button type="submit" name="combattre">⚔️ ATTAQUER !</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
    
    <script src="static/js/animation.js"></script>
</body>
</html>