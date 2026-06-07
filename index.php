<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon Portfolio</title>
  <link rel="stylesheet" href="/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
 
<?php require 'composants/navigation.php'; ?>
<?php require 'fonction.php'; ?>
 
<main>
  <section class="skills">
    <h2>Mes compétences</h2>
    <div class="skills-grid">
      <div class="skill">HTML & CSS</div>
      <div class="skill">JavaScript</div>
      <div class="skill">React</div>
    </div>
  </section>
 
  <section class="skills">
    <div class="skills-grid">
      <div class="skill">PHP</div>
      <div class="skill">Java</div>
      <div class="skill">Git / GitHub</div>
    </div>
  </section>
</main>
 
<?php require 'composants/pied-de-page.php'; ?>
 
</body>
</html>