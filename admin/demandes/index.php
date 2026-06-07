<?php 
require_once '../../fonction.php'; 
require_once '../include/auth.php'; 

// Récupération de toutes les demandes
$demandes = recupererToutesLesDemandesProjet();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration - Demandes</title>
</head>
<body>
    <h1>Gestion des demandes de projets</h1>
    
    <table border="1" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Sujet</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($demandes as $d) : ?>
            <tr>
                <td><?= htmlspecialchars($d['nom']) ?></td>
                <td><?= htmlspecialchars($d['type_projet']) ?></td>
                <td><?= htmlspecialchars($d['date_demande']) ?></td>
                <td>
                    <a href="voir.php?id=<?= $d['id'] ?>">Voir le détail</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <a href="../projets/index.php">Retour aux projets</a>
</body>
</html>