# Personnel FIDEST & BANAMUR v1.0.0

Première version stable du portail de profils professionnels FIDEST et BANAMUR.

## Points forts

- annuaires publics distincts pour FIDEST et BANAMUR ;
- profils responsives respectant chaque charte graphique ;
- fiche DG enrichie avec photo, vCard et actions de contact ;
- QR codes brandés téléchargeables, individuels et regroupés ;
- interface d’administration pour créer et gérer les collaborateurs ;
- base JSON transactionnelle et API CRUD ;
- authentification, protection CSRF et validation des données ;
- anciennes URL conservées pour garantir la compatibilité.

## Installation

Après déploiement, donner au serveur PHP les droits d’écriture sur `data/`, puis ouvrir `/admin/` pour créer le premier compte administrateur.

Consultez le [README](README.md) et le [guide d’administration](ADMINISTRATION.md) pour la configuration complète.

## Prérequis

- PHP 8.1 ou supérieur ;
- Apache avec `mod_rewrite` et `.htaccess` activés ;
- extensions PHP `json`, `mbstring`, `openssl` et `session`.

## Sécurité

Les identifiants administrateur et les sessions sont exclus des sources publiées. Sauvegardez séparément `data/profiles.json` et ne rendez jamais le dossier `data/` accessible publiquement.
