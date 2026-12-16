<?php
// journal.php – tableau de bord minimal (dossier ai-shield-admin)
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../ai-shield/config.php';
 
$choix = $_GET['decision'] ?? '';
 
// Compteurs par décision
$stats = $pdo->query(
    'SELECT decision, COUNT(*) AS total FROM requetes GROUP BY decision'
)->fetchAll();
 
// 50 dernières requêtes, filtrées si une décision est choisie
if (in_array($choix, ['autorise', 'challenge', 'bloque'], true)) {
    $stmt = $pdo->prepare(
        'SELECT * FROM requetes WHERE decision = :decision
         ORDER BY cree_le DESC, id DESC LIMIT 50'
    );
    $stmt->execute(['decision' => $choix]);
} else {
    $stmt = $pdo->query('SELECT * FROM requetes ORDER BY cree_le DESC, id DESC LIMIT 50');
}
$lignes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>AI Shield – Journal</title></head>
<body>
    <p>Connecté : <?= htmlspecialchars($_SESSION['utilisateur']) ?> –
   <a href="deconnexion.php">Se déconnecter</a></p>
<h1>AI Shield – Journal des requêtes</h1>
 
<p>
<?php foreach ($stats as $s): ?>
    <strong><?= htmlspecialchars($s['decision']) ?></strong> : <?= (int) $s['total'] ?> &nbsp;
<?php endforeach; ?>
</p>
 
<form method="get">
    <select name="decision">
        <option value="">Toutes</option>
        <option value="autorise">autorise</option>
        <option value="challenge">challenge</option>
        <option value="bloque">bloque</option>
    </select>
    <button>Filtrer</button>
</form>
 
<table border="1" cellpadding="4">
    <tr><th>Date</th><th>IP</th><th>User-Agent</th><th>URL</th><th>Décision</th><th>Couche</th></tr>
    <?php foreach ($lignes as $l): ?>
        <tr>
            <td><?= htmlspecialchars($l['cree_le']) ?></td>
            <td><?= htmlspecialchars($l['ip']) ?></td>
            <td><?= htmlspecialchars($l['user_agent'] ?? '') ?></td>
            <td><?= htmlspecialchars($l['url'] ?? '') ?></td>
            <td><?= htmlspecialchars($l['decision']) ?></td>
            <td><?= htmlspecialchars($l['couche'] ?? '-') ?></td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
