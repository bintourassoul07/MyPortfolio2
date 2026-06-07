<?php 
 
require_once '../fonction.php'; 
 
$mot_cle = isset($_GET['q']) ? nettoyer($_GET['q']) : ''; 
 
$tous_les_projets = obtenirTousLesProjets($mot_cle);
 
$projets_realises = array_filter($tous_les_projets, function($p) {
    return !empty($p['lien']);
});
 
$projets_futurs = array_filter($tous_les_projets, function($p) {
    return empty($p['lien']);
});
?> 
 
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mes Projets | Portfolio</title>
  <link rel="stylesheet" href="/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
 
<?php require '../composants/navigation.php'; ?>
 
<main>
  <section class="projects">
    
    <div style="text-align: center; margin: 30px 0;">
      <form method="GET" action="projects.php">
        <input type="text" name="q" placeholder="Recherchez un de mes projets..." class="search" value="<?= htmlspecialchars($mot_cle) ?>">
        <button type="submit" class="btn">Filtrer</button>
        
        <?php if ($mot_cle !== ''): ?>
          <a href="projects.php" class="btn" style="text-decoration:none; background:#6c757d;">Annuler</a>
        <?php endif; ?>
      </form>
    </div>
 
    <h1>Mes projets Réalisés</h1>
 
    <div class="grid">
      <?php foreach ($projets_realises as $p) : ?>
        <div class="card">
          <h3><?= htmlspecialchars($p['titre']) ?></h3>
          <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['titre']) ?>">
          <p><?= htmlspecialchars($p['description']) ?></p>
          
          <div class="technologies">
            <?php 
              $techs = explode(',', $p['technologies']);
              foreach ($techs as $tech) : 
            ?>
              <span class="badge"><?= htmlspecialchars(trim($tech)) ?></span>
            <?php endforeach; ?>
          </div>
 
          <?php if (!empty($p['lien'])): ?>
            <a href="<?= htmlspecialchars($p['lien']) ?>" class="btn">Voir le projet</a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
 
    <h1 style="margin-top: 50px;">Mes projets Dans le futur</h1>
    <div class="grid">
      <?php foreach ($projets_futurs as $p) : ?>
        <div class="card">
          <h3><?= htmlspecialchars($p['titre']) ?></h3>
          <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['titre']) ?>">
          <p><?= htmlspecialchars($p['description']) ?></p>
          
          <div class="technologies"> 
            <?php 
              $techs = explode(',', $p['technologies']);
              foreach ($techs as $tech) : 
            ?>
              <span class="badge"><?= htmlspecialchars(trim($tech)) ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
 
  </section>
</main>
 
<?php require '../composants/pied-de-page.php'; ?>
 
</body>
</html>