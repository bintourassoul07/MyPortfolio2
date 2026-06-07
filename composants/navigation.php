<?php
$page_courante = basename($_SERVER['PHP_SELF']);

if ($page_courante === "index.php") {
    echo '
<header class="main-header">
  <div class="container">
    <img src="/images/maphoto.jpeg" alt="Ma Photo" class="profile-img">

    <div class="header-center">
      <h2>Coumba Bintou Rassoul Diagne</h2>
      <p>Développeuse Full stack</p>
      <a href="/assets/mon-cv.pdf" class="btn-cv" download>Télécharger mon CV</a>
    </div>

    <ul class="nav-links">
      <li><a href="/index.php">Accueil</a></li>
      <li><a href="/pages/about.php">À propos</a></li>
      <li><a href="/pages/projects.php">Projets</a></li>
      <li><a href="/pages/contact.php">Contact</a></li>
    </ul>
  </div>
</header>';

} else {
    echo '
<header class="main-header">
  <div class="container">
    <div class="logo">
      <h1>Mon Portfolio</h1>
    </div>
    <nav class="nav-container">
      <ul class="nav-links">
        <li><a href="/index.php">Accueil</a></li>
        <li><a href="/pages/about.php">À propos</a></li>
        <li><a href="/pages/projects.php">Projets</a></li>
        <li><a href="/pages/contact.php">Contact</a></li>
      </ul>
    </nav>
  </div>
</header>';
}
?>