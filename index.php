<?php
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage = 'Accueil';
require __DIR__ . '/includes/header.php';
?>
<h2>Bienvenue à la Médiathèque IPNET</h2>
<p>Découvrez notre catalogue de livres.</p>
<p><strong><?= count($livres) ?></strong> livres au catalogue, dont
   <strong><?= compterLivresDisponibles($livres) ?></strong> disponibles.</p>
<p><a class="bouton" href="catalogue.php">Voir le catalogue</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
