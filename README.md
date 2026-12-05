# TechShop Studio — Boutique de démonstration

Projet pédagogique BTS DAI, modèle de départ assisté par IA, destiné à l'apprentissage du développement web. Aucun paiement ni commande réelle.

## Fonctionnalités
- Catalogue MySQL et illustrations SVG locales
- Recherche JavaScript, interface responsive
- Panier en session : ajout, quantité, retrait et total
- Inscription et connexion avec mots de passe hachés, requêtes préparées et protection CSRF

## Installation sous Windows avec XAMPP
1. Extraire le ZIP et copier le dossier `boutique-web-v2` dans le dossier `htdocs` de votre installation XAMPP (bouton Explorer dans XAMPP).
2. Démarrer Apache et MySQL.
3. Si la base `boutique_demo` n'existe pas, importer `schema.sql` depuis l'accueil de phpMyAdmin. Le script est non destructif et compatible avec la V1.
4. Ouvrir http://localhost/boutique-web-v2/.

PHP 8.0+ avec PDO MySQL. Le réglage par défaut est local (root sans mot de passe, XAMPP de développement uniquement). Pour un autre réglage, utiliser les variables d'environnement SHOP_DSN, SHOP_USER et SHOP_PASSWORD. Ne pas publier de secrets ni de données personnelles. Ce projet n'est pas destiné à un déploiement en production.

## Structure
- `index.php` : catalogue, sessions, authentification et panier
- `style.css` : interface responsive
- `app.js` : recherche
- `assets/` : illustrations SVG originales, sans dépendance externe
- `schema.sql` : structure et produits de démonstration

## Tests à effectuer
Recherche, ajout/retrait/quantité, inscription fictive, connexion/déconnexion, affichage mobile.
