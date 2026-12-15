<?php
session_start();

if (!isset($_SESSION['identifiants'])) {
    header("Location: connexion.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Accueil - Gestion de films</title>
</head>

<body>

    <h1>Bienvenue sur notre site de gestion de films !</h1>

    <h2>
        Bonjour
        <?php echo htmlspecialchars($_SESSION['identifiants']); ?> !
    </h2>

    <p>
        Votre rôle :
        <?php echo htmlspecialchars($_SESSION['role']); ?>
    </p>

    <h3>Que souhaitez-vous faire ?</h3>

    <a href="films.php">Voir les films</a>

    <br><br>

    <a href="deconnexion.php">Se déconnecter</a>

</body>
</html>
