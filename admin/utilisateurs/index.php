<?php
require_once '../../fonction.php';
require_once '../include/auth.php';

// On récupère tous les admins pour les afficher
$stmt = $pdo->query("SELECT id, prenom, nom, email FROM administrateurs");
$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Liste des administrateurs</title></head>
<body>
    <h1>Gestion des administrateurs</h1>
    <a href="ajouter.php">Ajouter un nouvel administrateur</a>
    <table border="1">
        <tr>
            <th>Nom Complet</th><th>Email</th><th>Actions</th>
        </tr>
        <?php foreach ($utilisateurs as $u): ?>
        <tr>
            <td><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td>
                <a href="modifier.php?id=<?= $u['id'] ?>">Modifier MDP</a> | 
                <a href="supprimer.php?id=<?= $u['id'] ?>" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>