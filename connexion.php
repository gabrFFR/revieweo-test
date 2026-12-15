<?php
session_start();
require_once 'config.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $mot_de_passe = $_POST["mot_de_passe"];

    // Recherche de l'utilisateur dans la base de données
    $sql = "SELECT * FROM utilisateurs WHERE email = :email";
    $requete = $pdo->prepare($sql);
    $requete->execute(['email' => $email]);

    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    // Vérification du mot de passe
    if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {

        $_SESSION['utilisateur'] = $utilisateur['email'];

        header("Location: accueil.php");
        exit();

    } else {
        $erreur = "Adresse e-mail ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>

    <h1>Connexion</h1>

    <?php
    if (isset($_GET['erreur'])) {

        if ($_GET['erreur'] == 'champs') {
            echo "<p style='color:red;'>Veuillez remplir tous les champs.</p>";

        } elseif ($_GET['erreur'] == 'identifiants') {
            echo "<p style='color:red;'>Email ou mot de passe incorrect.</p>";
        }
    }
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>

    <h1>Connexion</h1>

    <?php
    if (isset($_GET['erreur'])) {

        if ($_GET['erreur'] == 'champs') {
            echo "<p style='color:red;'>Veuillez remplir tous les champs.</p>";

        } elseif ($_GET['erreur'] == 'identifiants') {
            echo "<p style='color:red;'>Email ou mot de passe incorrect.</p>";
        }
    }
    ?>

    <form method="POST" action="traitement.php">

        <label>Adresse e-mail :</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Mot de passe :</label>
        <input type="password" name="mot_de_passe" required>

        <br><br>

        <button type="submit">Se connecter</button>

    </form>

</body>
</html>
