# Coop-rative-de-livraison-moto
examen du decembre S3

## Enregistrement des tournées

La saisie des tournées utilise MySQL, séparément de la base SQLite de démonstration des étudiants.
Créez la base et ses tables avec `create_tables.sql`, puis ajoutez des livreurs, des motos et des
distances dans les tables de référence avant d'utiliser le formulaire.

Configurez la connexion MySQL dans l'environnement avant de démarrer PHP :

```sh
export TOURNEE_DB_DSN='mysql:host=127.0.0.1;dbname=tp_livraison_moto;charset=utf8mb4'
export TOURNEE_DB_USER='votre_utilisateur'
export TOURNEE_DB_PASSWORD='votre_mot_de_passe'
```

Le formulaire sélectionne un seul livreur, une seule moto et un seul couple dépôt/zone par tournée.
