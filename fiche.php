<?php
require_once 'config.php';
require_once __DIR__ . '/classes/OeuvreManager.php';
require_once __DIR__ . '/classes/Oeuvre.php';
require_once __DIR__ . '/classes/CommentaireManager.php';

$manager = new OeuvreManager($pdo);
$oeuvre = $manager->findById((int) ($_GET['id'] ?? 0));

// Récupérer le lien JustWatch
$lienJustWatch = null;

if ($oeuvre !== null) {
    $sql = "SELECT lien_justwatch FROM oeuvre WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([(int) ($_GET['id'] ?? 0)]);
    $lienJustWatch = $stmt->fetchColumn();
}

// Si l'id n'existe pas : page 404
if ($oeuvre === null) {
    http_response_code(404);
}

require 'templates/header.php';
?>

<?php if ($oeuvre === null) { ?>

  <main>
    <h2>Film ou série introuvable</h2>
    <a class="retour" href="index.php">Retour à l'accueil</a>
  </main>

<?php } else { ?>

  <section class="fiche">

    <a class="retour" href="index.php">Retour</a>

    <img
      src="<?= htmlspecialchars($oeuvre->getAffiche()) ?>"
      alt="Affiche de <?= htmlspecialchars($oeuvre->getTitre()) ?>"
    >

    <div class="infos">

      <h2><?= htmlspecialchars($oeuvre->getTitre()) ?></h2>

      <p class="date">
        <?= $oeuvre->isFilm() ? 'Sortie en France' : 'Première diffusion' ?> :
        <?= $oeuvre->getDateFr() ?>
      </p>

      <p><?= htmlspecialchars($oeuvre->getResume() ?? '') ?></p>

      <!-- Bouton JustWatch -->
      <?php if (!empty($lienJustWatch)): ?>

        <a
          href="<?= htmlspecialchars($lienJustWatch, ENT_QUOTES, 'UTF-8') ?>"
          class="btn-voir"
          target="_blank"
          rel="noopener noreferrer"
        >
          <?= $oeuvre->isFilm() ? '🎬 Voir le film' : '📺 Voir la série' ?>
        </a>

      <?php endif; ?>

    </div>

  </section>

  <?php require 'templates/commentaires.php'; ?>

<?php } ?>

<?php require 'templates/footer.php'; ?>