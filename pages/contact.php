<?php 
require_once '../fonction.php'; 
enregistrerVisite();
 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
 
$erreurs = [];
$success = false;
$success_projet = false;
$nom = '';
$email = '';
$message = '';
$nom_p = '';
$email_p = '';
$type_projet = '';
$desc_projet = '';
$budget_projet = '';
 
global $pdo;
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (isset($_POST['contact_classique'])) {
        if (!isset($_POST['csrf_token']) || !verifierTokenCSRF($_POST['csrf_token'])) {
            $erreurs['global'] = "Erreur de sécurité : Jeton CSRF invalide.";
        } else {
            $nom     = nettoyer($_POST["name"] ?? '');
            $email   = nettoyer($_POST["email"] ?? '');
            $message = nettoyer($_POST["message"] ?? '');
 
            if(!champ_requis($nom)){ $erreurs['nom'] = "Le nom est obligatoire."; }
            if(!filter_var($email, FILTER_VALIDATE_EMAIL)){ $erreurs['email'] = "L'email n'est pas valide."; }
            if(!champ_requis($message)){ $erreurs['message'] = "Le message ne peut pas être vide."; }
 
            if(empty($erreurs)){  
                try {
                    $sql = "INSERT INTO messages_contact (nom, email, message) VALUES (?, ?, ?)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$nom, $email, $message]);
                    $success = true;
                    $nom = $email = $message = '';
                } catch (PDOException $e) {
                    error_log("Erreur messages_contact : " . $e->getMessage());
                    $erreurs['global'] = "Une erreur technique est survenue lors de l'envoi de votre message.";
                }
            }
        }
    }
 
    if (isset($_POST['envoyer_demande'])) {
        if (!isset($_POST['csrf_token']) || !verifierTokenCSRF($_POST['csrf_token'])) {
            $erreurs['global'] = "Erreur de sécurité : Jeton CSRF invalide.";
        } else {
            $nom_p         = nettoyer($_POST["p_name"] ?? '');
            $email_p       = nettoyer($_POST["p_email"] ?? '');
            $type_projet   = nettoyer($_POST["p_type"] ?? '');
            $desc_projet   = nettoyer($_POST["desc"] ?? '');
            $budget_projet = nettoyer($_POST["budget"] ?? '');
 
            if(!champ_requis($nom_p)){ $erreurs['p_nom'] = "Votre nom est obligatoire."; }
            if(!filter_var($email_p, FILTER_VALIDATE_EMAIL)){ $erreurs['p_email'] = "L'email n'est pas valide."; }
            if(!champ_requis($type_projet)){ $erreurs['p_type'] = "Le type de projet est obligatoire."; }
            if(!champ_requis($desc_projet)){ $erreurs['desc'] = "La description est obligatoire."; }
 
            if(empty($erreurs)){
                try {
                    $sql = "INSERT INTO demandes_projet (nom, email, type_projet, description, budget) VALUES (?, ?, ?, ?, ?)";
                    $stmt = $pdo->prepare($sql);
                    $budget_param = ($budget_projet !== '') ? $budget_projet : null;
                    $stmt->execute([$nom_p, $email_p, $type_projet, $desc_projet, $budget_param]);
                    $success_projet = true;
                    $nom_p = $email_p = $type_projet = $desc_projet = $budget_projet = '';
                } catch (PDOException $e) {
                    error_log("Erreur demandes_projet : " . $e->getMessage());
                    $erreurs['global'] = "Une erreur technique est survenue lors de l'enregistrement de votre demande.";
                }
            }
        }
    }
}
 
$token = genererTokenCSRF();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact</title>
  <link rel="stylesheet" href="/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
 
<?php require '../composants/navigation.php'; ?>
 
