<?php
require __DIR__ . '/includes/fonctions.php';

$titrePage = 'À propos';
require __DIR__ . '/includes/header.php';
?>
<h2>À propos</h2>
<p>La Médiathèque IPNET met à disposition des étudiants un fonds de livres
   couvrant le roman, l'informatique, l'histoire, les sciences et la jeunesse.</p>
<p>Ce site est un premier prototype réalisé en PHP, sans base de données.</p>
<p>Nous sommes le <strong><?= e(dateDuJour()) ?></strong>.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
