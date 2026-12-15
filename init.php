<?php
session_start();

require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Oeuvre.php';
require_once __DIR__ . '/classes/OeuvreManager.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/UserManager.php';

$pdo = Database::getConnection();

$utilisateur = $_SESSION['revieweo_user'] ?? null;