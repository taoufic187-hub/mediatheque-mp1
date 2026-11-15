<?php
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage = 'Catalogue';
$categories = listerCategories($livres);
$erreur = '';
$livresAffiches = $livres;
$categorieActive = '';

// Filtrage par catégorie via ?categorie=...
if (isset($_GET['categorie']) && $_GET['categorie'] !== '') {
    $categorieActive = (string) $_GET['categorie'];
    if (in_array($categorieActive, $categories, true)) {
        $livresAffiches = filtrerParCategorie($livres, $categorieActive);
    } else {
        // Catégorie inconnue : message d'erreur, aucun livre affiché
        $erreur = 'La catégorie « ' . e($categorieActive) . ' » n\'existe pas.';
        $livresAffiches = [];
    }
}

require __DIR__ . '/includes/header.php';
?>
<h2>Catalogue</h2>

<p class="filtres">
    <a href="catalogue.php">Tous</a>
    <?php foreach ($categories as $cat): ?>
        | <a href="catalogue.php?categorie=<?= urlencode($cat) ?>"><?= e($cat) ?></a>
    <?php endforeach; ?>
</p>

<?php if ($erreur !== ''): ?>
    <p class="erreur"><?= $erreur ?></p>
    <p><a href="catalogue.php">Revenir à l'affichage complet</a></p>
<?php else: ?>
    <p><?= count($livresAffiches) ?> livre(s) affiché(s).</p>
    <table>
        <thead>
            <tr><th>Titre</th><th>Auteur</th><th>Année</th><th>Catégorie</th><th>Prix</th><th>Disponibilité</th></tr>
        </thead>
        <tbody>
            <?php foreach ($livresAffiches as $livre): ?>
                <?= afficherLivre($livre) ?>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
