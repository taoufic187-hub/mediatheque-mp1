<?php
// Les fonctions du site

// Affiche une ligne de tableau pour un livre
function afficherLivre($livre) {
    if ($livre["disponible"] == true) {
        $dispo = "Disponible";
    } else {
        $dispo = "Emprunté";
    }

    echo "<tr>";
    echo "<td><a href='detail.php?id=" . $livre["id"] . "'>" . htmlspecialchars($livre["titre"]) . "</a></td>";
    echo "<td>" . htmlspecialchars($livre["auteur"]) . "</td>";
    echo "<td>" . $livre["annee"] . "</td>";
    echo "<td>" . htmlspecialchars($livre["categorie"]) . "</td>";
    echo "<td>" . number_format($livre["prix"], 0, ",", " ") . " FCFA</td>";
    echo "<td>" . $dispo . "</td>";
    echo "</tr>";
}

// Garde seulement les livres d'une catégorie
function filtrerParCategorie($livres, $categorie) {
    $resultat = array();
    foreach ($livres as $livre) {
        if ($livre["categorie"] == $categorie) {
            $resultat[] = $livre;
        }
    }
    return $resultat;
}

// Cherche un livre avec son id (renvoie null si on ne le trouve pas)
function trouverLivreParId($livres, $id) {
    foreach ($livres as $livre) {
        if ($livre["id"] == $id) {
            return $livre;
        }
    }
    return null;
}

// Compte les livres disponibles
function compterLivresDisponibles($livres) {
    $total = 0;
    foreach ($livres as $livre) {
        if ($livre["disponible"] == true) {
            $total++;
        }
    }
    return $total;
}

// Donne la date du jour
function dateDuJour() {
    return date("d/m/Y");
}
