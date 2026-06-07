<?php
require_once '../fonction.php';


// Protection : Seuls les admins connectés peuvent voir cette page
verifierAuthentification();

// Récupération des données statistiques via les fonctions de fonctions.php
$nbProjets = compterElements('projets');
$nbMessagesNonLus = compterElements('messages_contact', 'lu = 0');
$nbDemandesNonLues = compterElements('demandes_projet', 'lu = 0');

// Récupération des listes
$visites = getDernieresVisites();
$demandes = getDernieresDemandes();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
<h1>Bienvenue, <?= htmlspecialchars($_SESSION['admin_prenom']) ?> !</h1>
    <nav>
        <a href="projets/index.php">Gérer les projets</a> | 
        <a href="messages/index.php">Messages</a> | 
        <a href="deconnexion.php" style="color: red;">Déconnexion</a>
    </nav>
</header>

<main style="padding: 20px;">
    <h2>Tableau de bord</h2>

    <div style="display: flex; gap: 20px; margin-bottom: 30px;">
        <div style="border: 1px solid #ddd; padding: 20px; flex: 1; text-align: center;">
            <h3>Total Projets</h3>
            <p style="font-size: 24px; font-weight: bold;"><?= $nbProjets ?></p>
        </div>
        <div style="border: 1px solid #ddd; padding: 20px; flex: 1; text-align: center;">
            <h3>Messages non lus</h3>
            <p style="font-size: 24px; font-weight: bold;"><?= $nbMessagesNonLus ?></p>
        </div>
        <div style="border: 1px solid #ddd; padding: 20px; flex: 1; text-align: center;">
            <h3>Demandes non lues</h3>
            <p style="font-size: 24px; font-weight: bold;"><?= $nbDemandesNonLues ?></p>
        </div>
    </div>

    <div style="display: flex; gap: 40px;">
        <section style="flex: 1;">
            <h3>5 dernières visites</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr style="background: #f4f4f4;">
                    <th style="padding: 8px; text-align: left;">IP</th>
                    <th style="padding: 8px; text-align: left;">Page</th>
                </tr>
                <?php foreach ($visites as $v): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 8px;"><?= htmlspecialchars($v['adresse_ip']) ?></td>
                        <td style="padding: 8px;"><?= htmlspecialchars($v['page']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>

        <section style="flex: 1;">
            <h3>5 dernières demandes</h3>
            <ul style="padding-left: 20px;">
                <?php foreach ($demandes as $d): ?>
                    <li style="margin-bottom: 10px;">
                        <strong><?= htmlspecialchars($d['nom']) ?></strong> : 
                        <?= htmlspecialchars($d['sujet']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>
</main>

</body>
</html>