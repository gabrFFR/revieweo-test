<?php
$idOeuvre = (int) ($_GET['id'] ?? 0);

$commentaireManager = new CommentaireManager($pdo);
$commentaires = $commentaireManager->findByOeuvre($idOeuvre);

// Connecté ? (idUtilisateurConnecte() est définie dans config.php)
$estConnecte = idUtilisateurConnecte() !== null;
?>

<section id="commentaires" class="commentaires">
    <h3>Commentaires (<?= count($commentaires) ?>)</h3>

    <?php if ($estConnecte) { ?>
        <form action="ajouter_commentaire.php" method="post" class="commentaire-form">
            <input type="hidden" name="id_oeuvre" value="<?= $idOeuvre ?>">

            <label for="contenu">Ton commentaire</label>
            <textarea name="contenu" id="contenu" rows="3" maxlength="1000" required></textarea>

            <button type="submit">Publier</button>
        </form>
    <?php } else { ?>
        <p><a href="connexion.php">Connecte-toi</a> pour écrire un commentaire.</p>
    <?php } ?>

    <?php if (empty($commentaires)) { ?>
        <p>Aucun commentaire pour l'instant. Sois le premier !</p>
    <?php } ?>

    <?php foreach ($commentaires as $commentaire) { ?>
        <div class="commentaire">
            <p class="commentaire-auteur">
                <?= htmlspecialchars($commentaire['prenom']) ?>
                · <?= date('d/m/Y H:i', strtotime($commentaire['date_creation'])) ?>
            </p>
            <p><?= nl2br(htmlspecialchars($commentaire['contenu'])) ?></p>
        </div>
    <?php } ?>
</section>