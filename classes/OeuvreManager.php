<?php

// Toutes les requêtes SQL sur la table "oeuvre".
class OeuvreManager
{
    public function __construct(private PDO $pdo)
    {
    }

    // Tous les films OU toutes les séries
    public function findByType(string $type): array
    {
        $query = $this->pdo->prepare('SELECT * FROM oeuvre WHERE type = :type ORDER BY id');
        $query->execute(['type' => $type]);

        $oeuvres = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $oeuvres[] = Oeuvre::fromArray($ligne);
        }
        return $oeuvres;
    }

    // Une seule oeuvre par son id (null si elle n'existe pas)
    public function findById(int $id): ?Oeuvre
    {
        $query = $this->pdo->prepare('SELECT * FROM oeuvre WHERE id = :id');
        $query->execute(['id' => $id]);
        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        if ($ligne) {
            return Oeuvre::fromArray($ligne);
        }
        return null;
    }
}