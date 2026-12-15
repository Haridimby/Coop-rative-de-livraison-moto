-- =============================
-- 1. Liste par jour des motos et du livreur correspondant
-- =============================
SELECT
    DATE(t.debut_date) AS jour,
    m.num_moto,
    l.nom_livreur
FROM
    motos m
    JOIN tournees t ON m.id_moto = t.id_moto
    JOIN livreurs l ON t.id_livreur = l.id_livreur
ORDER BY
    jour,
    m.num_moto;

-- ==========================================
-- == 1.a Colonne « kilomètres effectués » ==
-- ==========================================
SELECT
    DATE(t.debut_date) AS jour,
    m.num_moto,
    l.nom_livreur,
    dt.distance * 2 AS kilometre_effectue
FROM
    motos m
    JOIN tournees t ON m.id_moto = t.id_moto
    JOIN livreurs l ON t.id_livreur = l.id_livreur
    JOIN distance_tournees dt ON t.id_distance_tournees = dt.id_distance_tournees
ORDER BY
    jour,
    m.num_moto;

-- ==========================================
-- === 1.b Colonne « montant recette » === 
-- ==========================================
SELECT
    DATE(t.debut_date) AS jour,
    m.num_moto,
    l.nom_livreur,
    dt.distance * 2 AS kilometre_effectue,
    t.recette_livraison
FROM
    motos m
    JOIN tournees t ON m.id_moto = t.id_moto
    JOIN livreurs l ON t.id_livreur = l.id_livreur
    JOIN distance_tournees dt ON t.id_distance_tournees = dt.id_distance_tournees
ORDER BY
    jour,
    m.num_moto;

-- ==========================================
-- == 1.c Colonne « montant carburant » ==
-- ==========================================
SELECT
    DATE(t.debut_date) AS jour,
    m.num_moto,
    l.nom_livreur,
    dt.distance * 2 AS kilometre_effectue,
    t.recette_livraison,
    t.montant_carburant
FROM
    motos m
    JOIN tournees t ON m.id_moto = t.id_moto
    JOIN livreurs l ON t.id_livreur = l.id_livreur
    JOIN distance_tournees dt ON t.id_distance_tournees = dt.id_distance_tournees
ORDER BY
    jour,
    m.num_moto;

-- ==========================================================================
-- == Total du montant bénéfice par moto, avec bénéfice = recette − carburant
-- ==========================================================================
SELECT
    m.num_moto,
    SUM(t.recette_livraison - t.montant_carburant) AS benefice_par_moto
FROM
    motos m
    JOIN tournees t ON m.id_moto = t.id_moto
GROUP BY
    m.id_moto,
    m.num_moto
ORDER BY
    m.num_moto;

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