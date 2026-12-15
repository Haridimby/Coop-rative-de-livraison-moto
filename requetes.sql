-- =============================
-- 1. Liste par jour des motos et du livreur correspondant
-- =============================

SELECT
    DATE(t.debut_date) AS jour,
    m.num_moto,
    l.nom_livreur
FROM motos m
JOIN tournees t ON m.id_moto = t.id_moto
JOIN livreurs l ON t.id_livreur = l.id_livreur
ORDER BY jour, m.num_moto;