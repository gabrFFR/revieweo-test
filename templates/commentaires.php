<?php
$idOeuvre = (int) ($_GET['id'] ?? 0);

$commentaireManager = new CommentaireManager($pdo);
$commentaires = $commentaireManager->findByOeuvre($idOeuvre);

// Connecté ? (idUtilisateurConnecte() est définie dans config.php)
$estConnecte = idUtilisateurConnecte() !== null;

$peutCommenter = isset($_SESSION['revieweo_user'])
    && in_array($_SESSION['revieweo_user']['role'], ['admin', 'critique']);
?>

<section id="commentaires" class="commentaires">
    <h3>Commentaires (<?= count($commentaires) ?>)</h3>

    <?php if ($peutCommenter) { ?>
        <form action="ajouter_commentaire.php" method="post" class="commentaire-form">
            <input type="hidden" name="id_oeuvre" value="<?= $idOeuvre ?>">

            <div class="commentaire-ligne">
                <div class="commentaire-texte">
                    <label for="contenu">Ton commentaire</label>
                    <textarea name="contenu" id="contenu" rows="5" maxlength="1000" required></textarea>
                </div>
                <fieldset class="note">
                  <legend>Note</legend>
                  <svg class="pot" viewBox="-12 -14 164 196" width="164" height="196" aria-hidden="true">
                    <g class="couche n5 l4"><g transform="translate(38 22)"><use href="#pot-grain"/></g><g transform="translate(55 20)"><use href="#pot-grain"/></g><g transform="translate(72 22)"><use href="#pot-grain"/></g><g transform="translate(88 20)"><use href="#pot-grain"/></g></g>
                    <g class="couche n4 l3"><g transform="translate(29 34)"><use href="#pot-grain"/></g><g transform="translate(46 32)"><use href="#pot-grain"/></g><g transform="translate(63 34)"><use href="#pot-grain"/></g><g transform="translate(80 32)"><use href="#pot-grain"/></g><g transform="translate(96 34)"><use href="#pot-grain"/></g></g>
                    <g class="couche n4 l2"><g transform="translate(20 46)"><use href="#pot-grain"/></g><g transform="translate(37 44)"><use href="#pot-grain"/></g><g transform="translate(54 46)"><use href="#pot-grain"/></g><g transform="translate(71 44)"><use href="#pot-grain"/></g><g transform="translate(88 46)"><use href="#pot-grain"/></g><g transform="translate(104 44)"><use href="#pot-grain"/></g></g>
                    <g class="couche n3"><g transform="translate(12 58)"><use href="#pot-grain"/></g><g transform="translate(46 58)"><use href="#pot-grain"/></g><g transform="translate(80 58)"><use href="#pot-grain"/></g><g transform="translate(110 58)"><use href="#pot-grain"/></g></g>
                    <g class="couche n2"><g transform="translate(29 56)"><use href="#pot-grain"/></g><g transform="translate(63 56)"><use href="#pot-grain"/></g><g transform="translate(97 56)"><use href="#pot-grain"/></g></g>
                    <use href="#pot-carton"/>
                    <g class="couche n5 tombe"><g transform="translate(-6 162)"><use href="#pot-grain"/></g><g transform="translate(10 160)"><use href="#pot-grain"/></g><g transform="translate(114 161)"><use href="#pot-grain"/></g></g>
                  </svg>
                  <div class="choix">
                    <?php for ($i = 1; $i <= 5; $i++) { ?>
                      <label><input type="radio" name="note" value="<?= $i ?>"><span><?= $i ?></span></label>
                    <?php } ?>
                  </div>
                </fieldset>
            </div>

            <button type="submit">Publier</button>
        </form>
    <?php } elseif (!$estConnecte) { ?>
        <p><a href="connexion.php">Connecte-toi</a> pour écrire un commentaire.</p>
    <?php } else { ?>
        <p>Seuls les critiques et les administrateurs peuvent écrire des commentaires.</p>
    <?php } ?>

    <?php if (empty($commentaires)) { ?>
        <p>Aucun commentaire pour l'instant. Sois le premier !</p>
    <?php } ?>

    <?php if ($estConnecte) { ?>
        <?php foreach ($commentaires as $commentaire) { ?>
            <div class="commentaire">
                <p class="commentaire-auteur">
                   <?= htmlspecialchars($commentaire['prenom']) ?>
                   · <?= date('d/m/Y H:i', strtotime($commentaire['date_creation'])) ?>
                </p>

                <?php if ($commentaire['note'] !== null) { ?>
                    <p class="commentaire-note" aria-label="Note : <?= (int) $commentaire['note'] ?> sur 5">
                        <?= str_repeat('🍿', (int) $commentaire['note']) ?>
                        <?= (int) $commentaire['note'] ?>/5
                    </p>
                <?php } ?>

                <p><?= nl2br(htmlspecialchars($commentaire['contenu'])) ?></p>
            </div>
        <?php } ?>

    <?php } elseif (!empty($commentaires)) { ?>

        <p>
            Connecte-toi pour lire les <?= count($commentaires) ?> commentaire(s).
        </p>
    <?php } ?>
</section>