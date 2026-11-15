# Journal de bord – TP1 PHP (IT 231) – Médiathèque IPNET

**Auteur : FARAM Taoufic**

## Difficultés rencontrées
- **Chemins des fichiers inclus** : les pages utilisent `require` pour charger `header.php`, `footer.php`, `fonctions.php` et `livres.php`. Un mauvais chemin provoque une erreur fatale ; j'ai utilisé `__DIR__` pour que les chemins fonctionnent quel que soit le dossier de lancement.
- **Validation des paramètres GET** : `categorie` et `id` viennent de l'URL et peuvent être absents, vides ou invalides (ex. `detail.php?id=abc`). Il a fallu prévoir chaque cas et afficher un message d'erreur propre au lieu d'une page cassée.
- **Sécurité de l'affichage** : toutes les valeurs affichées doivent passer par `htmlspecialchars()`. Pour ne pas l'oublier, j'ai créé une petite fonction `e()` qui l'appelle.

## Solutions apportées
- `__DIR__` dans tous les `require`.
- `in_array()` pour vérifier qu'une catégorie existe, `filter_var(..., FILTER_VALIDATE_INT)` pour vérifier l'id, puis `trouverLivreParId()` qui retourne `null` si le livre n'existe pas.
- Les fonctions demandées (`afficherLivre`, `filtrerParCategorie`, `trouverLivreParId`, `compterLivresDisponibles`) sont regroupées dans `includes/fonctions.php`, ce qui garde les pages courtes et lisibles.

## Ce que j'ai appris
- Stocker des données dans un tableau associatif PHP et les parcourir avec `foreach`.
- Découper un site en plusieurs fichiers avec `include`/`require` pour éviter de répéter le code.
- Lire des paramètres d'URL avec `$_GET` et ne jamais leur faire confiance.
- Protéger l'affichage avec `htmlspecialchars()` contre l'injection de HTML/JS (XSS).
