# Règles de gestion listées:
- REGLES DE GESTION:
    - Un livreur peut changer de moto d'un jour à l'autre.
    - Il ne change pas de moto pendant une tournée.
    - Une tournée = ALLER vers une zone + RETOUR au dépôt.
    - La distance est connue selon le dépôt et la zone.
    - Le salaire est journalier.
    - Les taux de salaire sont modifiables.
    - Les anciens salaires doivent rester corrects.



# Modèle logique de données (MLD) :

- LIVREUR (id_livreur PK, nom_livreur)

- MOTO (id_moto PK, numero_moto)

- DISTANCE (id_distance PK, depot_depart, zone_livraison, distance_km)

- TOURNEE (id_tournee PK, id_livreur FK, id_moto FK, id_distance FK, debut_date, fin_date, recette, carburant)

- PANNE (id_panne PK, id_moto FK, debut_panne, fin_panne)

- SALAIRE (id_salaire PK, id_livreur FK, date_salaire, montant_versement, seuil_applique, taux_applique, salaire)