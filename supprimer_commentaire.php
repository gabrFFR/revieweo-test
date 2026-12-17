<?php
require_once __DIR__ . '/config.php';

// Vérifier que l'utilisateur est administrateur
if (
    empty($_SESSION['revieweo_user']) ||
    ($_SESSION['revieweo_user']['role'] ?? '') !== 'admin'
) {
    http_response_code(403);
    exit('Accès interdit.');
}

// Accepter uniquement les requêtes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

// Vérifier le jeton de sécurité
$csrf = $_POST['csrf'] ?? '';

if (
    empty($_SESSION['csrf_admin']) ||
    !hash_equals($_SESSION['csrf_admin'], $csrf)
) {
    http_response_code(403);
    exit('Jeton de sécurité invalide.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: admin.php');
    exit;
}

// Supprimer le commentaire
$requete = $pdo->prepare(
    "DELETE FROM commentaire WHERE id = :id"
);

$requete->execute(['id' => $id]);

header('Location: admin.php');
exit;
