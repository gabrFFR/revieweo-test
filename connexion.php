<?php
require_once 'config.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['password'] ?? '';

    $requete = $pdo->prepare("SELECT * FROM `user` WHERE email = :email");
    $requete->execute(['email' => $email]);
    $user = $requete->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($motDePasse, $user['password'])) {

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

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #02030d;
            color: white;
            font-family: Arial, sans-serif;
        }

        header {
            background: #040615;
            border-bottom: 2px solid #ff2d55;
            padding: 15px 30px;
        }

        .navbar {
            display: flex;
            align-items: center;
        }

        .logo {
            color: #ffc107;
            text-decoration: none;
            font-size: 2rem;
            font-weight: bold;
        }

        .container {
            min-height: calc(100vh - 80px);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .formulaire {
            width: 400px;
        }

        .formulaire h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .formulaire label {
            display: block;
            margin-bottom: 5px;
        }

        .formulaire input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
        }

        .formulaire button {
            width: 100%;
            padding: 10px;
            background: #ffc107;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }

        .erreur {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>

</head>
<body>

<header>
    <div class="navbar">
        <a href="index.php" class="logo">🍿 REVIEWEO</a>
    </div>
</header>

<div class="container">

    <div class="formulaire">

        <h1>Connexion</h1>

        <?php if ($erreur !== '') { ?>
            <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
        <?php } ?>

        <form method="POST" action="connexion.php">

            <label for="email">Adresse e-mail :</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Se connecter</button>

        </form>

    </div>

</div>

</body>
</html>