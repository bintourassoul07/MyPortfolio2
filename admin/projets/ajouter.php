<?php 
// 1. Vérification de l'authentification et chargement
require_once '../include/auth.php'; 
require_once '../../fonction.php'; 

// 2. Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données
    $titre = $_POST['titre'] ?? '';
    $description = $_POST['description'] ?? '';
    $lien = $_POST['lien'] ?? '';
    $image = $_POST['image'] ?? '';
    $technologies = $_POST['technologies'] ?? '';

    // Vérification que le titre est bien présent
    if (!empty(trim($titre))) {
        ajouterProjet($titre, $description, $lien, $image, $technologies);
        
        // Redirection vers la liste des projets
        header('Location: index.php?success=1');
        exit();
    } else {
        $erreur = "Le titre est obligatoire pour ajouter un projet.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un projet</title>
</head>
<body>
    <h2>Ajouter un nouveau projet</h2>

    <?php if (isset($erreur)): ?>
        <p style="color: red;"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="titre" placeholder="Titre du projet" required><br>
        <textarea name="description" placeholder="Description"></textarea><br>
        <input type="text" name="lien" placeholder="Lien GitHub"><br>
        <input type="text" name="image" placeholder="Nom du fichier image (ex: projet1.jpg)"><br>
        <input type="text" name="technologies" placeholder="Techs (ex: PHP, CSS)"><br>
        <button type="submit">Ajouter le projet</button>
    </form>
    
    <br>
    <a href="index.php">Retour à la liste</a>
</body>
</html>