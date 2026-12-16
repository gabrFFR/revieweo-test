<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/classes/OeuvreManager.php';
require_once __DIR__ . '/classes/Oeuvre.php';
// On récupère les films et les séries depuis la base
$manager = new OeuvreManager($pdo);
$films = $manager->findByType('film');
$series = $manager->findByType('serie');

$afficherRecherche = true;
require 'templates/header.php';
?>

  <main>
    <h2>Films</h2>
    <?php $oeuvres = $films; require 'templates/grille.php'; ?>

    <h2>Séries</h2>
    <?php $oeuvres = $series; require 'templates/grille.php'; ?>
  </main>

  <script>
    // Recherche : on cache les affiches dont le titre ne contient pas le texte tapé
    const recherche = document.getElementById('recherche');

    recherche.addEventListener('input', function () {
      const texte = recherche.value.toLowerCase();

      document.querySelectorAll('.affiche').forEach(function (affiche) {
        const titre = affiche.querySelector('img').alt.toLowerCase();
        affiche.hidden = !titre.includes(texte);
      });
    });
  </script>

<?php require 'templates/footer.php'; ?>