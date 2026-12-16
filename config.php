<?php

// Démarre la session une seule fois pour tout le site
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$dbname = "revieweo";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur : impossible de se connecter à la base de données.");
}

$utilisateur = $_SESSION['revieweo_user'] ?? null;

// Retourne l'id de l'utilisateur connecté, ou null s'il n'est pas connecté.
// (Elle accepte plusieurs formes de session pour éviter les erreurs.)
function idUtilisateurConnecte(): ?int
{
    $u = $_SESSION['revieweo_user'] ?? null;

    if (is_array($u)) {
        return isset($u['id']) ? (int) $u['id'] : null;
    }
    if (is_object($u) && method_exists($u, 'getId')) {
        return (int) $u->getId();
    }
    if (is_numeric($u)) {
        return (int) $u;
    }
    return null;
}