<main>
 
  <?php if(isset($erreurs['global'])): ?>
    <div style="color:red; text-align:center; background:#f2dede; padding:10px; margin:10px; border: 1px solid #ebccd1;">
        <p><?php echo htmlspecialchars($erreurs['global']); ?></p>
    </div>
  <?php endif; ?>
  
  <?php if($success): ?>
    <div id="msg-contact" style="color:green; text-align:center; background:#dff0d8; padding:10px; margin:10px;">
        <p>Merci pour votre message, je vous répondrai dans les plus brefs délais !</p>
    </div>
  <?php endif; ?>
 
  <?php if($success_projet): ?>
    <div id="msg-projet" style="color:green; text-align:center; background:#dff0d8; padding:10px; margin:10px;">
        <p>Merci ! Votre demande de projet a bien été envoyée. Je l'étudie avec attention.</p>
    </div>
  <?php endif; ?>
 
  <section class="contact-section">
    <h1>Contactez-moi</h1>
    <form id="contact-form" class="contact-form" method="POST" action="contact.php">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
      
      <label for="name">Nom :</label>
      <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($nom); ?>">
      <?php if(isset($erreurs['nom'])): ?><span style="color:red; font-size:0.9em;"><?php echo $erreurs['nom']; ?></span><?php endif; ?>
      
      <label for="email">Email :</label>
      <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
      <?php if(isset($erreurs['email'])): ?><span style="color:red; font-size:0.9em;"><?php echo $erreurs['email']; ?></span><?php endif; ?>
      
      <label for="message">Message :</label>
      <textarea id="message" name="message" rows="6"><?php echo htmlspecialchars($message); ?></textarea>
      <?php if(isset($erreurs['message'])): ?><span style="color:red; font-size:0.9em;"><?php echo $erreurs['message']; ?></span><?php endif; ?>
      
      <button type="submit" name="contact_classique" class="btn">Envoyer</button>
    </form>
  </section>
 
  <hr style="margin: 40px 0; border: 0; border-top: 1px solid #eee;">
 
  <section class="contact-section">
    <h1>Demande de projet</h1>
    <form id="project-form" class="contact-form" method="POST" action="contact.php">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
      
      <label for="p_name">Votre Nom :</label>
      <input type="text" id="p_name" name="p_name" value="<?php echo htmlspecialchars($nom_p); ?>">
      <?php if(isset($erreurs['p_nom'])): ?><span style="color:red; font-size:0.9em;"><?php echo $erreurs['p_nom']; ?></span><?php endif; ?>
      
      <label for="p_email">Votre Email :</label>
      <input type="email" id="p_email" name="p_email" value="<?php echo htmlspecialchars($email_p); ?>">
      <?php if(isset($erreurs['p_email'])): ?><span style="color:red; font-size:0.9em;"><?php echo $erreurs['p_email']; ?></span><?php endif; ?>
      
      <label for="p_type">Type de projet :</label>
      <input type="text" id="p_type" name="p_type" value="<?php echo htmlspecialchars($type_projet); ?>">
      <?php if(isset($erreurs['p_type'])): ?><span style="color:red; font-size:0.9em;"><?php echo $erreurs['p_type']; ?></span><?php endif; ?>
      
      <label for="desc">Description du besoin :</label>
      <textarea id="desc" name="desc" rows="6"><?php echo htmlspecialchars($desc_projet); ?></textarea>
      <?php if(isset($erreurs['desc'])): ?><span style="color:red; font-size:0.9em;"><?php echo $erreurs['desc']; ?></span><?php endif; ?>
      
      <label for="budget">Budget estimé (FCFA) :</label>
      <input type="number" id="budget" name="budget" value="<?php echo htmlspecialchars($budget_projet); ?>">
      
      <button type="submit" name="envoyer_demande" class="btn">Envoyer ma demande</button>
    </form>
  </section>
 
</main>
 
<?php require '../composants/pied-de-page.php'; ?>
 
<script>
    function masquerMessage(id) {
        const element = document.getElementById(id);
        if (element) {
            setTimeout(function() {
                element.style.transition = "opacity 1s ease";
                element.style.opacity = "0";
                setTimeout(function() {
                    element.style.display = "none";
                }, 1000);
            }, 10000);
        }
    }
    masquerMessage('msg-contact');
    masquerMessage('msg-projet');
</script>
 
</body>
</html>
 