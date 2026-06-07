<?php
// Protection et connexion
require_once '../include/auth.php';
//Connexion à la base de données
require_once '../../config/connexion.php';

// 2. Vérification que l'ID est bien présent dans l'URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];

// 3. Mise à jour du statut : marquer comme lu
$update = $pdo->prepare("UPDATE messages_contact SET lu = 1 WHERE id = ?");
$update->execute([$id]);

// 4. Récupération du contenu du message
$stmt = $pdo->prepare("SELECT * FROM messages_contact WHERE id = ?");
$stmt->execute([$id]);
$message = $stmt->fetch();

if (!$message) {
    die("Message introuvable.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Lecture du message</title>
</head>
<body>
    <h1>Message de : <?= e($message['nom']) ?></h1>
    <p><strong>Email :</strong> <?= e($message['email']) ?></p>
    <p><strong>Date :</strong> <?= $message['date_envoi'] ?></p>
    <hr>
    <p><?= nl2br(e($message['message'])) ?></p>
    <hr>
    <a href="index.php">Retour à la liste</a>
</body>
</html>