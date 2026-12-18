<?php

// Paramètres de connexion à la base de données
$host = '127.0.0.1';
$port = '8889';
$dbname = 'revogue_final';
$user = 'root';
$password = 'root';

// Connexion à MySQL avec PDO
$pdo = new PDO(
    "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
    $user,
    $password,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]
);