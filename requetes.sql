-- =============================
-- 1. Liste par jour des motos et du livreur correspondant
-- 1.a kilomètres effectués (distance aller-retour)
-- 1.b montant de la recette
-- 1.c montant du carburant
-- =============================
SELECT
    DATE(t.debut_date) AS jour,
    m.num_moto,
    l.nom_livreur,
    dt.distance * 2 AS kilometres_effectues,
    t.recette_livraison AS montant_recette,
    t.montant_carburant
FROM tournees t
JOIN motos m ON m.id_moto = t.id_moto
JOIN livreurs l ON l.id_livreur = t.id_livreur
JOIN distance_tournees dt ON dt.id_distance_tournees = t.id_distance_tournees
ORDER BY DATE(t.debut_date), m.num_moto, t.debut_date, t.id_tournees;

-- ==========================================================================
-- 2. Total du bénéfice par moto = total recette − total carburant.
-- Les motos sans tournée apparaissent avec un bénéfice de 0.
-- ==========================================================================
SELECT
    m.id_moto,
    m.num_moto,
    COALESCE(SUM(t.recette_livraison), 0) AS total_recettes,
    COALESCE(SUM(t.montant_carburant), 0) AS total_carburant,
    COALESCE(SUM(t.recette_livraison - t.montant_carburant), 0) AS benefice_total
FROM motos m
LEFT JOIN tournees t ON t.id_moto = m.id_moto
GROUP BY m.id_moto, m.num_moto
ORDER BY m.num_moto;

-- ==========================================================================
-- == 3. Total du montant bénéfice par jour ==
-- ==========================================================================
SELECT
    DATE(debut_date) AS jour,
    SUM(recette_livraison),
    SUM(montant_carburant),
    SUM(recette_livraison - montant_carburant) AS montant_benefice_par_jour
FROM
    tournees
GROUP BY
    DATE(debut_date)
ORDER BY
    jour;

-- =======================================================
-- ==== 4. Tournées les plus rentables par jour ======== 
-- =======================================================
SELECT
    DATE(t.debut_date) AS jour,
    t.id_tournees,
    t.recette_livraison,
    t.montant_carburant,
    t.recette_livraison - t.montant_carburant AS benefice
FROM
    tournees t
WHERE
    t.recette_livraison - t.montant_carburant = (
        SELECT
            MAX(t2.recette_livraison - t2.montant_carburant)
        FROM
            tournees t2
        WHERE
            DATE(t2.debut_date) = DATE(t.debut_date)
    )
ORDER BY
    jour;