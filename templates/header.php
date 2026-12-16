<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>REVIEWEO - Films et séries</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1><a href="index.php">🍿 REVIEWEO</a></h1>

    <?php if (!empty($afficherRecherche)) { ?>
      <input type="search" id="recherche" placeholder="Rechercher un film ou une série..." aria-label="Rechercher un film ou une série">
    <?php } ?>

    <nav class="d-flex gap-2 align-items-center">
      <?php if ($utilisateur) { ?>
        <span>Bonjour <strong><?= htmlspecialchars($utilisateur['prenom']) ?></strong></span>
        <a href="deconnexion.php" class="btn btn-outline-light btn-sm">Déconnexion</a>
      <?php } else { ?>
        <a href="connexion.php" class="btn btn-outline-light btn-sm">Connexion</a>
        <a href="inscription.php" class="btn btn-warning btn-sm">Inscription</a>
      <?php } ?>
    </nav>
  </header>