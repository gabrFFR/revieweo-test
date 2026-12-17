<?php

require_once __DIR__ .'/../config.php';
$utilisateur = $_SESSION['revieweo_user'] ?? null;

?>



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
    <svg class="defs-pot" width="0" height="0" aria-hidden="true">
  <defs>
    <linearGradient id="pot-ombre">
      <stop offset="0" stop-color="#000" stop-opacity="0.25"/>
      <stop offset="0.35" stop-color="#000" stop-opacity="0"/>
      <stop offset="0.7" stop-color="#000" stop-opacity="0"/>
      <stop offset="1" stop-color="#000" stop-opacity="0.3"/>
    </linearGradient>
    <g id="pot-carton">
      <ellipse cx="70" cy="177" rx="42" ry="4" fill="#000" opacity="0.35"/>
      <polygon points="14,76 30,76 42.9,176 32,176" fill="#e63946"/>
      <polygon points="30,76 46,76 53.7,176 42.9,176" fill="#fdfdfd"/>
      <polygon points="46,76 62,76 64.6,176 53.7,176" fill="#e63946"/>
      <polygon points="62,76 78,76 75.4,176 64.6,176" fill="#fdfdfd"/>
      <polygon points="78,76 94,76 86.3,176 75.4,176" fill="#e63946"/>
      <polygon points="94,76 110,76 97.1,176 86.3,176" fill="#fdfdfd"/>
      <polygon points="110,76 126,76 108,176 97.1,176" fill="#e63946"/>
      <polygon points="14,76 126,76 108,176 32,176" fill="url(#pot-ombre)"/>
      <rect x="9" y="68" width="122" height="11" rx="4" fill="#c1121f"/>
      <rect x="12" y="70" width="116" height="2" rx="1" fill="#fff" opacity="0.35"/>
    </g>
    <g id="pot-grain" fill="#fff4d6" stroke="#e2a93b" stroke-width="1">
      <circle cx="6" cy="10" r="5.5"/>
      <circle cx="14" cy="10" r="5.5"/>
      <circle cx="10" cy="5" r="5"/>
      <circle cx="10" cy="9.5" r="1.6" fill="#f0b43c" stroke="none"/>
    </g>
  </defs>
</svg>

  <header>
    <h1><a href="index.php">🍿 REVIEWEO</a></h1>

    <?php if (!empty($afficherRecherche)) { ?>
      <input type="search" id="recherche" placeholder="Rechercher un film ou une série..." aria-label="Rechercher un film ou une série">
    <?php } ?>

    <nav class="d-flex gap-2 align-items-center">
      
<?php if ($utilisateur) { ?>

    <span>
        Bonjour <strong><?= htmlspecialchars($utilisateur['prenom']) ?></strong>
    </span>

    <?php if ($utilisateur['role'] === 'admin') { ?>
        <a href="admin.php" class="btn btn-danger btn-sm">
            Tableau de bord
        </a>
    <?php } ?>

    <a href="deconnexion.php" class="btn btn-outline-light btn-sm">
        Déconnexion
    </a>

<?php } else { ?>

    <a href="connexion.php" class="btn btn-outline-light btn-sm">
        Connexion
    </a>

    <a href="inscription.php" class="btn btn-warning btn-sm">
        Inscription
    </a>

<?php } ?>


    </nav>
  </header>