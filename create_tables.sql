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

