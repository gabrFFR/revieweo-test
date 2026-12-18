Compte rendu – Projet Reviewéo

Projet BTC – Revieweo : plateforme de critiques de films et de séries
BTC 2e année – IPSSI · Groupe n° [à compléter] · PLANCY NAYANN
Ma partie : structure du site, accueil et fiche.

Introduction
Revieweo est un site de critiques de films et de séries, en PHP orienté objet avec une base MySQL. Dans le groupe, j’ai construit la structure du code ( classes/, templates/), puis les pages d’accueil et de fiche.
Méthodologie
J’ai transformé la maquette HTML du groupe en site PHP, en testant chaque étape avant la suivante.
1.  Découper la maquette : l’en-tête, le pied de page et la grille deviennent des templates réutilisables.
2.  Créer les classes : Oeuvre pour un film, OeuvreManager pour les requêtes SQL.
3.  Brancher les pages sur la base : la grille de l’accueil générée par une boucle, une seule fiche.php au lieu de 40 fiches écrites à la main.

Architecture du code
Le code est rangé par rôle : les classes PHP parlent à la base, les templates contiennent l’affichage commun, et les pages à la racine assemblent les deux.

Le navigateur ne reçoit jamais le PHP ni la base : seulement la page HTML que fiche.php a assemblée.
revieweo-test/
├── affiches/          images des films
├── classes/           code PHP orienté objet
│   ├── Oeuvre.php
│   ├── OeuvreManager.php
│   ├── User.php
│   ├── UserManager.php
│   └── CommentaireManager.php
├── templates/         morceaux de page réutilisés
│   ├── header.php
│   ├── footer.php
│   ├── grille.php
│   └── commentaires.php
├── sql/Revieweo.sql   création de la base
├── config.php         chargé en haut de chaque page
├── index.php, fiche.php, inscription.php, connexion.php,
│   deconnexion.php, ajouter_commentaire.php, admin.php
├── style.css
└── script.js
• config.php, en haut de chaque page : connexion à la base (PDO), session, chargement des classes.
• Classes : Oeuvre représente un film (propriétés private, lues par des getters) ; les Managers (OeuvreManager, CommentaireManager) contiennent les requêtes SQL.
• Templates : en-tête, pied de page, grille d’affiches et commentaires, écrits une fois et inclus partout avec require.
Fonctionnalités réalisées
Fonctionnalité	Ce qu’elle fait
Accueil	Deux grilles d’affiches (films, séries) lues depuis la base ; un film ajouté en base apparaît sans toucher au code
Fiche	Une seule page pour toutes les œuvres (fiche.php?id=5) ; « introuvable » si l’id n’existe pas
Sécurité
Dans mes pages, toute donnée qui vient du navigateur est vérifiée en PHP, sur le serveur, avant d’être enregistrée ou affichée.
Risque	Protection	Où
Injection SQL	Requêtes préparées (prepare puis execute)	OeuvreManager
Faille XSS	htmlspecialchars sur tout texte affiché	fiche, grille, en-tête
Identifiant trafiqué dans l’adresse	Conversion avec (int) et page « introuvable »	fiche.php

Bilan
Ma partie fonctionne : l’accueil et les fiches viennent de la base, et une seule page affiche n’importe quelle œuvre. J’ai appris à découper un site en classes, templates et pages, et à intégrer mon code à celui du groupe avec Git.
