<?php

$host = "mysql";
$dbname = "skillhub_db";
$user = "root";
$password = "root";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );


} catch (PDOException $e) {

    die("Erreur de connexion : " . $e->getMessage());

}