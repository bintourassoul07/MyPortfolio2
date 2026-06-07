<?php
require_once '../../fonction.php';
require_once '../include/auth.php';

$id = (int)$_GET['id'];
$admin = $pdo->prepare("SELECT * FROM administrateurs WHERE id = ?");
$admin->execute([$id]);
$donnees = $admin->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nouveau_mdp = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("UPDATE administrateurs SET mot_de_passe = ? WHERE id = ?");
    $stmt->execute([$nouveau_mdp, $id]);
    
    header('Location: index.php?success=1');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<body>
    <h1>Modifier le mot de passe de <?= htmlspecialchars($donnees['prenom']) ?></h1>
    <form method="POST">
        <input type="password" name="password" placeholder="Nouveau mot de passe" required>
        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>