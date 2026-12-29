CREATE DATABASE IF NOT EXISTS velo_nador CHARACTER SET utf8mb4;
USE velo_nador;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS accessoires;

CREATE TABLE accessoires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prix_jour INT NOT NULL,
    stock INT NOT NULL
);

INSERT INTO accessoires (nom, prix_jour, stock)
VALUES ('Casque', 1000, 10),('Antivol', 500, 8),('Siège enfant', 2000, 0);