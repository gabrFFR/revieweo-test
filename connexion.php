<?php
require_once 'init.php';

$erreur = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // UserManager cherche l'utilisateur et vérifie le mot de passe
    $manager = new UserManager($pdo);
    $user = $manager->connecter($email, $password);

    if ($user !== null) {
        // Sécurité : nouvel identifiant de session à la connexion
        session_regenerate_id(true);

        // On garde l'id, le pseudo et le rôle pour toutes les pages
        $_SESSION['revieweo_user'] = [
            'id' => $user->getId(),
            'pseudo' => $user->getPseudo(),
            'role' => $user->getRole(),
        ];

        header("Location: index.php");
        exit();
    } else {
        $erreur = "Adresse e-mail ou mot de passe incorrect.";
    }
}

require 'templates/header.php';
?>

<main class="formulaire">
    <h2>Connexion</h2>

    <?php if ($erreur) { ?>
        <div class="alert alert-danger"><?= $erreur ?></div>
    <?php } ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Adresse e-mail</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-warning">Se connecter</button>
    </form>

    <p class="mt-3">Pas encore de compte ? <a href="inscription.php">Inscrivez-vous</a></p>
</main>

<?php require 'templates/footer.php'; ?>