<?php
require_once 'config.php';
require_once __DIR__ . '/classes/OeuvreManager.php';
require_once __DIR__ . '/classes/Oeuvre.php';
require_once __DIR__ . '/classes/CommentaireManager.php';


// Vérifier que l'utilisateur est connecté
$idUser = idUtilisateurConnecte();

if ($idUser === null) {
    header('Location: connexion.php');
    exit;
}

// Vérifier que son rôle permet de commenter
$role = $_SESSION['revieweo_user']['role'] ?? '';

if (!in_array($role, ['admin', 'critique'], true)) {
    header('Location: index.php');
    exit;
}


// Il faut arriver ici par le formulaire (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$idOeuvre = (int) ($_POST['id_oeuvre'] ?? 0);
$contenu  = trim($_POST['contenu'] ?? '');

// La note doit être entre 1 et 5, sinon on enregistre "pas de note"
$note = (int) ($_POST['note'] ?? 0);
if ($note < 1 || $note > 5) {
    $note = null;
}

// Le film doit exister et le texte être valide (non vide, 1000 caractères max)
$manager = new OeuvreManager($pdo);
if ($manager->findById($idOeuvre) !== null && $contenu !== '' && mb_strlen($contenu) <= 1000) {
    $commentaireManager = new CommentaireManager($pdo);
    $commentaireManager->ajouter($idOeuvre, $idUser, $contenu, $note);
}

// Retour sur la fiche, directement sur la zone des commentaires
header('Location: fiche.php?id=' . $idOeuvre . '#commentaires');
exit;