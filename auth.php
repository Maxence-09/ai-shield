<?php
// auth.php – version 2 : session obligatoire + jeton anti-CSRF
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

if (empty($_SESSION['utilisateur'])) {
    header('Location: connexion.php');
    exit;
}

// Jeton secret, créé une fois par session, à mettre dans chaque formulaire POST
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function verifierCsrf(): void
{
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Requête refusée : jeton de sécurité invalide.');
    }
}