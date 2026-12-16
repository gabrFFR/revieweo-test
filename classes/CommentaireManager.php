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
            "SELECT c.contenu, c.date_creation, u.prenom
             FROM commentaire c
             JOIN `user` u ON u.id = c.id_user
             WHERE c.id_oeuvre = ?
             ORDER BY c.date_creation DESC, c.id DESC"
        );
        $requete->execute([$idOeuvre]);
        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouter(int $idOeuvre, int $idUser, string $contenu): void
    {
        $requete = $this->pdo->prepare(
            "INSERT INTO commentaire (id_oeuvre, id_user, contenu) VALUES (?, ?, ?)"
        );
        $requete->execute([$idOeuvre, $idUser, $contenu]);
    }
}