<?php // articles.php – liste de 50 articles, pour donner du travail aux robots ?>
<h1>Articles</h1>
<ul>
<?php for ($i = 1; $i <= 50; $i++): ?>
    <li><a href="/ai-shield/article.php?id=<?= $i ?>">Article n° <?= $i ?></a></li>
<?php endfor; ?>
</ul>