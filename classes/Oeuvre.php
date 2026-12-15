<?php

// Représente UN film ou UNE série (une ligne de la table "oeuvre").
class Oeuvre
{
    public function __construct(
        private int $id,
        private string $titre,
        private string $type,
        private ?string $dateSortie,
        private ?string $resume,
        private ?string $affiche
    ) {}

    // Crée un objet Oeuvre à partir d'une ligne renvoyée par PDO
    public static function fromArray(array $ligne): Oeuvre
    {
        return new Oeuvre(
            $ligne['id'],
            $ligne['titre'],
            $ligne['type'],
            $ligne['date_sortie'],
            $ligne['resume'],
            $ligne['affiche']
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getResume(): ?string
    {
        return $this->resume;
    }

    public function isFilm(): bool
    {
        return $this->type === 'film';
    }

    // Chemin de l'image : soit un fichier du dossier affiches/, soit un lien complet
    public function getAffiche(): string
    {
        if ($this->affiche === null) {
            return 'affiches/default.jpg';
        }
        if (str_starts_with($this->affiche, 'http')) {
            return $this->affiche;
        }
        return 'affiches/' . $this->affiche;
    }

    // Date au format français : "7 janvier 1998"
    public function getDateFr(): string
    {
        if ($this->dateSortie === null) {
            return '';
        }

        $mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
                 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

        $date = new DateTime($this->dateSortie);
        $jour = (int) $date->format('j');

        if ($jour === 1) {
            $jour = '1er';
        }

        return $jour . ' ' . $mois[$date->format('n') - 1] . ' ' . $date->format('Y');
    }
}