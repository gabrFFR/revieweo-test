<?php

// Représente UN utilisateur (une ligne de la table "user").
class User
{
    // Les 3 rôles du site
    const ROLE_UTILISATEUR = 1;
    const ROLE_CRITIQUE = 2;
    const ROLE_ADMIN = 3;

    public function __construct(
        private int $id,
        private string $pseudo,
        private string $email,
        private string $password, // le mot de passe HACHÉ
        private int $role
    ) {}

    public static function fromArray(array $ligne): User
    {
        return new User($ligne['id'], $ligne['pseudo'], $ligne['email'], $ligne['password'], $ligne['role']);
    }

    public function getId(): int { return $this->id; }
    public function getPseudo(): string { return $this->pseudo; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): int { return $this->role; }

    // Vérifie le mot de passe tapé avec le hash enregistré en base
    public function verifierMotDePasse(string $motDePasse): bool
    {
        return password_verify($motDePasse, $this->password);
    }
}