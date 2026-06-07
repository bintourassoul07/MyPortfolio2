<?php 
require_once '../../fonction.php'; 
require_once '../include/auth.php'; 
$projets = obtenirTousLesProjets();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration</title>
</head>
<body>
    <h1>Gestion des Projets</h1>

    <a href="ajouter.php" style="display: inline-block; margin-bottom: 15px; padding: 10px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px;">
        + Ajouter un nouveau projet
    </a>

    <table border="1" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($projets as $p) : ?>
            <?php if (!empty($p['titre'])) : ?>
            <tr>
                <td><?= htmlspecialchars($p['titre']) ?></td>
                <td>
                    <a href="modifier.php?id=<?= $p['id'] ?>">Modifier</a> | 
                    <a href="supprimer.php?id=<?= $p['id'] ?>" onclick="return confirm('Confirmer ?')">Supprimer</a>
                </td>
            </tr>
            <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>