
<?php

session_start();
require_once 'config.php';

// Vérifier que le formulaire a été envoyé
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupérer les informations du formulaire
    $email = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    // Vérifier que les champs ne sont pas vides
    if (empty($email) || empty($mot_de_passe)) {
        header("Location: connexion.php?erreur=champs");
        exit();
    }

    // Rechercher l'utilisateur dans la base de données
    $sql = "SELECT * FROM utilisateurs WHERE email = :email";

    $requete = $pdo->prepare($sql);
    $requete->execute([
        'email' => $email
    ]);

    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    // Vérifier l'existence de l'utilisateur et son mot de passe
    if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {

        // Créer la session
        session_regenerate_id(true);

        $_SESSION['utilisateur'] = $utilisateur['email'];
        $_SESSION['id'] = $utilisateur['id'];

        // Redirection après connexion
        header("Location: accueil.php");
        exit();

    } else {

        // Identifiants incorrects
        header("Location: connexion.php?erreur=identifiants");
        exit();
    }

} else {

    // Empêcher l'accès direct au traitement
    header("Location: connexion.php");
    exit();
}

?>
