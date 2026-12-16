<?php

session_start();
require_once __DIR__ . '/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $prenom = trim($_POST["prenom"]);
    $nom = trim($_POST["nom"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    // Vérifier les champs
    if (empty($prenom) || empty($nom) || empty($email) || empty($password)) {
        header("Location: inscription.php?erreur=champs");
        exit();
    }

    // Vérifier le rôle
    if (!in_array($role, ['utilisateur', 'critique'])) {
        header("Location: inscription.php?erreur=role");
        exit();
    }

    // Vérifier si l'email existe déjà
    $sql = "SELECT * FROM `user` WHERE email = :email";
    $requete = $pdo->prepare($sql);

    $requete->execute([
        'email' => $email
    ]);

    $utilisateur = $requete->fetch();

    if ($utilisateur) {
        header("Location: inscription.php?erreur=email");
        exit();
    }

    // Hachage du mot de passe
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insertion dans la base de données
    $sql = "INSERT INTO `user` (prenom, nom, email, password, role)
            VALUES (:prenom, :nom, :email, :password, :role)";

    $requete = $pdo->prepare($sql);

    $requete->execute([
        'prenom' => $prenom,
        'nom' => $nom,
        'email' => $email,
        'password' => $password_hash,
        'role' => $role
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

        if ($_GET['erreur'] == 'role') {
            echo "<p style='color:red;'>Rôle invalide.</p>";
        }
    }
    ?>

    <form method="POST">

        <label>Prénom :</label>
        <input type="text" name="prenom" required>

        <br><br>

        <label>Nom :</label>
        <input type="text" name="nom" required>

        <br><br>

        <label>Adresse e-mail :</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Mot de passe :</label>
        <input type="password" name="password" required>

        <br><br>

        <label>Rôle :</label>
        <select name="role" required>
            <option value="utilisateur">Utilisateur</option>
            <option value="critique">Critique</option>
        </select>

        <br><br>

        <button type="submit">S'inscrire</button>

    </form>

</body>
</html>
