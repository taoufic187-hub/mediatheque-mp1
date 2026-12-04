<?php
include "data/livres.php";
include "includes/fonctions.php";

$titrePage = "Catalogue";
$categories = array("roman", "informatique", "histoire", "jeunesse", "science");
$livresAffiches = $livres;   // par défaut, on affiche tous les livres
$erreur = "";

// Si l'adresse contient ?categorie=... on filtre
if (isset($_GET["categorie"]) && $_GET["categorie"] != "") {
    $categorie = $_GET["categorie"];

    if (in_array($categorie, $categories)) {
        $livresAffiches = filtrerParCategorie($livres, $categorie);
    } else {
        $erreur = "La catégorie « " . htmlspecialchars($categorie) . " » n'existe pas.";
    }
}

include "includes/header.php";
?>

<h2>Catalogue</h2>

<p>
    Filtrer :
    <a href="catalogue.php">Tous</a>
    <?php foreach ($categories as $cat) { ?>
        | <a href="catalogue.php?categorie=<?php echo $cat; ?>"><?php echo $cat; ?></a>
    <?php } ?>
</p>

<?php if ($erreur != "") { ?>

    <p class="erreur"><?php echo $erreur; ?></p>
    <p><a href="catalogue.php">Revenir à l'affichage complet</a></p>

<?php } else { ?>

    <p><?php echo count($livresAffiches); ?> livre(s) affiché(s).</p>
    <table>
        <tr>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Année</th>
            <th>Catégorie</th>
            <th>Prix</th>
            <th>Disponibilité</th>
        </tr>
        <?php foreach ($livresAffiches as $livre) {
            afficherLivre($livre);
        } ?>
    </table>

<?php } ?>

<?php include "includes/footer.php"; ?>
