<?php
$page = basename($_SERVER['PHP_SELF']);
?>
<nav>
  <ul class="menu">
    <li><a class="lien-menu <?= $page === 'Accueil.php' ? 'active' : '' ?>" href="Accueil.php">Accueil</a></li>
    <li><a class="lien-menu <?= $page === 'Projet.php' ? 'active' : '' ?>" href="Projet.php">Projets</a></li>
    <li><a class="lien-menu <?= $page === 'Veille.php' ? 'active' : '' ?>" href="Veille.php">Veille</a></li>
    <li><a class="lien-menu <?= $page === 'Stages.php' ? 'active' : '' ?>" href="Stages.php">Stages</a></li>
    <li><a class="lien-menu <?= $page === 'Contact.php' ? 'active' : '' ?>" href="Contact.php">Contact</a></li>
</ul>
</nav>