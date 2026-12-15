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
    