<?php

use Dom\Mysql;

$host = "localhost";
$dbname= "gestion_film";
$username= "root";
$password= "";

try{
    $pdo= new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}catch(PDOException $e){
    die("Erreur : impossible de se conencter a la base de données.");
}
?>