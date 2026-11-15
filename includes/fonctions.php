<?php
// Fonctions utilitaires du site.

/**
 * Échappe une valeur avant affichage (protection XSS).
 */
function e(string $valeur): string
{
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}

/**
 * Retourne la ligne de tableau HTML d'un livre.
 */
function afficherLivre(array $livre): string
{
    $dispo = $livre['disponible'] ? 'Disponible' : 'Emprunté';
    $classe = $livre['disponible'] ? 'oui' : 'non';

    return '<tr>'
        . '<td><a href="detail.php?id=' . (int) $livre['id'] . '">' . e($livre['titre']) . '</a></td>'
        . '<td>' . e($livre['auteur']) . '</td>'
        . '<td>' . e((string) $livre['annee']) . '</td>'
        . '<td>' . e($livre['categorie']) . '</td>'
        . '<td>' . e(number_format($livre['prix'], 0, ',', ' ')) . ' FCFA</td>'
        . '<td class="' . $classe . '">' . e($dispo) . '</td>'
        . '</tr>';
}

/**
 * Retourne les livres d'une catégorie donnée.
 */
function filtrerParCategorie(array $livres, string $categorie): array
{
    $resultat = [];
    foreach ($livres as $livre) {
        if ($livre['categorie'] === $categorie) {
            $resultat[] = $livre;
        }
    }
    return $resultat;
}

/**
 * Cherche un livre par son id ; retourne null s'il n'existe pas.
 */
function trouverLivreParId(array $livres, int $id): ?array
{
    foreach ($livres as $livre) {
        if ($livre['id'] === $id) {
            return $livre;
        }
    }
    return null;
}

/**
 * Compte les livres dont 'disponible' vaut true.
 */
function compterLivresDisponibles(array $livres): int
{
    $total = 0;
    foreach ($livres as $livre) {
        if ($livre['disponible']) {
            $total++;
        }
    }
    return $total;
}

/**
 * Liste des catégories distinctes (pour le menu de filtrage).
 */
function listerCategories(array $livres): array
{
    return array_values(array_unique(array_column($livres, 'categorie')));
}

/**
 * Date du jour en français (page « À propos »).
 */
function dateDuJour(): string
{
    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $mois  = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
              'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $maintenant = new DateTime();

    return $jours[(int) $maintenant->format('w')] . ' '
        . $maintenant->format('j') . ' '
        . $mois[(int) $maintenant->format('n')] . ' '
        . $maintenant->format('Y');
}
