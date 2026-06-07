<?php
require_once '../../fonction.php';
require_once '../include/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mdp_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO administrateurs (prenom, nom, email, mot_de_passe) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['prenom'], $_POST['nom'], $_POST['email'], $mdp_hash]);
    header('Location: index.php');
}
?>
<form method="POST">
    <input type="text" name="prenom" placeholder="Prénom" required>
    <input type="text" name="nom" placeholder="Nom" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe initial" required>
    <button type="submit">Créer le compte</button>
</form>