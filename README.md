# REVIEWEO - Compte rendu de ma contribution (Abdallah Madi)

## Présentation
REVIEWEO est un projet de groupe : un site web consacré aux films et aux séries. Ma partie du travail a principalement porté sur la gestion des comptes utilisateurs, les commentaires et l'enrichissement de la base de données. J'ai travaillé avec **PHP, HTML, CSS, SQL et MySQL**.

## Travail réalisé

### 1. Inscription, connexion et déconnexion
- **`inscription.php`** : j'ai créé le formulaire d'inscription (prénom, nom, e-mail, mot de passe et rôle). Le traitement vérifie les champs, refuse les adresses e-mail déjà enregistrées et enregistre les informations dans la base avec des requêtes préparées PDO. Le mot de passe est protégé avec `password_hash()`.
- **`connexion.php`** : j'ai créé la page de connexion. Elle recherche l'utilisateur dans la base, vérifie son mot de passe avec `password_verify()` et conserve ses informations utiles dans une session PHP avant de le rediriger vers l'accueil.
- **`deconnexion.php`** : j'ai mis en place la suppression de la session, suivie d'une redirection vers `index.php`.
- J'ai aussi réalisé la présentation de ces pages : **fond sombre, barre de navigation REVIEWEO et formulaires centrés**.

Pour la liaison des pages à la base de données, **j'ai travaillé avec Mathys**, qui a participé à cette partie technique ; je me suis occupé de la réalisation des pages.

### 2. Gestion des commentaires selon le rôle
J'ai adapté **`CommentaireManager.php`** pour que seuls les comptes ayant le rôle **critique** ou **admin** puissent enregistrer des commentaires. J'ai également modifié l'affichage du formulaire : les utilisateurs classiques ne voient plus le champ de saisie. Les visiteurs déconnectés voient le **nombre de commentaires**, mais doivent se connecter pour en lire le contenu.

### 3. Ajout des liens JustWatch
J'ai enrichi la table **`oeuvre`** avec une colonne `lien_justwatch` de type `VARCHAR(500)`, puis préparé une mise à jour SQL pour associer des liens JustWatch aux **40 œuvres (20 films et 20 séries)** présentes dans le projet. L'objectif est de permettre aux visiteurs de retrouver plus facilement où regarder chaque œuvre.

## Bilan personnel
Ce projet m'a permis de pratiquer les **formulaires PHP**, l'**authentification**, les **sessions**, les **rôles utilisateurs**, les **requêtes SQL** et les échanges avec une base **MySQL**. J'ai également appris à intégrer ma contribution dans un projet collectif et à collaborer sur la connexion entre l'interface et les données.
