<?php
// config.php – connexion à la base (ne jamais publier ce fichier)
$pdo = new PDO(
    'mysql:host=localhost;dbname=ai_shield;charset=utf8mb4',
    'root',            // jamais root
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
