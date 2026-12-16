<?php
// article.php – un article de démonstration
$id = (int) ($_GET['id'] ?? 1);
?>
<h1>Article n° <?= $id ?></h1>
<p>Contenu de démonstration que les robots IA aimeraient récupérer.</p>
<p><a href="/ai-shield/articles.php">Retour aux articles</a></p>
