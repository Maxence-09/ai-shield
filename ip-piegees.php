<?php
// ip-piegees.php – liste des IP prises au piège (dossier ai-shield-admin)
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../ai-shield/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    verifierCsrf();
    $stmt = $pdo->prepare('DELETE FROM ip_piegees WHERE id = :id');
    $stmt->execute(['id' => (int) $_POST['id']]);
    header('Location: ip-piegees.php');
    exit;
}

$lignes = $pdo->query('SELECT * FROM ip_piegees ORDER BY piege_le DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>AI Shield – IP piégées</title></head>
<body>
<?php require __DIR__ . '/menu.php'; ?>
<h1>IP prises au pot de miel</h1>
<p><?= count($lignes) ?> IP bloquée(s) pour 24 heures.</p>
<table border="1" cellpadding="4">
    <tr><th>Date</th><th>IP</th><th>User-Agent</th><th>Action</th></tr>
    <?php foreach ($lignes as $l): ?>
        <tr>
            <td><?= htmlspecialchars($l['piege_le']) ?></td>
            <td><?= htmlspecialchars($l['ip']) ?></td>
            <td><?= htmlspecialchars($l['user_agent'] ?? '') ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                    <input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
                    <button>Libérer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>