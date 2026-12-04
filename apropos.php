<?php
include "includes/fonctions.php";

$titrePage = "À propos";
include "includes/header.php";
?>

<h2>À propos</h2>
<p>La Médiathèque IPNET met à disposition des étudiants des livres de roman,
   d'informatique, d'histoire, de sciences et de jeunesse.</p>
<p>Ce site est un premier projet réalisé en PHP, sans base de données.</p>
<p>Date du jour : <strong><?php echo dateDuJour(); ?></strong></p>

<?php include "includes/footer.php"; ?>
