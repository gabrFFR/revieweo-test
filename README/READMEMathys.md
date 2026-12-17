# Compte rendu du travail réalisé sur le projet Revieweo

## 1. Base de données et création de la table des utilisateurs

J'ai tout d'abord commencé par créer une base de données sur phpMyAdmin afin de pouvoir y intégrer une table dédiée aux utilisateurs. Un compte administrateur avait également été créé au préalable.

J'ai ensuite travaillé sur la liaison entre la page d'inscription et cette base de données. Le but était de faire en sorte que lorsque les informations nécessaires à la création d'un compte sont renseignées, elles soient automatiquement enregistrées dans la base de données.

Cela permet ainsi d'enregistrer les différents utilisateurs et critiques souhaitant créer un compte sur le site. Chaque compte possède plusieurs informations : un identifiant (ID), un nom, un prénom, une adresse e-mail, un mot de passe sécurisé ainsi qu'un rôle permettant de déterminer les droits de chaque utilisateur sur le site.

## 2. Ajout et suppression des commentaires

J'ai également participé à la création de l'espace commentaires, qui permet aux critiques de rédiger des avis sur les différents films. En effet, les utilisateurs, les critiques et les administrateurs ne disposent pas des mêmes droits sur le site. Il a donc fallu mettre en place des autorisations différentes selon le rôle de chacun.

Les critiques peuvent notamment publier des commentaires sur les films. Ces derniers peuvent ensuite être retrouvés dans le tableau de bord de l'administrateur. Celui-ci dispose de droits supplémentaires : il peut également rédiger des commentaires, mais possède surtout la possibilité de supprimer ceux qui ont déjà été publiés depuis son espace « Tableau de bord ».

J'ai aussi participé à la mise en place de plusieurs compteurs permettant d'afficher le nombre de commentaires publiés. Il est également possible de retrouver différentes informations concernant chaque commentaire, comme l'identité de la personne qui l'a rédigé ainsi que sa date de publication.

## 3. Création du fichier config

J'ai également créé le fichier `config.php`, qui joue un rôle important dans le fonctionnement général du site. Ce fichier permet notamment de démarrer une session pour l'ensemble du site. Cela permet de conserver les informations des utilisateurs lorsqu'ils naviguent entre les différentes pages et de garder leur connexion active.

Ce fichier permet également de faire le lien entre le site et la base de données grâce à PDO. Pour cela, j'ai renseigné les différentes informations nécessaires à la connexion, comme le nom du serveur, le nom de la base de données ainsi que les identifiants de connexion.

J'ai aussi prévu une gestion des erreurs afin qu'un message s'affiche si le site rencontre un problème lors de la connexion à la base de données.

Enfin, j'ai ajouté une fonction appelée `idUtilisateurConnecte()`, qui permet de récupérer l'identifiant de la personne actuellement connectée. Cette fonction est utile pour savoir quel utilisateur utilise le site et permet notamment d'associer les différentes actions réalisées à son compte. Si aucune personne n'est connectée, la fonction ne retourne aucun identifiant.

Ce fichier regroupe donc plusieurs éléments importants pour le fonctionnement de Revieweo, puisqu'il permet de gérer les connexions des utilisateurs, de faire le lien avec la base de données et de faciliter le fonctionnement des différentes pages du site.