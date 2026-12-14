CREATE DATABASE IF NOT EXISTS tp_livraison_moto;
USE tp_livraison_moto;





--=== Tables de référence==

-- =====================================================
--  TABLE DES MOTOS
-- =====================================================

CREATE TABLE motos (
    id_moto INT PRIMARY KEY AUTO_INCREMENT,
    num_moto VARCHAR(20) NOT NULL UNIQUE
);


-- =====================================================
--  TABLE DES LIVREURS
-- =====================================================

CREATE TABLE livreurs (
    id_livreur INT PRIMARY KEY AUTO_INCREMENT,
    nom_livreur VARCHAR(30) NOT NULL
);

-- =====================================================
--  DISTANCE DEPOT / ZONE
-- =====================================================

CREATE TABLE distance_tournees (
    id_distance_tournees INT PRIMARY KEY AUTO_INCREMENT,
    depot_depart VARCHAR(30) NOT NULL,
    zone_livraison VARCHAR(30) NOT NULL,
    distance DECIMAL(10,2) NOT NULL CHECK (distance >= 0),

    UNIQUE (depot_depart, zone_livraison)
);