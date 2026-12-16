<?php
require_once 'config.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['password'] ?? '';

    // Recherche de l'utilisateur dans la table "user"
    $requete = $pdo->prepare("SELECT * FROM `user` WHERE email = :email");
    $requete->execute(['email' => $email]);
    $user = $requete->fetch(PDO::FETCH_ASSOC);

    // Vérification du mot de passe (il doit avoir été enregistré avec password_hash)
    if ($user && password_verify($motDePasse, $user['password'])) {

        // On garde en session les infos utiles (jamais le mot de passe)
        $_SESSION['revieweo_user'] = [
            'id'     => (int) $user['id'],
            'prenom' => $user['prenom'],
            'nom'    => $user['nom'],
            'email'  => $user['email'],
            'role'   => $user['role'],
        ];

        header('Location: index.php');
        exit;
    }

    $erreur = "Adresse e-mail ou mot de passe incorrect.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>
<body>

    <h1>Connexion</h1>

    <?php if ($erreur !== '') { ?>
        <p style="color:red;"><?= htmlspecialchars($erreur) ?></p>
    <?php } ?>

    <form method="POST" action="connexion.php">

        <label for="email">Adresse e-mail :</label>
        <input type="email" id="email" name="email" required>

        <br><br>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>

        <br><br>

        <button type="submit">Se connecter</button>

    </form>

</body>
</html>