<?php
// connexion.php – formulaire de connexion au tableau de bord
require_once __DIR__ . '/../ai-shield/config.php';
 
session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict']);
session_start();
 
const MAX_TENTATIVES = 5;      // échecs autorisés...
const FENETRE_MINUTES = 15;    // ...sur cette durée
 
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$erreur = '';
 
// Nombre d'échecs récents pour cette IP
$stmt = $pdo->prepare(
    'SELECT COUNT(*) FROM tentatives_connexion
     WHERE ip = :ip AND tente_le >= NOW() - INTERVAL ' . FENETRE_MINUTES . ' MINUTE'
);
$stmt->execute(['ip' => $ip]);
$echecs = (int) $stmt->fetchColumn();
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['identifiant'] ?? '');
    $motDePasse  = $_POST['mot_de_passe'] ?? '';
 
    if ($echecs >= MAX_TENTATIVES) {
        $erreur = 'Trop de tentatives. Réessayez dans ' . FENETRE_MINUTES . ' minutes.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE identifiant = :identifiant');
        $stmt->execute(['identifiant' => $identifiant]);
        $utilisateur = $stmt->fetch();
 echo $utilisateur['mot_de_passe'];
 echo $motDePasse;
        if ($utilisateur && $motDePasse == $utilisateur['mot_de_passe']) {
            session_regenerate_id(true);   // nouvel identifiant de session après connexion
            $_SESSION['utilisateur'] = $utilisateur['identifiant'];
            header('Location: journal.php');
            exit;
        }
 
        // Échec : on l'enregistre et on ne dit pas ce qui est faux
        $stmt = $pdo->prepare('INSERT INTO tentatives_connexion (ip, identifiant) VALUES (:ip, :identifiant)');
        $stmt->execute(['ip' => $ip, 'identifiant' => mb_substr($identifiant, 0, 50)]);
        sleep(1);
        $erreur = 'Identifiant ou mot de passe incorrect.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>AI Shield – Connexion</title></head>
<body>
<h1>AI Shield – Connexion</h1>
 
<?php if ($erreur !== ''): ?>
    <p style="color: red"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>
 
<form method="post">
    <p><label>Identifiant<br><input name="identifiant" required></label></p>
    <p><label>Mot de passe<br><input type="password" name="mot_de_passe" required></label></p>
    <button>Se connecter</button>
</form>
</body>
</html>
