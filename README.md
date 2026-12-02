# Projet MAPPIX — TP1 Git, GitHub & PHP (BAC PRO CIEL)

Mini-site web dynamique développé en PHP sous serveur local XAMPP et versionné avec Git et GitHub.

## Structure du projet
* `index.php` : Routeur principal sécurisé via une liste blanche (`$allowed` et `in_array()`).
* `includes/header.php` & `includes/footer.php` : En-tête (avec menu de navigation) et pied de page communs à toutes les pages.
* `pages/` : Contient les 5 pages du site (`home.php`, `about.php`, `services.php`, `faq.php`, `contact.php`).
* `assets/css/style.css` : Feuille de style unique assurant la cohérence visuelle du site.

## Fonctionnalités réalisées
* **Navigation dynamique** : Chargement des pages via le paramètre d'URL `?page=...` avec gestion d'erreur `404` si la page n'existe pas.
* **Sécurité** : Protection contre les failles XSS avec `htmlspecialchars()` sur le titre de page, les données du formulaire de contact et l'affichage de la FAQ.
* **Versionnement Git** : Découpage des ajouts en commits distincts et clairs poussés sur GitHub en HTTPS.

## Aide utilisée
* **IA (Assistant IA)** :
  * Aide à la création du menu de navigation commun (`header.php`), du pied de page (`footer.php`) et de la feuille de style CSS (`style.css`).
  * Génération de la structure des pages supplémentaires (`about.php`, `services.php`) et d'une page `faq.php` utilisant un tableau associatif et une boucle `foreach` en PHP.
  * Résolution des blocages Git/GitHub (réorganisation de l'historique des commits et réinitialisation des identifiants Windows).
* **Recherche / Documentation** :
  * Vérification du fonctionnement de `in_array()` pour sécuriser le routage PHP et de `htmlspecialchars()` pour sécuriser le formulaire de contact en méthode `POST`.
* **Modifs perso** :
  * Correction des erreurs de syntaxe PHP/HTML dans `index.php` (guillemet manquant) et `contact.php` (balise `<form>` et point-virgule).
  * Adaptation des contenus au contexte du TP BAC PRO CIEL et vérification complète du site sur `localhost` avant l'envoi final sur GitHub.
