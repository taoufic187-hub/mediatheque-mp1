<?php
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage = 'Détail du livre';
$livre = null;
$erreur = '';

// Validation de l'identifiant : présent et entier positif
if (!isset($_GET['id']) || $_GET['id'] === '') {
    $erreur = 'Aucun identifiant de livre fourni.';
} elseif (filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
    $erreur = 'Identifiant invalide.';
} else {
    $livre = trouverLivreParId($livres, (int) $_GET['id']);
    if ($livre === null) {
        $erreur = 'Aucun livre ne correspond à cet identifiant.';
    }
}

require __DIR__ . '/includes/header.php';
?>
<?php if ($livre === null): ?>
    <h2>Erreur</h2>
    <p class="erreur"><?= e($erreur) ?></p>
<?php else: ?>
    <h2><?= e($livre['titre']) ?></h2>
    <ul>
        <li><strong>Auteur :</strong> <?= e($livre['auteur']) ?></li>
        <li><strong>Année :</strong> <?= e((string) $livre['annee']) ?></li>
        <li><strong>Catégorie :</strong> <?= e($livre['categorie']) ?></li>
        <li><strong>Prix :</strong> <?= e(number_format($livre['prix'], 0, ',', ' ')) ?> FCFA</li>
        <li><strong>Disponibilité :</strong> <?= $livre['disponible'] ? 'Disponible' : 'Emprunté' ?></li>
    </ul>
<?php endif; ?>
<p><a href="catalogue.php">&larr; Retour au catalogue</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
