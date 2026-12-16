<?php
// deconnexion.php – ferme la session et revient au formulaire
session_start();
$_SESSION = [];
session_destroy();
header('Location: connexion.php');
exit;