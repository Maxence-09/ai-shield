<?php
require_once __DIR__ . '/config.php';
 
$total = $pdo->query('SELECT COUNT(*) FROM requetes')->fetchColumn();
echo "Connexion réussie : $total requêtes en base.<br>";
 
$lignes = $pdo->query('SELECT ip, user_agent, decision FROM requetes')->fetchAll();
foreach ($lignes as $l) {
    echo htmlspecialchars($l['ip'] . ' - ' . $l['user_agent'] . ' - ' . $l['decision']) . '<br>';
}
