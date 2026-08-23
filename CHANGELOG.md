# Journal des modifications

Toutes les modifications notables du projet sont documentées ici. Le versionnage suit [Semantic Versioning](https://semver.org/lang/fr/).

## [1.0.0] - 2026-08-23

### Ajouté

- portail public FIDEST et BANAMUR ;
- profils professionnels responsives ;
- fiche DG complète avec photo, vCard et actions de contact ;
- QR codes brandés, individuels et groupés ;
- base de données JSON avec verrouillage transactionnel ;
- interface d’administration avec premier compte sécurisé ;
- API CRUD protégée par session et CSRF ;
- routes dynamiques par marque ;
- documentation d’installation et d’administration.

### Sécurité

- protection HTTP du dossier `data/` ;
- exclusion des identifiants administrateur et sessions du dépôt ;
- validation des champs et unicité des URL ;
- mots de passe stockés avec `password_hash()`.
