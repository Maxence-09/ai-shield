<?php
// ==========================================
// 1. Variables et echo
// ==========================================
$prenom = "Maxence";
$dateDuJour = date('d/m/Y'); // Format français jj/mm/aaaa

echo "<h1>Atelier 3 - Bases de PHP</h1>";
echo "<p>Bonjour " . $prenom . ", nous sommes le " . $dateDuJour . "</p>";


// ==========================================
// 2. Conditions if / else
// ==========================================
$userAgent = "Mozilla/5.0 (compatible; GPTBot/1.0)";

echo "<h3>2. Test de condition (User-Agent)</h3>";
if (str_contains($userAgent, "GPTBot")) {
    echo "<p>Résultat : <strong>robot</strong> (détecté via str_contains)</p>";
} else {
    echo "<p>Résultat : <strong>humain</strong></p>";
}


// ==========================================
// 3. Tableaux et boucles (foreach)
// ==========================================
$robots = ["GPTBot", "ClaudeBot", "CCBot", "PerplexityBot", "Bytespider"];

echo "<h3>3. Liste des robots IA surveillés</h3>";
echo "<ul>";
foreach ($robots as $robot) {
    echo "<li>" . $robot . "</li>";
}
echo "</ul>";


// ==========================================
// 4. Écrire sa propre fonction
// ==========================================
function estRobotIA(string $ua): bool {
    $listeRobots = ["GPTBot", "ClaudeBot", "CCBot", "PerplexityBot", "Bytespider"];
    
    foreach ($listeRobots as $robot) {
        // On utilise stripos pour éviter les problèmes de majuscules/minuscules
        if (stripos($ua, $robot) !== false) {
            return true; 
        }
    }
    return false; 
}

echo "<h3>4. Test de la fonction estRobotIA()</h3>";
$testUa = "Mozilla/5.0 (compatible; ClaudeBot/1.0)";
if (estRobotIA($testUa)) {
    echo "<p>Le test pour '$testUa' indique : C'est un <strong>robot</strong>.</p>";
} else {
    echo "<p>Le test pour '$testUa' indique : C'est un <strong>humain</strong>.</p>";
}


// ==========================================
// 5. Les superglobales ($_SERVER)
// ==========================================
echo "<h3>5. Données techniques de la requête ($_SERVER)</h3>";
echo "<p>Adresse IP du visiteur : <strong>" . $_SERVER['REMOTE_ADDR'] . "</strong></p>";
echo "<p>Navigateur / User-Agent : <strong>" . $_SERVER['HTTP_USER_AGENT'] . "</strong></p>";

?>