<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>À propos</title>
  <link rel="stylesheet" href="/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
 
<body>
 
<?php require '../composants/navigation.php';
 require '../fonction.php'; 
enregistrerVisite();
?>
 
<main>
<section class="about">
  <h1>À propos de moi</h1>
<div class="introduce">
 
  <div class="my-text">
    <p>
      Je suis Coumba Bintou Rassoul Diagne, étudiante en 2ᵉ année de développement web. Passionnée par la création d'expériences web modernes et accessibles, j'aime transformer des idées en projets concrets et fonctionnels.
    </p>
  </div>
 
  <div class="my-image">
    <img src="/images/maphoto.jpeg" alt="ma photo">
  </div>
 
</div>
  <h2>Mon parcours en Developpement Web</h2>
  <ul>
    <li>2025 : Mon Début en développement web</li>
    <li>2025 : Projets académiques et mini-sites</li>
    <li>2026 : Création de sites complets et interactifs</li>
  </ul>
 
  <h2>Mes objectifs</h2>
  <p>Je souhaite continuer à développer mes compétences en React, Laravel et UX design afin de créer des interfaces performantes et accessibles pour tous les utilisateurs.</p>
 
  <h2>Mes qualités</h2>
  <ul>
    <li>Créativité dans le design web</li>
    <li>Autonomie et rigueur dans le code</li>
    <li>Curiosité et volonté d'apprendre</li>
    <li>Capacité à travailler en équipe</li>
  </ul>
</section>
</main>
 
<?php require '../composants/pied-de-page.php'; ?>
 
</body>
</html>