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

CREATE TABLE depots(
    id_depot INT PRIMARY KEY AUTO_INCREMENT,
    nom_depot VARCHAR(40)
);

CREATE TABLE zones_livraison(
    id_zone_livraison INT PRIMARY KEY AUTO_INCREMENT,
    nom_zone_livraison VARCHAR(40)
);

-- =====================================================
--  DISTANCE DEPOT / ZONE
-- =====================================================
CREATE TABLE distance_tournees (
    id_distance_tournees INT PRIMARY KEY AUTO_INCREMENT,
    id_depot INT NOT NULL,
    id_zone_livraison INT NOT NULL,
    distance DECIMAL(10,2) NOT NULL CHECK (distance >= 0),

    UNIQUE (id_depot, id_zone_livraison),

    FOREIGN KEY (id_depot) REFERENCES depots(id_depot),
    FOREIGN KEY (id_zone_livraison)
        REFERENCES zones_livraison(id_zone_livraison)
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
    recette_livraison DECIMAL(10, 2) NOT NULL DEFAULT 0,
    montant_carburant DECIMAL(10, 2) NOT NULL DEFAULT 0,
    CHECK (fin_date > debut_date),
    CHECK (recette_livraison >= 0),
    CHECK (montant_carburant >= 0),
    FOREIGN KEY (id_livreur) REFERENCES livreurs(id_livreur),
    FOREIGN KEY (id_moto) REFERENCES motos(id_moto),
    FOREIGN KEY (id_distance_tournees) REFERENCES distance_tournees(id_distance_tournees)
);

-- =====================================================
--  HISTORIQUE DES PANNES
-- =====================================================
CREATE TABLE historique_panne_moto (
    id_panne_moto INT PRIMARY KEY AUTO_INCREMENT,
    id_moto INT NOT NULL,
    debut_date DATETIME NOT NULL,
    fin_date DATETIME,
    CHECK (
        fin_date IS NULL
        OR fin_date > debut_date
    ),
    FOREIGN KEY (id_moto) REFERENCES motos(id_moto)
);

-- =====================================================
--  PARAMETRES DE SALAIRE HISTORISES
-- =====================================================
CREATE TABLE parametre_salaire (
    id_parametre INT PRIMARY KEY AUTO_INCREMENT,
    seuil_minimum DECIMAL(10, 2) NOT NULL,
    taux_inferieur DECIMAL(5, 2) NOT NULL DEFAULT 8,
    taux_superieur DECIMAL(5, 2) NOT NULL DEFAULT 25,
    date_application DATE NOT NULL,
    CHECK (seuil_minimum >= 0),
    CHECK (
        taux_inferieur >= 0
        AND taux_inferieur <= 100
    ),
    CHECK (
        taux_superieur >= 0
        AND taux_superieur <= 100
    ),
    UNIQUE (date_application)
);

-- =====================================================
-- SALAIRE JOURNALIER
-- =====================================================
CREATE TABLE salaire (
    id_salaire INT PRIMARY KEY AUTO_INCREMENT,
    id_livreur INT NOT NULL,
    salaire_date DATE NOT NULL,
    montant_versement DECIMAL(10, 2) NOT NULL,
    seuil_applique DECIMAL(10, 2) NOT NULL,
    taux_applique DECIMAL(5, 2) NOT NULL,
    salaire DECIMAL(10, 2) NOT NULL,
    UNIQUE (id_livreur, salaire_date),
    FOREIGN KEY (id_livreur) REFERENCES livreurs(id_livreur)
);