<?php
include "data/livres.php";
include "includes/fonctions.php";

$titrePage = "Accueil";
include "includes/header.php";
?>

<h2>Bienvenue à la Médiathèque IPNET</h2>
<p>Découvrez notre catalogue de livres.</p>
<p>
    Nombre de livres : <strong><?php echo count($livres); ?></strong><br>
    Livres disponibles : <strong><?php echo compterLivresDisponibles($livres); ?></strong>
</p>
<p><a href="catalogue.php">Voir le catalogue</a></p>

<?php include "includes/footer.php"; ?>
