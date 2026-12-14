CREATE DATABASE IF NOT EXISTS tp_livraison_moto;

USE tp_livraison_moto;

-- ====== creation des tables ======
CREATE TABLE livreurs (
    id_livreur INT PRIMARY KEY AUTO_INCREMENT,
    nom_livreur VARCHAR(30) NOT NULL
);

CREATE TABLE motos (
    id_moto INT PRIMARY KEY AUTO_INCREMENT,
    num_moto VARCHAR(20) NOT NULL
);

CREATE TABLE distance_tournees (
    id_distance_tournees INT PRIMARY KEY AUTO_INCREMENT,
    depot_depart VARCHAR(20) NOT NULL,
    zone_livraison VARCHAR(20) NOT NULL,
    distance DECIMAL(10, 2) NOT NULL,
    UNIQUE(depot_depart, zone_livraison)
);

-- Historique des associations livreur-moto
CREATE TABLE tournees (
    id_tournees INT PRIMARY KEY AUTO_INCREMENT,
    id_livreur INT NOT NULL,
    id_moto INT NOT NULL,
    debut_date DATETIME NOT NULL,
    fin_date DATETIME,
    recette_livraison DECIMAL(10, 2) NOT NULL DEFAULT 0,
    montant_carburant DECIMAL(10, 2) NOT NULL DEFAULT 0,
    id_distance_tournees INT NOT NULL,
    CHECK (
        fin_date IS NULL
        OR fin_date > debut_date
    ),
    FOREIGN KEY (id_livreur) REFERENCES livreurs(id_livreur),
    FOREIGN KEY (id_moto) REFERENCES motos(id_moto),
    FOREIGN KEY (id_distance_tournees) REFERENCES distance_tournees(id_distance_tournees)
);

-- Historique des pannes moto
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