<?php
require 'config.php';

// Récupérer l'ID de l'exercice à modifier
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id == 0) {
    header('Location: index.php?message=' . urlencode('ID invalide'));
    exit();
}

// Si le formulaire est soumis (modification)
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $date_creation = $_POST['date_creation'] ?? '';
    
    if(empty($titre) || empty($auteur) || empty($date_creation)) {
        $message_erreur = 'Tous les champs sont obligatoires';
    } else {
        try {
            // Mettre à jour l'exercice dans la base de données
            $sql = "UPDATE exercice SET titre = ?, auteur = ?, date_creation = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$titre, $auteur, $date_creation, $id]);
            
            header('Location: index.php?message=' . urlencode('Exercice modifié avec succès !'));
            exit();
            
        } catch(PDOException $e) {
            $message_erreur = 'Erreur lors de la modification : ' . $e->getMessage();
        }
    }
}

// Récupérer les données actuelles de l'exercice
try {
    $sql = "SELECT * FROM exercice WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $exercice = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$exercice) {
        header('Location: index.php?message=' . urlencode('Exercice non trouvé'));
        exit();
    }
    
} catch(PDOException $e) {
    header('Location: index.php?message=' . urlencode('Erreur : ' . $e->getMessage()));
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un exercice</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body>
    <div class="container">
        <h1>Modifier l'exercice</h1>
        
        <?php if(isset($message_erreur)): ?>
            <div class="message error"><?php echo htmlspecialchars($message_erreur); ?></div>
        <?php endif; ?>
        
        <div class="section">
            <form method="POST">
                <table>
                    <tr>
                        <td><label>Titre de l'exercice :</label></td>
                        <td>
                            <input type="text" name="titre" value="<?php echo htmlspecialchars($exercice['titre']); ?>" required>
                        </td>
                    </tr>
                    <tr>
                        <td><label>Auteur de l'exercice :</label></td>
                        <td>
                            <input type="text" name="auteur" value="<?php echo htmlspecialchars($exercice['auteur']); ?>" required>
                        </td>
                    </tr>
                    <tr>
                        <td><label>Date création :</label></td>
                        <td>
                            <input type="date" name="date_creation" value="<?php echo htmlspecialchars($exercice['date_creation']); ?>" required>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <button type="submit">Enregistrer</button>
                            <a href="index.php" class="btn-annuler">Annuler</a>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>
</body>
</html>
