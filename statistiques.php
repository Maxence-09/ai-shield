<?php
// statistiques.php – graphique du trafic sur 7 jours et blocages par couche
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../ai-shield/config.php';
 
// Les 7 derniers jours, du plus ancien au plus récent
$jours = [];
for ($i = 6; $i >= 0; $i--) {
    $jours[] = date('Y-m-d', strtotime("-$i day"));
}
 
// Une série de 7 zéros par décision, remplie avec les résultats SQL
$series = [
    'autorise'  => array_fill_keys($jours, 0),
    'challenge' => array_fill_keys($jours, 0),
    'bloque'    => array_fill_keys($jours, 0),
];
$lignes = $pdo->query(
    'SELECT DATE(cree_le) AS jour, decision, COUNT(*) AS total
     FROM requetes
     WHERE cree_le >= CURDATE() - INTERVAL 6 DAY
     GROUP BY jour, decision'
)->fetchAll();
foreach ($lignes as $l) {
    if (isset($series[$l['decision']][$l['jour']])) {
        $series[$l['decision']][$l['jour']] = (int) $l['total'];
    }
}
 
$couches = $pdo->query(
    "SELECT couche, COUNT(*) AS total FROM requetes
     WHERE decision = 'bloque' AND cree_le >= CURDATE() - INTERVAL 6 DAY
     GROUP BY couche ORDER BY total DESC"
)->fetchAll();
 
$donnees = [
    'jours'     => array_map(fn($j) => date('d/m', strtotime($j)), $jours),
    'autorise'  => array_values($series['autorise']),
    'challenge' => array_values($series['challenge']),
    'bloque'    => array_values($series['bloque']),
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>AI Shield – Statistiques</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
</head>
<body>
<?php require __DIR__ . '/menu.php'; ?>
<h1>Trafic des 7 derniers jours</h1>
 
<div style="width: 800px; height: 400px;">
    <canvas id="graphique"></canvas>
</div>
 
<h2>Blocages par couche (7 jours)</h2>
<table border="1" cellpadding="4">
    <tr><th>Couche</th><th>Requêtes bloquées</th></tr>
    <?php foreach ($couches as $c): ?>
        <tr><td><?= htmlspecialchars($c['couche'] ?? '-') ?></td><td><?= (int) $c['total'] ?></td></tr>
    <?php endforeach; ?>
</table>
 
<script>
const donnees = <?= json_encode($donnees, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
new Chart(document.getElementById('graphique'), {
    type: 'bar',
    data: {
        labels: donnees.jours,
        datasets: [
            { label: 'Autorisées', data: donnees.autorise, backgroundColor: '#4caf50' },
            { label: 'Challenge',  data: donnees.challenge, backgroundColor: '#ff9800' },
            { label: 'Bloquées',   data: donnees.bloque,   backgroundColor: '#e53935' },
        ],
    },
    options: { scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true } } },
});
</script>
</body>
</html>