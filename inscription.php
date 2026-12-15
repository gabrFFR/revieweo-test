<?php
require_once 'init.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $pseudo = trim($_POST["pseudo"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Rôle : critique ou utilisateur (jamais admin)
    if ($_POST["role"] == "critique") {
        $role = User::ROLE_CRITIQUE;
    } else {
        $role = User::ROLE_UTILISATEUR;
    }

    // Vérifier les champs
    if (empty($pseudo) || empty($email) || empty($password)) {
        header("Location: inscription.php?erreur=champs");
        exit();
    }

    $manager = new UserManager($pdo);

    // Vérifier si l'email existe déjà
    if ($manager->findByEmail($email) !== null) {
        header("Location: inscription.php?erreur=email");
        exit();
    }

    // Créer le compte (le mot de passe est haché dans UserManager)
    $manager->create($pseudo, $email, $password, $role);

    header("Location: connexion.php");
    exit();
}

require 'templates/header.php';
?>

<main class="formulaire">
    <h2>Inscription</h2>

    <?php if (isset($_GET['erreur']) && $_GET['erreur'] == 'champs') { ?>
        <div class="alert alert-danger">Veuillez remplir tous les champs.</div>
    <?php } ?>

    <?php if (isset($_GET['erreur']) && $_GET['erreur'] == 'email') { ?>
        <div class="alert alert-danger">Cet email existe déjà.</div>
    <?php } ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Pseudo</label>
            <input type="text" name="pseudo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Adresse e-mail</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Rôle</label>
            <select name="role" class="form-select">
                <option value="utilisateur">Utilisateur</option>
                <option value="critique">Critique</option>
            </select>
        </div>

        <button type="submit" class="btn btn-warning">S'inscrire</button>
    </form>
</main>

<?php require 'templates/footer.php'; ?>