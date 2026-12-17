<?php
require_once __DIR__ . '/config.php';

// Vérifier que l'utilisateur est connecté et administrateur
if (
    !isset($_SESSION['revieweo_user']) ||
    $_SESSION['revieweo_user']['role'] !== 'admin'
) {
    header('Location: connexion.php');
    exit;
}

// Créer un token de sécurité pour les suppressions
if (!isset($_SESSION['csrf_admin'])) {
    $_SESSION['csrf_admin'] = bin2hex(random_bytes(32));
}

// Récupérer la recherche
$recherche = trim($_GET['q'] ?? '');

// Récupérer le nombre total de commentaires
$stmtTotal = $pdo->query("SELECT COUNT(*) FROM commentaire");
$totalCommentaires = (int) $stmtTotal->fetchColumn();

// Préparer la requête des commentaires
$sql = "
    SELECT
        c.id,
        c.id_user,
        c.id_oeuvre,
        c.contenu,
        c.date_creation,
        u.prenom,
        u.nom,
        o.titre
    FROM commentaire c
    INNER JOIN `user` u ON u.id = c.id_user
    INNER JOIN oeuvre o ON o.id = c.id_oeuvre
";

$params = [];

// Ajouter la recherche si nécessaire
if ($recherche !== '') {
    $sql .= "
        WHERE c.contenu LIKE :contenu
        OR u.prenom LIKE :prenom
        OR u.nom LIKE :nom
        OR o.titre LIKE :titre
        OR CAST(c.id AS CHAR) = :id_commentaire
        OR CAST(c.id_user AS CHAR) = :id_user
    ";

    $mot = '%' . $recherche . '%';

    $params = [
        'contenu' => $mot,
        'prenom' => $mot,
        'nom' => $mot,
        'titre' => $mot,
        'id_commentaire' => $recherche,
        'id_user' => $recherche
    ];
}

// Trier les commentaires du plus récent au plus ancien
$sql .= " ORDER BY c.date_creation DESC, c.id DESC";

// Exécuter la requête
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$commentaires = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fonction pour sécuriser l'affichage HTML
function securiser($valeur) {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administration - REVIEWEO</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">
</head>

<body>

<header class="admin-header">
    <div class="admin-header-content">
        <h1>REVIEWEO</h1>

        <div class="admin-header-right">
            <span>
                Connecté en tant que
                <?= securiser($_SESSION['revieweo_user']['prenom']) ?>
            </span>

            <a href="index.php" class="btn-retour">
                Retour au site
            </a>
        </div>
    </div>
</header>

<main class="admin-container">

    <section class="admin-intro">
        <h2>Tableau de bord administrateur</h2>
        <p>Gérez les commentaires publiés sur REVIEWEO.</p>
    </section>

    <section class="admin-stats">

        <div class="admin-stat-card">
            <h3>Commentaires enregistrés</h3>

            <p class="admin-stat-number">
                <?= $totalCommentaires ?>
            </p>
        </div>

        <div class="admin-stat-card">
            <h3>Résultats affichés</h3>

            <p class="admin-stat-number">
                <?= count($commentaires) ?>
            </p>
        </div>

    </section>

    <section class="admin-comments">

        <div class="admin-section-title">
            <h2>Gestion des commentaires</h2>
        </div>

        
        <?php if (count($commentaires) === 0) { ?>

            <div class="admin-no-results">
                <p>Aucun commentaire trouvé.</p>
            </div>

        <?php } else { ?>

            <div class="admin-table-container">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Utilisateur</th>
                            <th>Œuvre</th>
                            <th>Commentaire</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($commentaires as $commentaire) { ?>

                            <tr>

                                <td>
                                    #<?= securiser($commentaire['id']) ?>
                                </td>

                                <td>
                                    <?= securiser($commentaire['prenom']) ?>
                                    <?= securiser($commentaire['nom']) ?>

                                    <small>
                                        ID utilisateur :
                                        <?= securiser($commentaire['id_user']) ?>
                                    </small>
                                </td>

                                <td>
                                    <?= securiser($commentaire['titre']) ?>
                                </td>

                                <td class="admin-comment-content">
                                    <?= nl2br(securiser($commentaire['contenu'])) ?>
                                </td>

                                <td>
                                    <?= securiser($commentaire['date_creation']) ?>
                                </td>

                                <td>

                                    <form
                                        method="POST"
                                        action="supprimer_commentaire.php"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce commentaire ?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= securiser($commentaire['id']) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="csrf"
                                            value="<?= securiser($_SESSION['csrf_admin']) ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn-delete"
                                        >
                                            Supprimer
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        <?php } ?>

    </section>

</main>

</body>
</html>