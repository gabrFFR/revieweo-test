<?php
require_once 'config.php';
require_once __DIR__ . '/classes/OeuvreManager.php';
require_once __DIR__ . '/classes/Oeuvre.php';
require_once __DIR__ . '/classes/CommentaireManager.php';

// Il faut être connecté
$idUser = idUtilisateurConnecte();
if ($idUser === null) {
    header('Location: connexion.php');
    exit;
}

// Il faut arriver ici par le formulaire (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$idOeuvre = (int) ($_POST['id_oeuvre'] ?? 0);
$contenu  = trim($_POST['contenu'] ?? '');

// Le film doit exister et le texte être valide (non vide, 1000 caractères max)
$manager = new OeuvreManager($pdo);
if ($manager->findById($idOeuvre) !== null && $contenu !== '' && mb_strlen($contenu) <= 1000) {
    $commentaireManager = new CommentaireManager($pdo);
    $commentaireManager->ajouter($idOeuvre, $idUser, $contenu);
}

// Retour sur la fiche, directement sur la zone des commentaires
header('Location: fiche.php?id=' . $idOeuvre . '#commentaires');
exit;