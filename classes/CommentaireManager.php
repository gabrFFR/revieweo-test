<?php

class CommentaireManager
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByOeuvre(int $idOeuvre): array
    {
        $requete = $this->pdo->prepare(
            "SELECT c.contenu, c.note, c.date_creation, u.prenom
             FROM commentaire c
             JOIN `user` u ON u.id = c.id_user
             WHERE c.id_oeuvre = ?
             ORDER BY c.date_creation DESC, c.id DESC"
        );
        $requete->execute([$idOeuvre]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouter(int $idOeuvre, int $idUser, string $contenu, ?int $note = null): void
    {
        // Vérifie le rôle de l'utilisateur
        $requete = $this->pdo->prepare(
            "SELECT role FROM `user` WHERE id = ?"
        );
        $requete->execute([$idUser]);

        $user = $requete->fetch(PDO::FETCH_ASSOC);

        if (!$user || !in_array($user['role'], ['admin', 'critique'])) {
            return;
        }

        $requete = $this->pdo->prepare(
            "INSERT INTO commentaire (id_oeuvre, id_user, contenu, note)
             VALUES (?, ?, ?, ?)"
        );

        $requete->execute([$idOeuvre, $idUser, $contenu, $note]);
    }

    public function findAll(): array
    {
        $requete = $this->pdo->prepare(
            "SELECT c.id, c.contenu, c.note, c.date_creation, u.prenom, u.nom, o.titre
             FROM commentaire c
             JOIN `user` u ON u.id = c.id_user
             JOIN oeuvre o ON o.id = c.id_oeuvre
             ORDER BY c.date_creation DESC"
        );

        $requete->execute();
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function supprimer(int $idCommentaire): void
    {
        $requete = $this->pdo->prepare(
            "DELETE FROM commentaire WHERE id = ?"
        );
        $requete->execute([$idCommentaire]);
    }
}