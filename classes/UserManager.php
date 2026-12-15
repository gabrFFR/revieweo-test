<?php

// Toutes les requêtes SQL sur la table "user".
class UserManager
{
    public function __construct(private PDO $pdo) {}

    // Ajoute un utilisateur. Le mot de passe est haché avant d'être enregistré.
    public function create(string $pseudo, string $email, string $motDePasse, int $role = User::ROLE_UTILISATEUR): bool
    {
        $query = $this->pdo->prepare(
            'INSERT INTO `user` (pseudo, email, password, role) VALUES (:pseudo, :email, :password, :role)'
        );
        return $query->execute([
            'pseudo' => $pseudo,
            'email' => $email,
            'password' => password_hash($motDePasse, PASSWORD_DEFAULT),
            'role' => $role,
        ]);
    }

    // Cherche un utilisateur par son email (null s'il n'existe pas)
    public function findByEmail(string $email): ?User
    {
        $query = $this->pdo->prepare('SELECT * FROM `user` WHERE email = :email');
        $query->execute(['email' => $email]);
        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        return $ligne ? User::fromArray($ligne) : null;
    }

    // Renvoie l'utilisateur si l'email et le mot de passe sont bons, sinon null
    public function connecter(string $email, string $motDePasse): ?User
    {
        $user = $this->findByEmail($email);

        if ($user !== null && $user->verifierMotDePasse($motDePasse)) {
            return $user;
        }
        return null;
    }
}