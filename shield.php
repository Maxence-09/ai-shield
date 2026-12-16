<?php
// shield.php – filtre principal : couches 2, 3 et 4, liste blanche et journalisation
require_once __DIR__ . '/config.php';

const LIMITE_PAR_MINUTE = 30;
const URL_PIEGE = '/ai-shield/piege-cache.php';

$robots = ['GPTBot', 'ClaudeBot', 'CCBot', 'PerplexityBot', 'Bytespider'];
$ip  = $_SERVER['REMOTE_ADDR'] ?? '';
$ua  = $_SERVER['HTTP_USER_AGENT'] ?? '';
$url = $_SERVER['REQUEST_URI'] ?? '';

function journaliser(PDO $pdo, string $ip, string $ua, string $url, string $decision, ?string $couche): void
{
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO requetes (ip, user_agent, url, decision, couche)
             VALUES (:ip, :ua, :url, :decision, :couche)'
        );
        $stmt->execute([
            'ip'       => $ip,
            'ua'       => mb_substr($ua, 0, 255),
            'url'      => mb_substr($url, 0, 255),
            'decision' => $decision,
            'couche'   => $couche,
        ]);
    } catch (PDOException $e) {
        error_log('AI Shield : journalisation impossible – ' . $e->getMessage());
    }
}

function bloquer(PDO $pdo, string $ip, string $ua, string $url, string $couche, int $code, string $message): void
{
    journaliser($pdo, $ip, $ua, $url, 'bloque', $couche);
    header('X-AI-Shield: bloque');
    http_response_code($code);
    exit($message);
}

function nombreRequetesRecentes(PDO $pdo, string $ip): int
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM requetes
         WHERE ip = :ip AND cree_le >= NOW() - INTERVAL 1 MINUTE'
    );
    $stmt->execute(['ip' => $ip]);
    return (int) $stmt->fetchColumn();
}

function estPiegee(PDO $pdo, string $ip): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM ip_piegees
         WHERE ip = :ip AND piege_le >= NOW() - INTERVAL 24 HOUR'
    );
    $stmt->execute(['ip' => $ip]);
    return (int) $stmt->fetchColumn() > 0;
}

function pieger(PDO $pdo, string $ip, string $ua): void
{
    $stmt = $pdo->prepare('INSERT INTO ip_piegees (ip, user_agent) VALUES (:ip, :ua)');
    $stmt->execute(['ip' => $ip, 'ua' => mb_substr($ua, 0, 255)]);
}

function estListeBlanche(PDO $pdo, string $ua): bool
{
    $noms = $pdo->query('SELECT user_agent FROM liste_blanche')->fetchAll(PDO::FETCH_COLUMN);
    foreach ($noms as $nom) {
        if (stripos($ua, $nom) !== false) {
            return true;
        }
    }
    return false;
}

// Couche 2 – User-Agent
if ($ua === '') {
    bloquer($pdo, $ip, $ua, $url, 'user-agent-vide', 403, 'Accès refusé : User-Agent absent.');
}
foreach ($robots as $robot) {
    if (stripos($ua, $robot) !== false) {
        bloquer($pdo, $ip, $ua, $url, 'user-agent', 403, 'Accès refusé : robot IA détecté.');
    }
}

// Couche 4 – pot de miel
if (estPiegee($pdo, $ip)) {
    bloquer($pdo, $ip, $ua, $url, 'pot-de-miel', 403, 'Accès refusé : comportement de robot détecté.');
}
if (parse_url($url, PHP_URL_PATH) === URL_PIEGE) {
    pieger($pdo, $ip, $ua);
    bloquer($pdo, $ip, $ua, $url, 'pot-de-miel', 403, 'Accès refusé : comportement de robot détecté.');
}

// Liste blanche – les moteurs de recherche ne sont pas limités
if (estListeBlanche($pdo, $ua)) {
    journaliser($pdo, $ip, $ua, $url, 'autorise', 'liste-blanche');
    header('X-AI-Shield: autorise');
    return;
}

// Couche 3 – limitation de débit
if (nombreRequetesRecentes($pdo, $ip) >= LIMITE_PAR_MINUTE) {
    header('Retry-After: 60');
    bloquer($pdo, $ip, $ua, $url, 'debit', 429, 'Trop de requêtes : réessayez dans une minute.');
}

journaliser($pdo, $ip, $ua, $url, 'autorise', null);
header('X-AI-Shield: autorise');