<?php // Affiche une grille d'affiches. Attend une variable $oeuvres (tableau d'objets Oeuvre). ?>
<div class="grille">
  <?php foreach ($oeuvres as $oeuvre) { ?>
    <a class="affiche" href="fiche.php?id=<?= $oeuvre->getId() ?>">
      <img src="<?= htmlspecialchars($oeuvre->getAffiche()) ?>" alt="<?= htmlspecialchars($oeuvre->getTitre()) ?>" loading="lazy">
    </a>
  <?php } ?>
</div>