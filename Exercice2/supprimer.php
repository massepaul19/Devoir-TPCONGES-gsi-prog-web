<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id == 0) {
    header('Location: index.php?message=' . urlencode('ID invalide'));
    exit();
}

try {
    $sql = "DELETE FROM exercice WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    
    if($stmt->rowCount() > 0) {
        header('Location: index.php?message=' . urlencode('Exercice supprimé avec succès !'));
    } else {
        header('Location: index.php?message=' . urlencode('Exercice non trouvé'));
    }
} catch(PDOException $e) {
    header('Location: index.php?message=' . urlencode('Erreur : ' . $e->getMessage()));
}

exit();
?>