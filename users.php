<?php

require_once 'config.php';

// Récupérer tous les utilisateurs
$requete = $pdo->query("SELECT id, password FROM `users`");
$utilisateurs = $requete->fetchAll();

// Transformer chaque mot de passe
foreach ($utilisateurs as $utilisateur) {

    $motDePasseHache = password_hash(
        $utilisateur['password'],
        PASSWORD_DEFAULT
    );

    $miseAJour = $pdo->prepare(
        "UPDATE `users` SET password = :password WHERE id = :id"
    );

    $miseAJour->execute([
        'password' => $motDePasseHache,
        'id' => $utilisateur['id']
    ]);
}

echo "Tous les mots de passe ont été sécurisés !";

?>
