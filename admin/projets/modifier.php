<?php 
require_once '../../fonction.php'; 
require_once '../include/auth.php'; 
if (!isset($_GET['id'])) { header('Location: index.php'); exit(); }
$id = (int)$_GET['id'];
$projet = obtenirProjetParId($id);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    modifierProjet($id, $_POST['titre'], $_POST['description'], $_POST['lien'], $_POST['image'], $_POST['technologies']);
    header('Location: index.php'); exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier</title></head>
<body>
    <form method="POST">
        <input type="text" name="titre" value="<?= htmlspecialchars($projet['titre']) ?>" required><br>
        <textarea name="description"><?= htmlspecialchars($projet['description']) ?></textarea><br>
        <input type="text" name="lien" value="<?= htmlspecialchars($projet['lien']) ?>"><br>
        <input type="text" name="image" value="<?= htmlspecialchars($projet['image']) ?>"><br>
        <input type="text" name="technologies" value="<?= htmlspecialchars($projet['technologies']) ?>"><br>
        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>