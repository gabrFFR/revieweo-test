<?php

// Gère la connexion à la base de données.
// On ne crée la connexion qu'une seule fois, puis on la réutilise.
class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO(
                'mysql:host=localhost;dbname=revieweo;charset=utf8mb4',
                'root', // utilisateur WAMP par défaut
                ''      // mot de passe WAMP par défaut (vide)
            );
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$pdo;
    }
}