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
  <svg class="pot" viewBox="-12 -14 164 196" width="164" height="196" aria-hidden="true">
    <g class="couche n5 l4"><g transform="translate(38 22)"><use href="#pot-grain"/></g><g transform="translate(55 20)"><use href="#pot-grain"/></g><g transform="translate(72 22)"><use href="#pot-grain"/></g><g transform="translate(88 20)"><use href="#pot-grain"/></g></g>
    <g class="couche n4 l3"><g transform="translate(29 34)"><use href="#pot-grain"/></g><g transform="translate(46 32)"><use href="#pot-grain"/></g><g transform="translate(63 34)"><use href="#pot-grain"/></g><g transform="translate(80 32)"><use href="#pot-grain"/></g><g transform="translate(96 34)"><use href="#pot-grain"/></g></g>
    <g class="couche n4 l2"><g transform="translate(20 46)"><use href="#pot-grain"/></g><g transform="translate(37 44)"><use href="#pot-grain"/></g><g transform="translate(54 46)"><use href="#pot-grain"/></g><g transform="translate(71 44)"><use href="#pot-grain"/></g><g transform="translate(88 46)"><use href="#pot-grain"/></g><g transform="translate(104 44)"><use href="#pot-grain"/></g></g>
    <g class="couche n3"><g transform="translate(12 58)"><use href="#pot-grain"/></g><g transform="translate(46 58)"><use href="#pot-grain"/></g><g transform="translate(80 58)"><use href="#pot-grain"/></g><g transform="translate(110 58)"><use href="#pot-grain"/></g></g>
    <g class="couche n2"><g transform="translate(29 56)"><use href="#pot-grain"/></g><g transform="translate(63 56)"><use href="#pot-grain"/></g><g transform="translate(97 56)"><use href="#pot-grain"/></g></g>
    <use href="#pot-carton"/>
    <g class="couche n5 tombe"><g transform="translate(-6 162)"><use href="#pot-grain"/></g><g transform="translate(10 160)"><use href="#pot-grain"/></g><g transform="translate(114 161)"><use href="#pot-grain"/></g></g>
  </svg>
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