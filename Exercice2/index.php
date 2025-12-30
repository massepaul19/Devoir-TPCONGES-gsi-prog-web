<?php

require_once 'config.php';

//je récupère les exercices dans la base de données

$sql = "SELECT * FROM exercice ORDER BY `date_creation` DESC";
$stmt = $pdo->query($sql);
$exercices = $stmt->fetchAll(PDO::FETCH_ASSOC);

//Ici me permet de gérer les messages d'erreur ou de succès
$message = '';
if (isset($_GET['message'])) {
    $message = $_GET['message'];
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Exercices</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body>
<div class="container">
    <h1>Gestion des Exercices</h1>
    
    <!--Affichage des messages de succès et d'erreur-->
    <?php if($message): ?>
            <div class="<?php echo strpos($message, 'succès') !== false ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
    <?php endif; ?>

    <!--Formulaire d'ajout d'un exercice-->
    <h2>Ajouter un nouvel exercice</h2>
    <form method="POST" action="ajouter.php">
        <label>Titre :</label>
        <input type="text" name="titre" required>
        
        <label>Auteur :</label>
        <input type="text" name="auteur" required>
        
        <label>Date de création :</label>
        <input type="date" name="date_creation" required>
        
        <button type="submit">Ajouter</button>
    </form>

    <!-- Tableau pour afficher les exercices -->
    <h2>Liste des exercices</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Date de création</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($exercices) > 0): ?>
                <?php foreach($exercices as $exercice): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($exercice['id']); ?></td>
                        <td><?php echo htmlspecialchars($exercice['titre']); ?></td>
                        <td><?php echo htmlspecialchars($exercice['auteur']); ?></td>
                        <td><?php echo htmlspecialchars($exercice['date_creation']); ?></td>
                        <td>
                            <a href="modifier.php?id=<?php echo $exercice['id']; ?>">Modifier</a>
                            <a href="supprimer.php?id=<?php echo $exercice['id']; ?>" 
                            onclick="return confirm('Vous voulez vraiment supprimer cet exercice');">
                                Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Aucun exercice trouvé</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>