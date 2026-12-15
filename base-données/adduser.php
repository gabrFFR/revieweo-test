<?php

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $firstname = trim($_POST['firstname'] ?? '');

    $lastname = trim($_POST['lastname'] ?? '');

    $email = trim($_POST['email'] ?? '');

    $password = $_POST['password'] ?? '';

    $role = $_POST['role'] ?? 'user';

    if (empty($firstname) || empty($lastname) || empty($email) || empty($password)) {

        exit("Veuillez remplir tous les champs.");

    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        exit("Adresse email invalide.");

    }

    if (strlen($password) < 8) {

        exit("Le mot de passe doit contenir au moins 8 caractères.");

    }

    if (!in_array($role, ['user', 'critique'], true)) {

        exit("Rôle non autorisé.");

    }

    $verification = $pdo->prepare(

        "SELECT id FROM users WHERE email = :email"

    );

    $verification->execute([

        'email' => $email

    ]);

    if ($verification->fetch()) {

        exit("Cette adresse email est déjà utilisée.");

    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    $requete = $pdo->prepare(

        "INSERT INTO users (firstname, lastname, email, password, role)

        VALUES (:firstname, :lastname, :email, :password, :role)"

    );

    $requete->execute([

        'firstname' => $firstname,

        'lastname' => $lastname,

        'email' => $email,

        'password' => $password,

        'role' => $role

    ]);

    echo "Inscription réussie !";

} 