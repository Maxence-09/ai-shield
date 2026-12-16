<?php // menu.php – barre de navigation commune, incluse après <body> ?>
<nav style="padding: 8px; background: #4a4a4a;">
    <a style="color: #fff" href="index.php">Accueil</a> |
    <a style="color: #fff" href="journal.php">Journal</a> |
    <a style="color: #fff" href="statistiques.php">Statistiques</a> |
    <a style="color: #fff" href="ip-piegees.php">IP piégées</a> |
    <a style="color: #fff" href="liste-blanche.php">Liste blanche</a> |
    <span style="color: #c99a00">Connecté : <?= htmlspecialchars($_SESSION['utilisateur']) ?></span> –
    <a style="color: #fff" href="deconnexion.php">Se déconnecter</a>
</nav>
