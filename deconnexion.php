<?php

session_start();

// Supprime toutes les données de session
$_SESSION = [];

// Détruit la session
session_destroy();

// Retour à la page d'accueil
header('Location: index.php');
exit;