<?php
require('config.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $date = $_POST['date_creation'];
    
    if(empty($titre) || empty($auteur) || empty($date)) {
        header('Location: index.php?message=❌ Tous les champs sont obligatoires');
        exit();
    }
    
    try {
        $sql = "INSERT INTO exercice (titre, auteur, date_creation) VALUES (:titre, :auteur, :date)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre' => $titre,
            ':auteur' => $auteur,
            ':date' => $date
        ]);
        header('Location: index.php?message=Exo ajouté avec succès');
        exit();
    } catch(PDOException $e) {
        header('Location: index.php?message=❌ Erreur : ' . $e->getMessage());
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}
?>