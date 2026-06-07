<?php
// Initialisation de la session
session_start();

// Inclusion des dépendances obligatoires
require_once '../config/connexion.php';
require_once '../fonction.php';

// Redirection automatique si l'utilisateur est déjà connecté
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

$erreur = '';

// Traitement du formulaire après soumission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Vérification du jeton CSRF
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('Attaque CSRF détectée.');
    }

    // Récupération et nettoyage des données saisies
    $email = isset($_POST['email']) ? nettoyer($_POST['email']) : '';
    $mot_de_passe = isset($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : '';

    if (!empty($email) && !empty($mot_de_passe)) {
        
        // Sélection de l'administrateur par email via une requête préparée
        $stmt = $pdo->prepare('SELECT id, prenom, mot_de_passe FROM administrateurs WHERE email = ?');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        // Validation du mot de passe haché
        if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {
            
            // Régénération de l'ID de session pour prévenir la fixation de session
            session_regenerate_id(true);

            // Stockage des informations d'identification en session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_prenom'] = $admin['prenom'];

            header('Location: dashboard.php');
            exit();
        } else {
            // Message d'erreur générique pour la sécurité des identifiants
            $erreur = "Identifiants incorrects.";
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}

// Génération d'un jeton CSRF unique pour la session
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion Administration</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<main style="max-width: 400px; margin: 100px auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px;">
  <h2>Connexion Espace Admin</h2>

  <?php if (!empty($erreur)): ?>
    <div style="color: red; margin-bottom: 15px;"><?= htmlspecialchars($erreur) ?></div>
  <?php endif; ?>

  <form method="POST" action="connexion.php">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

    <div style="margin-bottom: 15px;">
      <label for="email">Adresse Email :</label>
      <input type="email" name="email" id="email" required style="width: 100%; padding: 8px; margin-top: 5px;">
    </div>

    <div style="margin-bottom: 15px;">
      <label for="mot_de_passe">Mot de passe :</label>
      <input type="password" name="mot_de_passe" id="mot_de_passe" required style="width: 100%; padding: 8px; margin-top: 5px;">
    </div>

    <button type="submit" class="btn" style="width: 100%;">Se connecter</button>
  </form>
</main>

</body>
</html>