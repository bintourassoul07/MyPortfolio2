<?php 
require_once '../../fonction.php'; 
require_once '../include/auth.php'; 

// Vérifier si l'ID est présent
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$demande = recupererDemandeProjetParId((int)$_GET['id']);

if (!$demande) {
    die("Demande introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail de la demande</title>
</head>
<body>
    <h1>Détail de la demande</h1>
    
    <div style="border: 1px solid #ccc; padding: 20px;">
        <p><strong>Nom :</strong> <?= htmlspecialchars($demande['nom']) ?></p>
        <p><strong>Email :</strong> <?= htmlspecialchars($demande['email']) ?></p>
        <p><strong>Type de projet :</strong> <?= htmlspecialchars($demande['type_projet']) ?></p>
        <p><strong>Message :</strong><br><?= nl2br(htmlspecialchars($demande['message'])) ?></p>
        <p><strong>Date :</strong> <?= htmlspecialchars($demande['date_demande']) ?></p>
    </div>
    
    <br>
    <a href="index.php">Retour à la liste des demandes</a>
</body>
</html>