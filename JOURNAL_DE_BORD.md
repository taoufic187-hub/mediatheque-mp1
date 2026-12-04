# Journal de bord - TP1 PHP (IT 231) - Médiathèque IPNET

**Auteur : FARAM Taoufic**

## Difficultés rencontrées
- Bien écrire les chemins des fichiers inclus (`include`) pour ne pas avoir d'erreur.
- Vérifier ce qui vient de l'adresse (`$_GET`) : la catégorie ou l'id peuvent être absents ou faux (exemple : `detail.php?id=abc`).
- Penser à protéger l'affichage avec `htmlspecialchars()`.

## Solutions apportées
- `include` pour le haut et le bas de page, afin de ne pas répéter le code.
- `in_array()` pour vérifier qu'une catégorie existe, `ctype_digit()` pour vérifier que l'id est un nombre.
- Les fonctions `afficherLivre`, `filtrerParCategorie`, `trouverLivreParId` et `compterLivresDisponibles` sont dans `includes/fonctions.php`.

## Ce que j'ai appris
- Ranger des données dans un tableau et le parcourir avec `foreach`.
- Découper un site en plusieurs fichiers avec `include`.
- Lire des paramètres d'URL avec `$_GET`.
- Se protéger du code malveillant avec `htmlspecialchars()`.
