# Administration des profils

## Premier accès

Ouvrir `https://personnel.fidest.ci/admin/`. Au premier accès, l’écran demande de créer le compte administrateur. Le mot de passe doit contenir au moins 10 caractères.

Le compte est stocké sous forme de hash dans `data/admin.json`. Le mot de passe en clair n’est jamais enregistré.

## Gestion

L’interface permet de créer, consulter, modifier, masquer et supprimer les profils BANAMUR et FIDEST. Le champ « marque » détermine automatiquement le design et l’adresse publique :

- `https://personnel.fidest.ci/banamur/nom-du-profil/`
- `https://personnel.fidest.ci/fidest/nom-du-profil/`

Les boutons « QR code » ouvrent le code individuel. Les galeries complètes sont disponibles dans chaque annuaire.

## API

Point d’accès : `/api/profiles.php`

- `GET` : liste publique ; le paramètre facultatif `brand=fidest|banamur` filtre la marque.
- `POST` : création authentifiée.
- `PUT` ou `PATCH` : modification authentifiée avec le champ `id`.
- `DELETE` : suppression authentifiée avec le champ `id`.

Les mutations utilisent la session administrateur et exigent le jeton CSRF transmis dans l’en-tête `X-CSRF-Token`. L’interface d’administration gère automatiquement ce jeton.

## Données et sécurité

La base se trouve dans `data/profiles.json`. Les écritures utilisent un verrou exclusif pour éviter la corruption lors d’accès simultanés. Le fichier `data/.htaccess` bloque tout téléchargement direct des données, identifiants et sessions.

Sauvegarder régulièrement le dossier `data/`. Ne pas supprimer `data/.htaccess`.
