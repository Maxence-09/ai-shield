<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../ai-shield/config.php';
 
$message = '';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();
    $action = $_POST['action'] ?? '';
 
    if ($action === 'ajouter') {
        $nom = trim($_POST['user_agent'] ?? '');
        $commentaire = trim($_POST['commentaire'] ?? '');
 
        if (mb_strlen($nom) < 4 || mb_strlen($nom) > 100) {
            $message = 'Le nom doit contenir entre 4 et 100 caractères.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO liste_blanche (user_agent, commentaire) VALUES (:ua, :commentaire)'
                );
                $stmt->execute(['ua' => $nom, 'commentaire' => mb_substr($commentaire, 0, 255)]);
                $message = 'Ajouté à la liste blanche.';
            } catch (PDOException $e) {
                // 23000 : la colonne user_agent est UNIQUE, le nom existe déjà
                $message = $e->getCode() === '23000' ? 'Ce nom est déjà dans la liste.' : 'Erreur lors de l\'ajout.';
            }
        }
    } elseif ($action === 'supprimer') {
        $stmt = $pdo->prepare('DELETE FROM liste_blanche WHERE id = :id');
        $stmt->execute(['id' => (int) ($_POST['id'] ?? 0)]);
        $message = 'Supprimé de la liste blanche.';
    }
}
 
$lignes = $pdo->query('SELECT * FROM liste_blanche ORDER BY user_agent')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>AI Shield – Liste blanche</title></head>
<body>
<?php require __DIR__ . '/menu.php'; ?>
<h1>Liste blanche</h1>
<p>Les User-Agents de cette liste ne sont pas soumis à la limitation de débit (couche 3).</p>
 
<?php if ($message !== ''): ?>
    <p><strong><?= htmlspecialchars($message) ?></strong></p>
<?php endif; ?>
 
<table border="1" cellpadding="4">
    <tr><th>User-Agent</th><th>Commentaire</th><th>Action</th></tr>
    <?php foreach ($lignes as $l): ?>
        <tr>
            <td><?= htmlspecialchars($l['user_agent']) ?></td>
            <td><?= htmlspecialchars($l['commentaire'] ?? '') ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
                    <button>Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
 
<h2>Ajouter</h2>
<form method="post">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <input type="hidden" name="action" value="ajouter">
    <p><label>Nom dans le User-Agent<br><input name="user_agent" required></label></p>
    <p><label>Commentaire<br><input name="commentaire"></label></p>
    <button>Ajouter</button>
</form>
</body>
</html>
