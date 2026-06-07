<?php

// Protection et connexion
require_once '../include/auth.php';

// Connexion à la base de données
require_once '../../config/connexion.php';

//  Récupération des messages (du plus récent au plus ancien)
$stmt = $pdo->query("SELECT * FROM messages_contact ORDER BY date_envoi DESC");
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des messages</title>
    <link rel="stylesheet" href="../../css/style.css"> </head>
<body>
    <h1>Liste des messages</h1>
    
    <table border="1">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>


            <?php foreach ($messages as $msg): ?>
            <tr style="<?= $msg['lu'] == 0 ? 'background-color: #f0f8ff; font-weight: bold;' : '' ?>">
                <td><?= e($msg['nom']) ?></td>
                <td><?= e($msg['email']) ?></td>
                <td><?= substr(e($msg['message']), 0, 50) ?>...</td>
                <td><?= $msg['date_envoi'] ?></td>
                <td>
                    <a href="voir.php?id=<?= $msg['id'] ?>">Lire</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>