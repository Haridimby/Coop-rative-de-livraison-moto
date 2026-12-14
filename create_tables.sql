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

-- =====================================================
--  TABLE DES TOURNEES
-- =====================================================

CREATE TABLE tournees (
    id_tournees INT PRIMARY KEY AUTO_INCREMENT,
    id_livreur INT NOT NULL,
    id_moto INT NOT NULL,
    id_distance_tournees INT NOT NULL,

    debut_date DATETIME NOT NULL,
    fin_date DATETIME NOT NULL,

    recette_livraison DECIMAL(10,2) NOT NULL DEFAULT 0,
    montant_carburant DECIMAL(10,2) NOT NULL DEFAULT 0,

    CHECK (fin_date > debut_date),
    CHECK (recette_livraison >= 0),
    CHECK (montant_carburant >= 0),

    FOREIGN KEY (id_livreur)
        REFERENCES livreurs(id_livreur),

    FOREIGN KEY (id_moto)
        REFERENCES motos(id_moto),

    FOREIGN KEY (id_distance_tournees)
        REFERENCES distance_tournees(id_distance_tournees)
);

-- =====================================================
--  HISTORIQUE DES PANNES
-- =====================================================

CREATE TABLE historique_panne_moto (
    id_panne_moto INT PRIMARY KEY AUTO_INCREMENT,
    id_moto INT NOT NULL,
    debut_date DATETIME NOT NULL,
    fin_date DATETIME,

    CHECK (fin_date IS NULL OR fin_date > debut_date),

    FOREIGN KEY (id_moto)
        REFERENCES motos(id_moto)
);
