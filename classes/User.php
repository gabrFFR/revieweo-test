<?php

// Représente UN utilisateur (une ligne de la table "user").
class User
{
    // Les 3 rôles du site (écrits en toutes lettres dans la base)
    const ROLE_UTILISATEUR = 'utilisateur';
    const ROLE_CRITIQUE = 'critique';
    const ROLE_ADMIN = 'admin';

    public function __construct(
        private int $id,
        private string $nom,
        private string $prenom,
        private string $email,
        private string $password, // le mot de passe HACHÉ
        private string $role
    ) {}

    // Transforme une ligne de la base en objet User
    public static function fromArray(array $ligne): User
    {
        return new User(
            $ligne['id'],
            $ligne['nom'],
            $ligne['prenom'],
            $ligne['email'],
            $ligne['password'],
            $ligne['role']
        );
    }

    public function getId(): int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }

    // Vérifie le mot de passe tapé avec le hash enregistré en base
    public function verifierMotDePasse(string $motDePasse): bool
    {
        return password_verify($motDePasse, $this->password);
    }
}