<?php
include "data/livres.php";
include "includes/fonctions.php";

$titrePage = "Détail du livre";
$livre = null;
$erreur = "";

// On vérifie l'id donné dans l'adresse (detail.php?id=3)
if (!isset($_GET["id"]) || $_GET["id"] == "") {
    $erreur = "Aucun identifiant de livre fourni.";
} elseif (!ctype_digit($_GET["id"])) {
    $erreur = "Identifiant invalide : il faut un nombre entier.";
} else {
    $livre = trouverLivreParId($livres, $_GET["id"]);
    if ($livre == null) {
        $erreur = "Aucun livre ne correspond à cet identifiant.";
    }
}

include "includes/header.php";
?>

<?php if ($livre == null) { ?>

    <h2>Erreur</h2>
    <p class="erreur"><?php echo $erreur; ?></p>

<?php } else { ?>

    <h2><?php echo htmlspecialchars($livre["titre"]); ?></h2>
    <p>Auteur : <?php echo htmlspecialchars($livre["auteur"]); ?></p>
    <p>Année : <?php echo $livre["annee"]; ?></p>
    <p>Catégorie : <?php echo htmlspecialchars($livre["categorie"]); ?></p>
    <p>Prix : <?php echo number_format($livre["prix"], 0, ",", " "); ?> FCFA</p>
    <p>Disponibilité :
        <?php if ($livre["disponible"] == true) { echo "Disponible"; } else { echo "Emprunté"; } ?>
    </p>

<?php } ?>

<p><a href="catalogue.php">Retour au catalogue</a></p>

<?php include "includes/footer.php"; ?>
