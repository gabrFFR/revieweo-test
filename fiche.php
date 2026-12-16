<?php
require_once 'config.php';
require_once __DIR__ . '/classes/OeuvreManager.php';
require_once __DIR__ . '/classes/Oeuvre.php';
require_once __DIR__ . '/classes/CommentaireManager.php';

$manager = new OeuvreManager($pdo);
$oeuvre = $manager->findById((int) ($_GET['id'] ?? 0));

// Si l'id n'existe pas : page 404
if ($oeuvre === null) {
    http_response_code(404);
}

require 'templates/header.php';
?>

<?php if ($oeuvre === null) { ?>
  <main>
    <h2>Film ou série introuvable</h2>
    <a class="retour" href="index.php"> Retour à l'accueil</a>
  </main>
<?php } else { ?>
  <section class="fiche">
    <a class="retour" href="index.php"> Retour</a>
    <img src="<?= htmlspecialchars($oeuvre->getAffiche()) ?>" alt="Affiche de <?= htmlspecialchars($oeuvre->getTitre()) ?>">
    <div class="infos">
      <h2><?= htmlspecialchars($oeuvre->getTitre()) ?></h2>
      <p class="date">
        <?= $oeuvre->isFilm() ? 'Sortie en France' : 'Première diffusion' ?> :
        <?= $oeuvre->getDateFr() ?>
      </p>
      <p><?= htmlspecialchars($oeuvre->getResume() ?? '') ?></p>
    </div>

    <?php // Plus tard, ce bloc deviendra le champ "note" du formulaire de critique ?>
    <fieldset class="note">
      <legend>Ton avis</legend>
      <div class="boite"><div class="grains"></div><div class="carton"></div></div>
      <div class="choix">
        <?php for ($i = 1; $i <= 5; $i++) { ?>
          <label><input type="radio" name="note" value="<?= $i ?>"><span><?= $i ?></span></label>
        <?php } ?>
      </div>
    </fieldset>
  </section>

  <?php require 'templates/commentaires.php'; ?>

<?php } ?>

<?php require 'templates/footer.php'; ?>