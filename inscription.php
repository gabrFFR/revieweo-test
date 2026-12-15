<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Vérifier les champs
    if (empty($email) || empty($password)) {
        header("Location: inscription.php?erreur=champs");
        exit();
    }

    // Vérifier si l'email existe déjà
    $sql = "SELECT * FROM utilisateurs WHERE email = :email";
    $requete = $pdo->prepare($sql);
    $requete->execute([
        'email' => $email
    ]);

    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    if ($utilisateur) {
        header("Location: inscription.php?erreur=email");
        exit();
    }

    // Hachage du mot de passe
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insertion dans la base
    $sql = "INSERT INTO utilisateurs (email, password)
            VALUES (:email, :password)";

    $requete = $pdo->prepare($sql);

    $requete->execute([
        'email' => $email,
        'password' => $password_hash
    ]);

    header("Location: connexion.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
</head>
<body>

    <h1>Inscription</h1>

    <?php
    if (isset($_GET['erreur'])) {

        if ($_GET['erreur'] == 'champs') {
            echo "<p style='color:red;'>Veuillez remplir tous les champs.</p>";
        }

        if ($_GET['erreur'] == 'email') {
            echo "<p style='color:red;'>Cet email existe déjà.</p>";
        }
    }
    ?>

    <form method="POST">

        <label>Adresse e-mail :</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Mot de passe :</label>
        <input type="password" name="password" required>

        <br><br>

        <button type="submit">S'inscrire</button>

    </form>

</body>
</html>