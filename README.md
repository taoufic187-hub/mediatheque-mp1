# Médiathèque IPNET - TP1 PHP (IT 231)

Petit site PHP qui affiche le catalogue de livres de la médiathèque.
Pas de base de données : les livres sont dans un tableau (`data/livres.php`).

## Lancement
1. Copier le dossier `mediatheque-mp1` dans `C:\xampp\htdocs`.
2. Démarrer Apache dans XAMPP.
3. Ouvrir http://localhost/mediatheque-mp1/index.php

## Pages
- `index.php` : accueil (nombre de livres et de livres disponibles)
- `catalogue.php` : tableau des livres, filtre par catégorie (`?categorie=roman`)
- `detail.php?id=3` : détail d'un livre
- `apropos.php` : présentation et date du jour
