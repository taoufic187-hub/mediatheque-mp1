# Médiathèque IPNET – TP1 PHP (IT 231)

## Description
Mini-site PHP 8 affichant le catalogue de livres de la médiathèque IPNET.
Aucune base de données : les livres sont stockés dans un tableau PHP (`data/livres.php`).

## Prérequis
- PHP 8.0 ou supérieur (ou XAMPP / WAMP / MAMP)

## Installation et lancement
1. Cloner ou dézipper le dossier `mediatheque-mp1`.
2. Dans le dossier, lancer le serveur local :
   ```
   php -S localhost:8000
   ```
   (ou copier le dossier dans `htdocs` de XAMPP).
3. Ouvrir http://localhost:8000/index.php

## Fonctionnalités réalisées
- Accueil : message de bienvenue, lien vers le catalogue, nombre total de livres et de livres disponibles
- Catalogue : tableau de tous les livres, compteur de livres affichés
- Filtrage par catégorie (`catalogue.php?categorie=roman`) avec message si la catégorie n'existe pas et retour à l'affichage complet
- Détail d'un livre (`detail.php?id=3`) avec gestion des identifiants absents ou invalides
- À propos : présentation statique et date du jour via une fonction PHP
- Sécurité de base : `htmlspecialchars()` sur toutes les données affichées, validation des paramètres GET
